<?php
include_once '../includes/koneksi.php';

// session_start();
// if(!isset($)SESSION[''])

if(!isset($_GET['id_kategori'])){
    $id_kategori    = $_GET['id_kategori'];

    $sql_delete = "DELETE FROM kategori WHERE id_kategori = ?";
    $stmt       =mysqli_prepare($conn, $sql_delete);
    mysqli_stmt_bind_param($stmt, "i", $id_kategori);
    
    if (mysqli_stmt_execute($stmt)){
        header("Location: index.php?status=delete");
        exit();
    }else{
        echo "Error: Gagal menghapus kategori." . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
}else{
    echo "Id Kategori tidak ditemukan.";
}
mysqli_close($conn);
?>