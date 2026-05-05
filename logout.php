<?php
// File untuk logout user dari sistem perpustakaan
// Ketika user logout, semua data session akan dihapus

// Memulai session untuk mengakses data session yang ada
session_start();

// Menghapus semua data session yang tersimpan
// session_unset() menghapus semua variabel session
session_unset();

// Menghancurkan session sepenuhnya
// session_destroy() menghapus session dari server
session_destroy();

// Mengarahkan user kembali ke halaman login
// header() mengirim header HTTP Location untuk redirect
header("Location: index.php");

// Menghentikan eksekusi script agar tidak ada kode lain yang dijalankan
exit();
?>
