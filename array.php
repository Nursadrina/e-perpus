<?php 
$foods = ["nasi goreng ", "batagor ", "bakso ","soto ", ];
echo $foods [0];

echo "<br>";
// menggunakan for
for ($i = 0 ; $i<count($foods); $i ++ )
echo $foods [$i];
echo "<br>";
foreach ( $foods as $food )
echo $food;
echo "<br>";
//   cara menghapus isi erray -->
//  data yang terhapus akan terhapus tapi indexnya masih tetp seperti awal dn tidak akan berubah ubah -->
//  menghapus isi erray -->
   unset($foods [1]);


   $nilai = [70, 85, 90, 65, 80];

foreach ($nilai as $n) {
    $status = ($n >= 75) ? "LULUS" : "TIDAK LULUS"; 
    echo "Nilai $n = $status <br>";
}

// hitung setelah foreach
$tertinggi = max($nilai);
$terendah  = min($nilai);
$rata      = array_sum($nilai) / count($nilai);

echo "<hr>";
echo "Nilai Tertinggi = $tertinggi <br>";
echo "Nilai Terendah  = $terendah <br>";
echo "Rata-rata       = " . number_format($rata, 2);
?>
<!-- buka tag html dan menuliskan tag php  di li -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>list makanan faforit</h3>
    <ul>
        <?php foreach ( $foods as $food ) { ?>
            <li><?php echo $food ?></li>
        <?php } ?>
    </ul>
</body>
</html>

