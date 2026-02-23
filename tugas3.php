<?php 
$buku =  [
    [
        "gambar " =>"hujan.png",
        " judul" => "Hujan Kepagian",
        "Penulis" => "Nugroho Notosusanto ",
        " penerbit" => "Balai Pustaka",
        " Halaman" => "62 Halaman",
    ],
    [
        
        "gambar " =>"sangpemimpi.jpg",
        " judul" => "Sang Pemimpi",
        "Penulis" => "Andrea Hirata",
        " penerbit" => "PT. Bentang Pustaka ",
        " Halaman" => "292 Halaman",
    ],
    [
        
        "gambar " =>"milea.jpg",
        " judul" => "Suara dari Dilan",
        "Penulis" => " Pidi Baiq",
        " penerbit" => "Pastel Books ",
        " Halaman" => "360 halaman",
    ],
    [
        
        "gambar " =>"menara.jpg",
        " judul" => "Negeri 5 Menara",
        "Penulis" => " Ahmad Fuadi",
        " penerbit" => "PT. Gramedia Pustaka Utama ",
        " Halaman" => "423 halaman",
    ],
    ];
    foreach ($buku as $bk ){
}
$angka = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2> Daftar Buku </h2>
    <table border="1">
  <tr>
    <th>No</th>
    <th>Gambar</th>
    <th>Judul Buku</th>
    <th>Penulis</th>
    <th>Penerbit</th>
    <th>halaman</th>
  </tr>
  <?php foreach ($buku as $bk ){ ?>
  <tr>
    <td><?php echo $angka++; ?></td>
    <td><?php  echo '<img src="imgbook/' . $bk["gambar "] . '">'; ;?></td>
    <td><?php echo $bk[" judul"]; ?></td>
    <td><?php echo $bk["Penulis"]; ?></td>
    <td><?php echo $bk[" penerbit"]; ?></td>
    <td><?php echo $bk[" Halaman"]; ?></td>
  </tr>
  <?php } ?>
</body>
</html>