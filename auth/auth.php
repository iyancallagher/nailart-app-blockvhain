<?php
session_start();

// Kalau mau buyer wajib login:
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'buyer') {
    // kalau guest boleh lihat katalog, hapus block ini
    header("Location: login.php");
    exit;
}

