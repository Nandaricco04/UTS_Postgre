<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

$name = trim((string)($_POST['Name'] ?? ''));

if ($name === '') {
    http_response_code(400);
    exit('Name tidak valid.');
}

try {
    qparams('DELETE FROM public."MB-Data" WHERE "Name" = $1', [$name]);
    header('Location: data.php');
    exit;
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Gagal menghapus: Query gagal: ' . htmlspecialchars($e->getMessage());
}