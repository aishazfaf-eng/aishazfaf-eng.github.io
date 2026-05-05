<?php
// Script untuk mengupdate password yang sudah ada menjadi hash
// Jalankan script ini sekali setelah implementasi hashing

include 'config.php';

// Update password admin
$admin_password = 'admin123'; // Password plain text yang lama
$admin_hash = password_hash($admin_password, PASSWORD_DEFAULT);

$update_admin = "UPDATE admin SET password = '$admin_hash' WHERE username = 'admin'";
if (mysqli_query($conn, $update_admin)) {
    echo "✅ Password admin berhasil diupdate ke hash<br>";
} else {
    echo "❌ Gagal update password admin: " . mysqli_error($conn) . "<br>";
}

// Update password siswa yang sudah ada
$siswa_accounts = [
    ['username' => 'derel', 'password' => '123'],
    // Tambahkan akun siswa lainnya jika ada
];

foreach ($siswa_accounts as $account) {
    $hash = password_hash($account['password'], PASSWORD_DEFAULT);
    $update_siswa = "UPDATE anggota SET password = '$hash' WHERE username = '{$account['username']}'";

    if (mysqli_query($conn, $update_siswa)) {
        echo "✅ Password siswa '{$account['username']}' berhasil diupdate ke hash<br>";
    } else {
        echo "❌ Gagal update password siswa '{$account['username']}': " . mysqli_error($conn) . "<br>";
    }
}

echo "<br><strong>🎉 Semua password lama telah diupdate ke format hash!</strong><br>";
echo "<strong>📝 Catatan:</strong> Hapus file ini setelah menjalankan untuk keamanan.<br>";
echo "<a href='index.php'>Kembali ke Login</a>";
?>
