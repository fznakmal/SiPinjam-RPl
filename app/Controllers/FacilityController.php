<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\Facility;
use function App\Core\{date_from_input,must_auth,view};

final class FacilityController
{
    public function index(): void
    {
        must_auth();
        $search = trim((string) ($_GET['q'] ?? ''));
        $category = (string) ($_GET['category'] ?? '');
        $facilities = Facility::all(false, $search, $category);
        view('facilities/index', ['facilities' => $facilities, 'title' => 'Katalog fasilitas', 'search' => $search, 'category' => $category]);
    }

    public function show(): void
    {
        must_auth();
        $facility = Facility::find((int) ($_GET['id'] ?? 0));
        if (!$facility || $facility['status'] !== 'active') { http_response_code(404); throw new \RuntimeException('Fasilitas tidak ditemukan.'); }
        view('facilities/show', ['facility' => $facility, 'title' => $facility['name']]);
    }

    public function availability(): void
    {
        must_auth();
        header('Content-Type: application/json; charset=utf-8');
        $facilityId = (int) ($_GET['id'] ?? 0);
        $start = date_from_input($_GET['start'] ?? null);
        $end = date_from_input($_GET['end'] ?? null);
        $facility = Facility::find($facilityId);
        if (!$facility || !$start || !$end || $start >= $end || $start < date('Y-m-d H:i:s')) {
            http_response_code(422);
            echo json_encode(['error' => 'Pilih fasilitas, tanggal, dan jam valid di masa depan.']); return;
        }
        echo json_encode(['available' => Facility::available($facilityId, $start, $end), 'total' => (int) $facility['unit_total']]);
    }
}
