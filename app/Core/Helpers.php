<?php
declare(strict_types=1);

namespace App\Core;

use DateTimeImmutable;
use DateTimeZone;

function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $route = '', array $params = []): string
{
    $base = rtrim((string) App::config('base_url'), '/');
    if ($route === '') {
        return $base . '/';
    }
    return $base . '/index.php?' . http_build_query(['r' => $route] + $params);
}

function asset(string $path): string
{
    return rtrim((string) App::config('base_url'), '/') . '/assets/' . ltrim($path, '/');
}

function redirect(string $route, array $params = []): never
{
    header('Location: ' . url($route, $params), true, 303);
    exit;
}

function flash(string $type, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$type] = $message;
        return null;
    }
    $result = $_SESSION['flash'][$type] ?? null;
    unset($_SESSION['flash'][$type]);
    return $result;
}

function csrf(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf()) . '">';
}

function check_csrf(): void
{
    if (!hash_equals(csrf(), (string) ($_POST['_csrf'] ?? ''))) {
        http_response_code(419);
        throw new \RuntimeException('Token keamanan tidak valid. Muat ulang halaman dan coba lagi.');
    }
}

function user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function must_auth(): array
{
    $u = user();
    if (!$u) {
        flash('error', 'Silakan login terlebih dahulu.');
        redirect('login');
    }
    return $u;
}

function must_admin(): array
{
    $u = must_auth();
    if ($u['role'] !== 'admin') {
        http_response_code(403);
        throw new \RuntimeException('Akses ditolak: menu ini khusus admin Sarpras.');
    }
    return $u;
}

function must_borrower(): array
{
    $u = must_auth();
    if (!in_array($u['role'], ['mahasiswa', 'dosen'], true)) {
        http_response_code(403);
        throw new \RuntimeException('Akses hanya untuk mahasiswa atau dosen.');
    }
    return $u;
}

function view(string $template, array $data = []): void
{
    extract($data, EXTR_SKIP);
    ob_start();
    require dirname(__DIR__) . '/Views/' . $template . '.php';
    $content = ob_get_clean();
    require dirname(__DIR__) . '/Views/layout.php';
}

function fmt_date(?string $date, string $format = 'd M Y, H:i'): string
{
    if (!$date) return '-';
    return (new DateTimeImmutable($date, new DateTimeZone('Asia/Jakarta')))->format($format);
}

function status_label(string $status): string
{
    return [
        'pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak',
        'completed' => 'Selesai', 'cancelled' => 'Dibatalkan',
        'active' => 'Aktif', 'maintenance' => 'Perawatan', 'inactive' => 'Nonaktif',
    ][$status] ?? ucfirst($status);
}

function category_icon(string $category): string
{
    return ['Ruang Kelas' => 'monitor', 'Aula' => 'building', 'Proyektor' => 'projector',
        'Audio' => 'speaker', 'Laptop' => 'laptop', 'Lainnya' => 'package'][$category] ?? 'package';
}

function date_from_input(mixed $value): ?string
{
    if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $value)) return null;
    $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $value, new DateTimeZone('Asia/Jakarta'));
    return $date && $date->format('Y-m-d\TH:i') === $value ? $date->format('Y-m-d H:i:s') : null;
}

function icon(string $name, int $size = 20): string
{
    $icons = [
        'grid' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'box' => '<path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5M12 22V12"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'check-circle' => '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
        'x' => '<path d="M18 6 6 18M6 6l12 12"/>',
        'x-circle' => '<circle cx="12" cy="12" r="9"/><path d="m9 9 6 6M15 9l-6 6"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'arrow-right' => '<path d="M5 12h14m-6-6 6 6-6 6"/>',
        'arrow-left' => '<path d="m12 19-7-7 7-7M5 12h14"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
        'filter' => '<path d="M4 7h16M7 12h10M10 17h4"/>',
        'bell' => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>',
        'users' => '<circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M17 5a3 3 0 0 1 0 6m1 4a5 5 0 0 1 3 5"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'file' => '<path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9Z"/><path d="M13 2v7h7M8 15h8M8 18h6"/>',
        'download' => '<path d="M12 3v12m-5-5 5 5 5-5M4 17v3h16v-3"/>',
        'logout' => '<path d="M10 17l5-5-5-5m5 5H3M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'building' => '<rect x="4" y="3" width="16" height="19" rx="2"/><path d="M8 7h2m4 0h2M8 11h2m4 0h2M8 15h2m4 0h2M10 22v-4h4v4"/>',
        'monitor' => '<rect x="3" y="4" width="18" height="14" rx="2"/><path d="M8 22h8m-4-4v4"/>',
        'projector' => '<rect x="2" y="6" width="20" height="12" rx="3"/><circle cx="16" cy="12" r="3"/><path d="M6 10h2m-2 4h2M7 18v3m10-3v3"/>',
        'speaker' => '<rect x="5" y="2" width="14" height="20" rx="2"/><circle cx="12" cy="15" r="4"/><circle cx="12" cy="7" r="1"/>',
        'laptop' => '<rect x="4" y="3" width="16" height="13" rx="2"/><path d="m2 20 2-4h16l2 4H2Z"/>',
        'package' => '<path d="M12 2 3 7v10l9 5 9-5V7l-9-5ZM3 7l9 5 9-5M12 22V12"/>',
        'shield' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/>',
        'chart' => '<path d="M3 3v18h18M7 16v-4m5 4V8m5 8V5"/>',
        'sliders' => '<path d="M4 7h16M4 17h16"/><circle cx="9" cy="7" r="2" fill="currentColor" stroke="none"/><circle cx="16" cy="17" r="2" fill="currentColor" stroke="none"/>',
        'info' => '<circle cx="12" cy="12" r="10"/><path d="M12 11v6M12 7h.01"/>',
        'mail' => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m3 6 9 7 9-7"/>',
        'map' => '<path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3V6ZM9 3v15M15 6v15"/>',
        'sparkles' => '<path d="m12 3 1.5 5L19 10l-5.5 2-1.5 5-1.5-5L5 10l5.5-2L12 3ZM19 17l.7 2.3L22 20l-2.3.7L19 23l-.7-2.3L16 20l2.3-.7L19 17Z"/>',
        'refresh' => '<path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.5 9A7 7 0 0 1 18 7l2 5M4 12l2 5a7 7 0 0 0 12.5-2"/>',
    ];
    $paths = $icons[$name] ?? $icons['box'];
    $s = max(12, min(40, $size));
    return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths . '</svg>';
}
