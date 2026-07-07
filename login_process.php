<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $_SESSION['error'] = 'Username dan password wajib diisi!';
        header("Location: index.php");
        exit();
    }

    $stmt = $conn->prepare("SELECT id, username, password, level FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['level'] = $row['level'];
            $_SESSION['success_login'] = 'Selamat datang, ' . htmlspecialchars($row['username']) . '!';
            header("Location: dashboard.php");
            exit();
        } else {
            $_SESSION['error'] = 'Password salah!';
            header("Location: index.php");
            exit();
        }
    } else {
        $_SESSION['error'] = 'Username tidak ditemukan!';
        header("Location: index.php");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
