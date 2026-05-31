<?php
session_start();
require_once __DIR__ . '/config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['toast_msg']  = 'ID tidak valid.';
    $_SESSION['toast_type'] = 'error';
    header('Location: read.php');
    exit;
}

// Cek apakah user ada
$stmt = $pdo->prepare("SELECT id FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    $_SESSION['toast_msg']  = 'Data tidak ditemukan.';
    $_SESSION['toast_type'] = 'error';
    header('Location: read.php');
    exit;
}

// Hapus user
$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([$id]);

$_SESSION['toast_msg']  = 'User has been successfully deleted.';
$_SESSION['toast_type'] = 'success';

header('Location: read.php');
exit;
?>
