<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'] ?? 0;

if ($id) {
    $stmt = $conn->prepare("DELETE FROM berita WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = 'Berita berhasil dihapus.';
    } else {
        $_SESSION['error'] = 'Gagal menghapus berita: ' . $conn->error;
    }
    $stmt->close();
} else {
    $_SESSION['error'] = 'ID Berita tidak valid.';
}

header("Location: berita.php");
exit();
