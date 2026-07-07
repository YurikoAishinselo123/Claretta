<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $penulis = $_SESSION['username'];

    if (empty($judul) || empty($kategori) || empty($isi)) {
        $_SESSION['error'] = 'Semua field wajib diisi!';
        header("Location: tambah.php");
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO berita (judul, kategori, isi, penulis) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $judul, $kategori, $isi, $penulis);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = 'Berita berhasil ditambahkan.';
        header("Location: berita.php");
    } else {
        $_SESSION['error'] = 'Gagal menambahkan berita: ' . $conn->error;
        header("Location: tambah.php");
    }
    $stmt->close();
} else {
    header("Location: berita.php");
}
exit();
