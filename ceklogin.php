<?php
session_start();

$users = [
    "Admin" => "pass@admiN1",
    "Anita" => "pass@anitA2",
    "Sapta" => "pass@saptA3",
    "mahasiswa" => "ilkom123" 
];

$username = $_POST['username'];
$password = $_POST['password'];

if (array_key_exists($username, $users)) {

    if ($users[$username] == $password) {
        // --- LOGIN BERHASIL ---
        // Simpan username ke session [cite: 156]
        $_SESSION['username'] = $username;
        // Arahkan ke dashboard [cite: 158]
        header('Location: dashboard.php');
        exit();
    } else {
        // --- GAGAL: Password Salah ---
        // (Poin 5)
        header('Location: login.php?error=1');
        exit();
    }
} else {
    // --- GAGAL: Username Tidak Terdaftar ---
    // (Poin 5)
    header('Location: login.php?error=2');
    exit();
}
?>