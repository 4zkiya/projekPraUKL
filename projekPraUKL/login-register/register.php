<?php
include_once '../includes/koneksi.php';

$username       = $_POST['username'];
$email          = $_POST['email'];
$password       = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role           = 'user';

$cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

    if(mysqli_num_rows($cek) > 0){
        echo "Username sudah digunakan!";
    } else {

        $sql = "INSERT INTO users (username, email, password, role)
                VALUES ('$username', '$email', '$password', '$role')";

        if(mysqli_query($conn, $sql)){
            header("Location: login_form.php");
            exit;
        } else {
            echo "Gagal daftar!";
        }
    }

$conn->close();
?>