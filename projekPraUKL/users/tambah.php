<?php
require_once '../includes/koneksi.php';

session_start();
$id_user = $_SESSION['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $judul  = $_POST['judul_tugas'];
    $deskripsi  = $_POST['deskripsi'];
    $deadline   = $_POST['deadline'];
    $kategori   = $_POST['kategori'];
    $status     = 'Belum';

    $sql = "INSERT INTO tugas (judul, deskripsi, deadline, id_kategori, id_user, status)
    VALUES ('$judul', '$deskripsi', '$deadline', '$kategori', '$id_user', '$status')";
        if (mysqli_query($conn, $sql)) {
            echo "Tugas berhasil ditambahkan.";
        }else{
            echo "Error" . $sql . "<br>" . mysqli_error($conn);
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tugas</title>
</head>
<body>
    <form action="">

    
    </form>
</body>
</html>