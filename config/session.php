<?php
/**
 * Stateless-friendly session & RBAC helper for SIMPONI-BPS.
 * Restores $_SESSION from an HMAC-SHA256 signed HttpOnly cookie so auth
 * persists across stateless Vercel container instances.
 */

function simponi_cookie_secret(): string
{
    $secret = getenv('APP_SECRET');
    if ($secret !== false && $secret !== '') {
        return $secret;
    }
    return hash('sha256', 'simponi-bps-stateless-session-2026');
}

function simponi_base_path(): string
{
    return '/';
}

function simponi_is_https(): bool
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }
    if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
        return true;
    }
    return false;
}

function simponi_session_start(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        @session_start();
    }

    if (empty($_SESSION['login']) && !empty($_COOKIE['simponi_auth'])) {
        $parts = explode('.', $_COOKIE['simponi_auth'], 2);
        if (count($parts) === 2) {
            [$payloadB64, $sig] = $parts;
            $expected = hash_hmac('sha256', $payloadB64, simponi_cookie_secret());
            if (hash_equals($expected, $sig)) {
                $json = base64_decode(strtr($payloadB64, '-_', '+/'), true);
                $data = $json ? json_decode($json, true) : null;
                if (is_array($data) && !empty($data['role']) && ($data['exp'] ?? 0) > time()) {
                    $_SESSION['login'] = true;
                    $_SESSION['id'] = $data['id'] ?? 0;
                    $_SESSION['username'] = $data['username'] ?? 'user';
                    $_SESSION['nama'] = $data['nama'] ?? 'User';
                    $_SESSION['role'] = $data['role'];
                    $_SESSION['is_guest'] = ($data['role'] === 'guest');
                }
            }
        }
    }
}

function simponi_set_auth_session(array $user): void
{
    simponi_session_start();

    $role = $user['role'] ?? 'guest';
    $_SESSION['login'] = true;
    $_SESSION['id'] = (int)($user['id'] ?? 0);
    $_SESSION['username'] = (string)($user['username'] ?? 'guest');
    $_SESSION['nama'] = (string)($user['nama'] ?? 'Guest Demo');
    $_SESSION['role'] = $role;
    $_SESSION['is_guest'] = ($role === 'guest');

    $payload = [
        'id' => $_SESSION['id'],
        'username' => $_SESSION['username'],
        'nama' => $_SESSION['nama'],
        'role' => $role,
        'exp' => time() + (60 * 60 * 12), // 12 hours
    ];

    $payloadB64 = rtrim(strtr(base64_encode(json_encode($payload)), '+/', '-_'), '=');
    $sig = hash_hmac('sha256', $payloadB64, simponi_cookie_secret());
    $token = $payloadB64 . '.' . $sig;

    setcookie('simponi_auth', $token, [
        'expires' => time() + (60 * 60 * 12),
        'path' => simponi_base_path(),
        'secure' => simponi_is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function simponi_clear_auth_session(): void
{
    simponi_session_start();
    $_SESSION = [];
    if (session_status() === PHP_SESSION_ACTIVE) {
        @session_destroy();
    }

    setcookie('simponi_auth', '', [
        'expires' => time() - 3600,
        'path' => simponi_base_path(),
        'secure' => simponi_is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function simponi_is_guest(): bool
{
    return (($_SESSION['role'] ?? '') === 'guest') || !empty($_SESSION['is_guest']);
}

function simponi_require_login(string $loginRedirect = '../index.php'): void
{
    simponi_session_start();
    if (empty($_SESSION['login'])) {
        header("Location: {$loginRedirect}");
        exit;
    }
}

function simponi_require_admin(string $fallbackRedirect = 'index.php'): void
{
    simponi_require_login('../index.php');
    if (($_SESSION['role'] ?? '') !== 'admin' || simponi_is_guest()) {
        header("Location: {$fallbackRedirect}?denied=users");
        exit;
    }
}

function simponi_block_guest_write(string $redirect = 'index.php'): void
{
    simponi_require_login('../index.php');
    if (simponi_is_guest()) {
        $safeRedirect = htmlspecialchars($redirect, ENT_QUOTES, 'UTF-8');
        echo "<script>alert('Mode Guest bersifat demo (read-only). Data tidak dapat diubah.'); window.location='{$safeRedirect}';</script>";
        exit;
    }
}

function simponi_guest_banner(): string
{
    if (!simponi_is_guest()) {
        return '';
    }
    return '<div class="alert alert-warning d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4" style="border-radius:14px; border:1px solid #fed7aa; background:#fff7ed; color:#9a3412;">'
        . '<div><strong><i class="fa fa-eye me-1"></i> Mode Guest (Demo Dummy):</strong> Anda sedang melihat simulasi data SIMPONI-BPS. Aksi ubah/hapus data &amp; menu <strong>Users</strong> dinonaktifkan.</div>'
        . '<a href="../auth/logout.php" class="btn btn-sm btn-outline-danger">Keluar Mode Guest</a>'
        . '</div>';
}
