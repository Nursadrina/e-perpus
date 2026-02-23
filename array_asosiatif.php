<?php 
//  array sosiatif adalah array yang menggunkan kunci /"key" => "vallue";
$siswa = [
    [
        "nama " => "indi H. ",
        "nim" => "010203",
        "email " => "indy@gmail.com ",
        "gambar " => "images (2).jpg ",
    ],
    [
        "nama " => "andy k. ",
        "nim" => "030201",
        "email " => "andi@gmail.com ",
        "gambar " => "images.jpg.webp",
    ]
    ];

// echo $siswa[0]["nama "];
// echo "<br>";
// echo $siswa [1]["nim"];
// echo "<br>";
// echo $siswa [1]["email "];
// echo "<br>";
//  echo "<hr> ";

//  foreach ($siswa as $sw ){
//     echo $sw["nama "] . "<br>";
//     echo $sw["nim"] . "<br>";
//     echo $sw["email "] . "<br>";
//     echo '<img src="gambar/' . $sw["gambar "] . '">';
//     echo "<hr> ";
// }
// cara cepat memanggil echo di html <?= $sw["email "]; setelah itu tag penutup
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List siswa</title>
</head>
<body>
    <h2> daftar siswa</h2>
    <?php foreach($siswa as $sw ){ ?>
        <ul>
            <li>Nama    : <?php echo $sw["nama "]; ?></li>
            <li>Nim     : <?php echo $sw["nim"] ;?></li>
            <li>Email   : <?php echo $sw["email "] ;?></li>
            <li>Gambar  : <?php  echo '<img src="gambar/' . $sw["gambar "] . '">' ;?></li>
        </ul>
     <?php } ?>
</body>
</html>

