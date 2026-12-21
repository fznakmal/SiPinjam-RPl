<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{Database,Notification};
use App\Models\{Booking,Facility};
use function App\Core\{check_csrf,flash,must_admin,redirect,view};

final class AdminController
{
    public function bookings(): void
    {
        must_admin();
        $status = (string) ($_GET['status'] ?? 'pending');
        $bookings = Booking::list(null, ['status' => $status]);
        $overdue = (int) Database::get()->query("SELECT COUNT(*) FROM bookings WHERE status='pending' AND created_at <= DATE_SUB(NOW(),INTERVAL 3 DAY)")->fetchColumn();
        view('admin/bookings', ['title' => 'Verifikasi pengajuan', 'bookings' => $bookings, 'status' => $status, 'overdue' => $overdue]);
    }

    public function review(): void
    {
        $u = must_admin(); check_csrf();
        $id = (int) ($_POST['id'] ?? 0);
        $action = (string) ($_POST['action'] ?? '');
        $note = trim((string) ($_POST['admin_note'] ?? ''));
        if (!in_array($action, ['approve','reject','complete'], true) || strlen($note) > 500 || ($action === 'reject' && strlen($note) < 5)) {
            flash('error', 'Aksi tidak valid. Penolakan wajib disertai alasan minimal 5 karakter.'); redirect('admin.bookings');
        }
        $pdo = Database::get();
        // Locking order konsisten: facility dahulu, lalu booking.
        $reference = Booking::find($id);
        if (!$reference) { flash('error', 'Pengajuan tidak ditemukan.'); redirect('admin.bookings'); }
        try {
            $pdo->beginTransaction();
            $s = $pdo->prepare('SELECT * FROM facilities WHERE id=? FOR UPDATE');
            $s->execute([$reference['facility_id']]); $facility = $s->fetch();
            $s = $pdo->prepare('SELECT * FROM bookings WHERE id=? FOR UPDATE');
            $s->execute([$id]); $b = $s->fetch();
            if (!$b || !$facility) throw new \RuntimeException('Data tidak ditemukan.');
            if ($action === 'complete') {
                if ($b['status'] !== 'approved') throw new \RuntimeException('Hanya peminjaman disetujui yang bisa diselesaikan.');
                $status = 'completed';
            } else {
                if ($b['status'] !== 'pending') throw new \RuntimeException('Pengajuan ini sudah diproses admin lain.');
                if ($action === 'approve') {
                    if ($facility['status'] !== 'active' || Facility::available((int) $facility['id'], $b['start_at'], $b['end_at'], $id) < (int) $b['quantity']) {
                        throw new \RuntimeException('Jadwal bentrok atau unit tidak tersedia. Pengajuan tidak dapat disetujui.');
                    }
                    $status = 'approved';
                } else $status = 'rejected';
            }
            $s = $pdo->prepare('UPDATE bookings SET status=?, admin_note=?, reviewed_by=?, reviewed_at=NOW() WHERE id=?');
            $s->execute([$status,$note,$u['id'],$id]);
            $messages = [
                'approved' => 'Pengajuan ' . $b['booking_code'] . ' telah disetujui oleh Sarpras.',
                'rejected' => 'Pengajuan ' . $b['booking_code'] . ' ditolak. Alasan: ' . $note,
                'completed' => 'Peminjaman ' . $b['booking_code'] . ' sudah ditandai selesai.',
            ];
            Notification::create((int) $b['user_id'], $id, 'Status peminjaman: ' . ($status === 'approved' ? 'Disetujui' : ($status === 'rejected' ? 'Ditolak' : 'Selesai')), $messages[$status]);
            $pdo->commit();
            flash('success', 'Pengajuan ' . $b['booking_code'] . ' berhasil diproses.');
        } catch (\RuntimeException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            flash('error', $e->getMessage());
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack(); throw $e;
        }
        redirect('admin.bookings');
    }

