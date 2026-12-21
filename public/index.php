<?php
declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

use App\Controllers\{AuthController,DashboardController,FacilityController,BookingController,AdminController,ReportController,NotificationController};

$routes = [
    'GET' => [
        '' => [DashboardController::class, 'home'],
        'welcome' => [DashboardController::class, 'home'],
        'login' => [AuthController::class, 'login'],
        'register' => [AuthController::class, 'register'],
        'verify' => [AuthController::class, 'verify'],
        'forgot' => [AuthController::class, 'forgot'],
        'reset' => [AuthController::class, 'reset'],
        'dashboard' => [DashboardController::class, 'index'],
        'facilities' => [FacilityController::class, 'index'],
        'facility.show' => [FacilityController::class, 'show'],
        'api.availability' => [FacilityController::class, 'availability'],
        'bookings' => [BookingController::class, 'index'],
        'booking.create' => [BookingController::class, 'create'],
        'admin.bookings' => [AdminController::class, 'bookings'],
        'admin.facilities' => [AdminController::class, 'facilities'],
        'admin.facility.form' => [AdminController::class, 'facilityForm'],
        'reports' => [ReportController::class, 'index'],
        'reports.export' => [ReportController::class, 'export'],
        'notifications' => [NotificationController::class, 'index'],
    ],
    'POST' => [
        'login' => [AuthController::class, 'loginPost'],
        'register' => [AuthController::class, 'registerPost'],
        'forgot' => [AuthController::class, 'forgotPost'],
        'reset' => [AuthController::class, 'resetPost'],
        'logout' => [AuthController::class, 'logout'],
        'booking.store' => [BookingController::class, 'store'],
        'admin.review' => [AdminController::class, 'review'],
        'admin.facility.save' => [AdminController::class, 'facilitySave'],
        'notifications.read' => [NotificationController::class, 'markRead'],
    ],
];

$route = (string) ($_GET['r'] ?? '');
$method = (string) ($_SERVER['REQUEST_METHOD'] ?? 'GET');
try {
    if (!isset($routes[$method][$route])) {
        http_response_code(404);
        throw new RuntimeException('Halaman yang kamu cari tidak ditemukan.');
    }
    [$controller, $action] = $routes[$method][$route];
    (new $controller())->$action();
} catch (Throwable $exception) {
    if (http_response_code() < 400) http_response_code(500);
    error_log('[SI-PINJAM] ' . $exception);
    $message = $exception instanceof RuntimeException ? $exception->getMessage() : 'Terjadi kesalahan sistem. Pastikan database dan konfigurasi telah disiapkan.';
    if ($route === 'api.availability') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => $message]);
    } else {
        \App\Core\view('errors/error', ['title' => 'Terjadi kesalahan', 'message' => $message]);
    }
}
