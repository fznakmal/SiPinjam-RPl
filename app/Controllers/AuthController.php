<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\App;
use App\Core\Database;
use App\Core\Mailer;
use App\Models\User;
use PDOException;
use function App\Core\{check_csrf,csrf,flash,redirect,url,user,view};

final class AuthController
{
    public function login(): void
    {
        if (user()) redirect('dashboard');
        view('auth/login', ['title' => 'Masuk']);
    }

    public function loginPost(): void
    {
        check_csrf();
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $attempts = $_SESSION['login_attempts'] ?? ['count' => 0, 'until' => 0];
        if ($attempts['count'] >= 8 && $attempts['until'] > time()) {
            flash('error', 'Terlalu banyak percobaan login. Coba lagi dalam 10 menit.'); redirect('login');
        }
        $u = User::byEmail($email);
        if (!$u || !password_verify($password, $u['password_hash'])) {
            $_SESSION['login_attempts'] = ['count' => ($attempts['until'] > time() ? $attempts['count'] : 0) + 1, 'until' => time() + 600];
            flash('error', 'Email atau password salah.'); redirect('login');
        }
        if (!$u['email_verified_at']) {
            flash('error', 'Akun belum diverifikasi. Silakan cek tautan verifikasi email.'); redirect('login');
        }
        unset($_SESSION['login_attempts']);
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int) $u['id'], 'name' => $u['name'], 'email' => $u['email'], 'role' => $u['role']];
        redirect('dashboard');
    }

    public function register(): void
    {
        if (user()) redirect('dashboard');
        view('auth/register', ['title' => 'Buat akun']);
    }

    public function registerPost(): void
    {
        check_csrf();
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $identifier = trim((string) ($_POST['identifier'] ?? ''));
        $role = (string) ($_POST['role'] ?? 'mahasiswa');
        $password = (string) ($_POST['password'] ?? '');
        if (strlen($name) < 3 || strlen($name) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || !preg_match('/^[A-Za-z0-9.\-]{5,30}$/', $identifier)
            || !in_array($role, ['mahasiswa', 'dosen'], true) || strlen($password) < 8) {
            flash('error', 'Periksa data: nama minimal 3 karakter, NIM/NIDN 5–30 karakter, email valid, password minimal 8 karakter.');
            redirect('register');
        }
        $token = bin2hex(random_bytes(32));
        try {
            User::create($name, $email, $identifier, $role, $password, $token);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                flash('error', 'Email atau NIM/NIDN sudah terdaftar.'); redirect('register');
            }
            throw $e;
        }
        $link = url('verify', ['token' => $token]);
        $sent = Mailer::send($email, 'Verifikasi akun SI-PINJAM', "Halo {$name},\nBuka tautan berikut dalam 24 jam untuk verifikasi akun:\n{$link}");
        if (App::config('environment') === 'local') $_SESSION['dev_link'] = $link;
        flash('success', $sent ? 'Akun dibuat. Buka tautan verifikasi yang dikirimkan.' : 'Akun dibuat, tetapi pengiriman email gagal. Hubungi admin.');
        redirect('login');
    }

    public function verify(): void
    {
        $token = (string) ($_GET['token'] ?? '');
        $u = strlen($token) === 64 ? User::byToken('verification_token_hash', $token) : null;
        if (!$u || !$u['verification_expires_at'] || strtotime($u['verification_expires_at']) < time()) {
            flash('error', 'Tautan verifikasi tidak valid atau kedaluwarsa.'); redirect('login');
        }
        $s = Database::get()->prepare('UPDATE users SET email_verified_at=NOW(), verification_token_hash=NULL, verification_expires_at=NULL WHERE id=?');
        $s->execute([$u['id']]);
        unset($_SESSION['dev_link']);
        flash('success', 'Akun berhasil diverifikasi. Silakan login.'); redirect('login');
    }

    public function forgot(): void
    {
        view('auth/forgot', ['title' => 'Lupa password']);
    }

    public function forgotPost(): void
    {
        check_csrf();
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $u = User::byEmail($email);
        if ($u) {
            $token = bin2hex(random_bytes(32));
            $s = Database::get()->prepare('UPDATE users SET reset_token_hash=?,reset_expires_at=DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id=?');
            $s->execute([hash('sha256', $token), $u['id']]);
            $link = url('reset', ['token' => $token]);
            Mailer::send($email, 'Reset password SI-PINJAM', "Buka tautan ini dalam 1 jam untuk mengubah password:\n{$link}");
            if (App::config('environment') === 'local') $_SESSION['dev_link'] = $link;
        }
        flash('success', 'Jika email terdaftar, tautan reset password telah dikirim.'); redirect('login');
    }

    public function reset(): void
    {
        $token = (string) ($_GET['token'] ?? '');
        $u = strlen($token) === 64 ? User::byToken('reset_token_hash', $token) : null;
        if (!$u || !$u['reset_expires_at'] || strtotime($u['reset_expires_at']) < time()) {
            flash('error', 'Tautan reset sudah tidak valid.'); redirect('forgot');
        }
        view('auth/reset', ['title' => 'Buat password baru', 'token' => $token]);
    }

    public function resetPost(): void
    {
        check_csrf();
        $token = (string) ($_POST['token'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $u = strlen($token) === 64 ? User::byToken('reset_token_hash', $token) : null;
        if (!$u || !$u['reset_expires_at'] || strtotime($u['reset_expires_at']) < time() || strlen($password) < 8) {
            flash('error', 'Tautan kedaluwarsa atau password kurang dari 8 karakter.'); redirect('forgot');
        }
        $s = Database::get()->prepare('UPDATE users SET password_hash=?,reset_token_hash=NULL,reset_expires_at=NULL WHERE id=?');
        $s->execute([password_hash($password, PASSWORD_DEFAULT), $u['id']]);
        unset($_SESSION['dev_link']);
        flash('success', 'Password berhasil diubah. Silakan masuk.'); redirect('login');
    }

    public function logout(): void
    {
        check_csrf();
        $_SESSION = [];
        session_regenerate_id(true);
        flash('success', 'Berhasil keluar dari SI-PINJAM.'); redirect('login');
    }
}
