<?php
include 'config.php';

// Ganti 'admin' dengan username admin kamu
$username = 'admin';
$newPassword = password_hash('admin123', PASSWORD_DEFAULT);

$query = "UPDATE users SET password = '$newPassword' WHERE username = '$username'";
if (mysqli_query($conn, $query)) {
    echo "Password admin berhasil di-hash ulang.";
} else {
    echo "Gagal update password.";
}
?>
