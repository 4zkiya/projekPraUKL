<?php
include_once '../includes/koneksi.php';

$id_kategori    =  $_GET['id_kategori'] ?? 0;
$sql_select     = "SELECT * FROM kategori WHERE id_kategori = $id_kategori";
$result_select  = mysqli_query($conn, $sql_select);
$kategori       = mysqli_fetch_assoc($result_select);

if(!$kategori){
    echo "Kategori tidak ditemukan.";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_kategori  = $_POST['nama_kategori'];
    
    $sql_update = "UPDATE kategori SET
    nama_kategori   = '$nama_kategori'";
    if (mysqli_query($conn, $sql_update)) {
        $sql_select     = "SELECT * FROM kategori WHERE id_kategori = $id_kategori";
        $result_select  = mysqli_query($conn, $sql_select);
        $kategori       = mysqli_fetch_assoc($result_select);
    } else{
        echo "Error: " . $sql_update . "<br>" . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        <label for="nama_kategori">Nama Kategori: </label>
        <input type="text">

        <button type="submit">Perbarui Kategori</button>
    </form>
</body>
</html>