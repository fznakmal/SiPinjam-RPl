<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{PdfWriter,XlsxWriter};
use App\Models\{Booking,Facility};
use function App\Core\{must_admin,status_label,view};

final class ReportController
{
    private function filters(): array
    {
        $from = trim((string) ($_GET['from'] ?? ''));
        $to = trim((string) ($_GET['to'] ?? ''));
        if ($from && (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $from) || !strtotime($from))) $from = '';
        if ($to && (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $to) || !strtotime($to))) $to = '';
        $facilityId = (int) ($_GET['facility_id'] ?? 0);
        return ['from' => $from, 'to' => $to, 'facility_id' => $facilityId ?: null];
    }

    public function index(): void
    {
        must_admin();
        $filters = $this->filters();
        $bookings = Booking::list(null, $filters, 2000);
        $facilities = Facility::all(true);
        $summary = ['total' => count($bookings), 'approved' => 0, 'pending' => 0, 'rejected' => 0];
        foreach ($bookings as $b) if (isset($summary[$b['status']])) $summary[$b['status']]++;
        view('reports/index', ['title'=>'Laporan peminjaman','filters'=>$filters,'bookings'=>$bookings,'facilities'=>$facilities,'summary'=>$summary]);
    }

    public function export(): void
    {
        must_admin();
        $filters = $this->filters();
        $bookings = Booking::list(null, $filters, 10000);
        $headers = ['Kode','Peminjam','Fasilitas','Mulai','Selesai','Keperluan','Unit','Status','Lokasi'];
        $rows = [];
        foreach ($bookings as $b) {
            $rows[] = [
                $b['booking_code'], $b['borrower_name'], $b['facility_name'],
                date('d-m-Y H:i', strtotime($b['start_at'])), date('d-m-Y H:i', strtotime($b['end_at'])),
                $b['purpose'], (string) $b['quantity'], status_label($b['status']), $b['location'],
            ];
        }
        $stamp = date('Ymd-His');
        $type = (string) ($_GET['format'] ?? '');
        if ($type === 'xlsx') XlsxWriter::output('laporan-sipinjam-' . $stamp . '.xlsx', $headers, $rows);
        if ($type === 'pdf') PdfWriter::output('laporan-sipinjam-' . $stamp . '.pdf', $headers, $rows, ($filters['from'] ?: 'Semua') . ' s/d ' . ($filters['to'] ?: 'Semua'));
        http_response_code(400); throw new \RuntimeException('Format laporan tidak dikenal.');
    }
}
