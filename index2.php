<?php 
// koneksi ke dtabase
// host = localhost
// user = root
// pass = ""
// databse = warkop
$conn = mysqli_connect("localhost", "root", "", "warkop_ns");

// mengambil dat dri tabel kopi
$result = mysqli_query($conn,"select * from kopi");
var_dump($result);
// mysqli_fetch ada beberap jenis
//  mysqli_fetch _row  (mengembalikan rray numerlik)
// mysqli_fetch_assoc(mengembalikn array assosiatif)
// while ($kopi = mysqli_fetch_assoc($result) ) {
//     var_dump($kopi);
// }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List kopi</title>
</head>
<body>
    <h1>Menu kopi</h1>
    <table border="1">
        <tr>
            <td>no.</td>
            <td>Nama</td>
            <td>Harga</td>
        </tr>
        <?php while ($kopi = mysqli_fetch_assoc($result)) : ?>
        <tr>
            <td>1</td>
            <td><?= $kopi ["nama"] ;?></td>
            <td><?= $kopi ["harga"] ;?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>