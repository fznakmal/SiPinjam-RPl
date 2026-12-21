<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{Database,Notification};
use App\Models\{Booking,Facility};
use function App\Core\{check_csrf,date_from_input,flash,must_borrower,redirect,view};

final class BookingController
{
    public function index(): void
    {
        $u = must_borrower();
        $status = (string) ($_GET['status'] ?? '');
        $bookings = Booking::list((int) $u['id'], ['status' => $status]);
        view('bookings/index', ['title' => 'Peminjaman saya', 'bookings' => $bookings, 'status' => $status]);
    }

    public function create(): void
    {
        must_borrower();
        $facility = Facility::find((int) ($_GET['id'] ?? 0));
        if (!$facility || $facility['status'] !== 'active') {
            flash('error', 'Pilih fasilitas yang masih aktif.'); redirect('facilities');
        }
        view('bookings/create', ['title' => 'Ajukan peminjaman', 'facility' => $facility]);
    }

    public function store(): void
    {
        $u = must_borrower(); check_csrf();
        $id = (int) ($_POST['facility_id'] ?? 0);
        $start = date_from_input($_POST['start_at'] ?? null);
        $end = date_from_input($_POST['end_at'] ?? null);
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
        $purpose = trim((string) ($_POST['purpose'] ?? ''));
        $pic = trim((string) ($_POST['pic_name'] ?? ''));
        $facility = Facility::find($id);
        if (!$facility || $facility['status'] !== 'active' || !$start || !$end || $start >= $end || $start < date('Y-m-d H:i:s')
            || $quantity === false || $quantity < 1 || $quantity > (int) $facility['unit_total']
            || strlen($purpose) < 10 || strlen($purpose) > 500 || strlen($pic) < 3 || strlen($pic) > 120) {
            flash('error', 'Data belum valid. Pilih jadwal masa depan (jam selesai setelah mulai), jumlah unit sesuai stok, serta isi keperluan minimal 10 karakter.');
            redirect('booking.create', ['id' => $id]);
        }
        $pdo = Database::get();
        try {
            $pdo->beginTransaction();
            // Kunci baris fasilitas untuk menyelaraskan validasi dengan approval admin.
            $s = $pdo->prepare('SELECT id,status FROM facilities WHERE id=? FOR UPDATE');
            $s->execute([$id]); $current = $s->fetch();
            if (!$current || $current['status'] !== 'active' || Facility::available($id, $start, $end) < $quantity) {
                $pdo->rollBack(); flash('error', 'Unit tidak tersedia pada jadwal tersebut. Silakan pilih waktu lain.');
                redirect('booking.create', ['id' => $id]);
            }
            $code = 'PJM-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $s = $pdo->prepare("INSERT INTO bookings (booking_code,user_id,facility_id,start_at,end_at,quantity,purpose,pic_name,status) VALUES (?,?,?,?,?,?,?,?, 'pending')");
            $s->execute([$code,$u['id'],$id,$start,$end,$quantity,$purpose,$pic]);
            $bookingId = (int) $pdo->lastInsertId();
            $admins = $pdo->query("SELECT id FROM users WHERE role='admin'")->fetchAll();
            foreach ($admins as $admin) {
                Notification::create((int) $admin['id'], $bookingId, 'Pengajuan baru', $u['name'] . ' mengajukan ' . $facility['name'] . ' (' . $code . ').');
            }
            $pdo->commit();
            flash('success', 'Pengajuan ' . $code . ' berhasil dikirim dan menunggu verifikasi admin.');
            redirect('bookings');
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }
}
