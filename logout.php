<?php
// (Poin 4c) - Proses Logout
session_start(); // [cite: 217]

// Hapus semua data session
session_unset();

// Hancurkan session [cite: 218]
session_destroy();

// Arahkan kembali ke halaman login [cite: 220]
header('Location: login.php');
exit();
?>