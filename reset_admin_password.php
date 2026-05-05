<?php
// Script untuk reset password admin ke plain text untuk testing
include 'config.php';

// Reset password admin ke plain text
$plain_password = 'admin123';
$update_admin = "UPDATE admin SET password = '$plain_password' WHERE username = 'admin'";

if (mysqli_query($conn, $update_admin)) {
    echo "✅ Password admin berhasil direset ke plain text: admin123<br>";
    echo "Sekarang bisa login dengan: admin / admin123<br>";
} else {
    echo "❌ Gagal reset password admin: " . mysqli_error($conn) . "<br>";
}

// Reset password siswa ke plain text juga
$update_siswa = "UPDATE anggota SET password = '123' WHERE username = 'derel'";

if (mysqli_query($conn, $update_siswa)) {
    echo "✅ Password siswa 'derel' berhasil direset ke plain text: 123<br>";
} else {
    echo "❌ Gagal reset password siswa: " . mysqli_error($conn) . "<br>";
}

echo "<br><strong>🎉 Password telah direset untuk testing!</strong><br>";
echo "<strong>📝 Hapus file ini setelah testing selesai.</strong><br>";
echo "<a href='index.php'>Kembali ke Login</a>";
?>
