<?php
include_once '../includes/koneksi.php';

$sql = "SELECT * FROM kategori";
$result = mysqli_query($conn, $sql)

if (!$result) {
    die ("Query error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
</head>
<body>
    <table>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>Kategori</th>
            <th>Deadline</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; while($d = mysqli_fetch_assoc($data)) {?>
        <tr>
            <td><?=  $no++ ?></td>
            <td><?=  $d['judul'] ?></td>
            <td><?=  $d['nama_kategori'] ?? '-' ?></td>
            <td><?=  $d['deadline'] ?></td>
            <td><?=  $d['status'] ?></td>
            <td>
                <a href="#" class="btn done"></a>
                <a href="#" class="btn edit"></a>
                <a href="#" class="btn delete"></a>
            </td>
        </tr>
        <?php }?>
    </table>
</body>
</html>