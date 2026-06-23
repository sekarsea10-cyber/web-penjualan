<?php
include 'koneksi.php';
$new_pass = password_hash('admin123', PASSWORD_DEFAULT);
mysqli_query($conn, "UPDATE tb_user SET password='$new_pass' WHERE username='admin'");
echo "Password admin updated";
?>