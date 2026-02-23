<?php
$koneksi = mysqli_connect("localhost", "root", "", "wisata_ntt");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
include "db/connect.php";

$query = mysqli_query($koneksi, "SELECT * FROM destinasi");
?>

<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="c.css">
</head>
<body>

<section class="Destination">
  <div class="gambargng">

    <?php while ($row = mysqli_fetch_assoc($query)): ?>
      <div class="gambar">
        <img src="<?= $row['img']; ?>" alt="<?= $row['nama']; ?>">
        <div class="gambar-text">
          <h3><?= $row['nama']; ?></h3>
          <a href="detail.php?id=<?= $row['id']; ?>" class="detail-btn">Lihat Detail</a>
        </div>
      </div>
    <?php endwhile; ?>

  </div>
</section>

</body>
</html>
