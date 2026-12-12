<?php
declare(strict_types=1);
session_start();

function redirectWithMessage(string $type, string $message, array $old = []): never
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    $_SESSION['old'] = $old;
    header('Location: /index.php#contact', true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /index.php#contact', true, 303);
    exit;
}

$submittedToken = (string)($_POST['csrf_token'] ?? '');
$sessionToken = (string)($_SESSION['csrf_token'] ?? '');
if ($sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
    redirectWithMessage('error', 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.');
}

$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));
$old = ['name' => $name, 'email' => $email, 'message' => $message];

if ($name === '' || mb_strlen($name) > 100) {
    redirectWithMessage('error', 'Nama wajib diisi dan maksimal 100 karakter.', $old);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
    redirectWithMessage('error', 'Masukkan alamat email yang valid (maksimal 150 karakter).', $old);
}
if ($message === '' || mb_strlen($message) > 3000) {
    redirectWithMessage('error', 'Pesan wajib diisi dan maksimal 3.000 karakter.', $old);
}

try {
    require __DIR__ . '/config.php';
    $pdo = getDatabaseConnection();
    $statement = $pdo->prepare(
        'INSERT INTO contacts (name, email, message) VALUES (:name, :email, :message)'
    );
    $statement->execute([
        ':name' => $name,
        ':email' => $email,
        ':message' => $message,
    ]);

    unset($_SESSION['old']);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Terima kasih! Pesan kamu berhasil disimpan.'];
    header('Location: /index.php#contact', true, 303);
    exit;
} catch (Throwable $exception) {
    error_log('Contact form save failed: ' . $exception->getMessage());
    redirectWithMessage('error', 'Pesan belum dapat disimpan. Silakan coba kembali beberapa saat lagi.', $old);
}