    public function facilities(): void
    {
        must_admin();
        $facilities = Facility::all(true);
        view('admin/facilities', ['title' => 'Kelola fasilitas', 'facilities' => $facilities]);
    }

    public function facilityForm(): void
    {
        must_admin();
        $id = (int) ($_GET['id'] ?? 0);
        $facility = $id ? Facility::find($id) : null;
        if ($id && !$facility) { flash('error', 'Fasilitas tidak ditemukan.'); redirect('admin.facilities'); }
        view('admin/facility-form', ['title' => $id ? 'Edit fasilitas' : 'Tambah fasilitas', 'facility' => $facility]);
    }

    public function facilitySave(): void
    {
        must_admin(); check_csrf();
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $code = strtoupper(trim((string) ($_POST['code'] ?? '')));
        $category = (string) ($_POST['category'] ?? 'Lainnya');
        $location = trim((string) ($_POST['location'] ?? ''));
        $capacity = filter_var($_POST['capacity'] ?? 0, FILTER_VALIDATE_INT);
        $unitTotal = filter_var($_POST['unit_total'] ?? 0, FILTER_VALIDATE_INT);
        $description = trim((string) ($_POST['description'] ?? ''));
        $specifications = trim((string) ($_POST['specifications'] ?? ''));
        $status = (string) ($_POST['status'] ?? 'active');
        $categories = ['Ruang Kelas','Aula','Proyektor','Audio','Laptop','Lainnya'];
        if (strlen($name) < 3 || strlen($name) > 120 || !preg_match('/^[A-Z0-9\-]{2,30}$/', $code)
            || !in_array($category, $categories, true) || strlen($location) < 3 || strlen($location) > 160
            || $capacity === false || $capacity < 0 || $capacity > 100000
            || $unitTotal === false || $unitTotal < 1 || $unitTotal > 10000
            || strlen($description) > 2000 || strlen($specifications) > 2000 || !in_array($status, ['active','maintenance','inactive'], true)) {
            flash('error', 'Periksa kembali data fasilitas (nama, kode, kategori, lokasi, kapasitas, jumlah, status).');
            redirect('admin.facility.form', $id ? ['id' => $id] : []);
        }
        $pdo = Database::get();
        try {
            $pdo->beginTransaction();
            if ($id) {
                $lock = $pdo->prepare('SELECT id,unit_total FROM facilities WHERE id=? FOR UPDATE');
                $lock->execute([$id]);
                if (!$lock->fetch()) throw new \RuntimeException('Fasilitas tidak ditemukan.');
                $s = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE facility_id=? AND status='approved' AND end_at > NOW()");
                $s->execute([$id]);
                if ($s->fetchColumn() && ($status !== 'active' || $unitTotal < (int) Facility::find($id)['unit_total'])) {
                    throw new \RuntimeException('Tidak bisa menonaktifkan atau mengurangi unit saat masih ada peminjaman disetujui yang belum berakhir.');
                }
                $s = $pdo->prepare('UPDATE facilities SET name=?,code=?,category=?,location=?,capacity=?,unit_total=?,description=?,specifications=?,status=? WHERE id=?');
                $s->execute([$name,$code,$category,$location,$capacity,$unitTotal,$description,$specifications,$status,$id]);
            } else {
                $s = $pdo->prepare('INSERT INTO facilities (name,code,category,location,capacity,unit_total,description,specifications,status) VALUES (?,?,?,?,?,?,?,?,?)');
                $s->execute([$name,$code,$category,$location,$capacity,$unitTotal,$description,$specifications,$status]);
            }
            $pdo->commit();
            flash('success', 'Data fasilitas berhasil disimpan.');
        } catch (\PDOException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            if ($e->getCode() === '23000') { flash('error', 'Kode fasilitas sudah digunakan.'); }
            else throw $e;
        } catch (\RuntimeException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack(); flash('error', $e->getMessage());
        }
        redirect('admin.facilities');
    }
}
