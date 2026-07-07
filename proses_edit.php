<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? 0;
    $judul = trim($_POST['judul'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $isi = trim($_POST['isi'] ?? '');

    if (empty($judul) || empty($kategori) || empty($isi) || empty($id)) {
        $_SESSION['error'] = 'Semua field wajib diisi!';
        header("Location: edit.php?id=" . $id);
        exit();
    }

    $stmt = $conn->prepare("UPDATE berita SET judul = ?, kategori = ?, isi = ? WHERE id = ?");
    $stmt->bind_param("sssi", $judul, $kategori, $isi, $id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = 'Berita berhasil diupdate.';
        header("Location: berita.php");
    } else {
        $_SESSION['error'] = 'Gagal mengupdate berita: ' . $conn->error;
        header("Location: edit.php?id=" . $id);
    }
    $stmt->close();
} else {
    header("Location: berita.php");
}
exit();
