<!-- <?php 
// echo "HALLO WORD";
// $nama = "Nursadrina";
// $Umur = "15";
// $alamt= "Asrama MAKN ENDE";
// $belajar_PHP = true ;
// echo "Halo, nama saya ". $nama . " ,umur saya " . $Umur . " tahun ,  saya tinggal di ". $alamt ."<br>" ;

// if ($belajar_PHP){
//     echo "saya sedang belajar PHP";
// }
// else {
//     echo " saya tidak belajar PHP";
// }

// $angka1 = 15 ;
// $angka2 = 10 ;
 
// $penjumblahan = $angka1 + $angka2 ;
// $pengurangan  = $angka1 - $angka2 ;

// echo  "Hasil penjumblahan : " . $penjumblahan . "<br>" ;
// echo " Hasil Pengurangan : "  . $pengurangan . "<br>" ;

// $umur = 14;

// if  ($umur < 6) {
//     $kategori = "Balita";
// }
// elseif ($umur >=6 && $umur <=12 ) {
//     $kategori = "Anak-anak";
// }
// elseif ($umur >=13 && $umur <=17){
//     $kategori = "Remaja";
// }
// elseif ($umur >=18 && $umur <=25){
//     $kategori = "Dewasa muda";
// }
// elseif ($umur >=26 && $umur <=50){
//     $kategori = "Dewasa";
// }
// else {
//     $kategori = "Lansia";
// }

// echo "Umur anda : $umur <br>";
// echo "Kategori : $kategori ";


// $teori = 80;
// $paktek = 80;

// if  ($teori >=75){
//     if  ($paktek >=75){
//         $hsil = 'Lulus dengan nilai memuaskan' ;
//     }
//     else {
//         $hsil ='Lulus teori, praktik harus remidi';
//     }
// }
// else {
//     if ($teori < 75){
//         if($paktek >= 75) {
//             $hsil= 'Lulus praktik, teori harus remidi';
//         }
//         else {
//             $hsil='Belum lulus, harus remidi keduanya';
//         }
//     }
// }

// echo " Status anda : $hsil ";


// $j= 1;
// while  ($j <= 5) {
//     echo " perulangan ke-$j ";
//     $j++;
// }


// function cekLogin($username, $password) {
//     $data_username = "admin";
//     $data_password = "123456";

//     if ($username === $data_username && $password === $data_password) {
//         return true;
//     } else {
//         return false;
//     }
// }
// function tampilkanPesan($hasil) {
//     if ($hasil === true) {
//         echo "Login berhasil. Selamat datang!";
//     } else {
//         echo "Login gagal. Username atau password salah.";
//     }
// }
// tampilkanPesan(false)

// latihn array (chartgpt)
//  1. menampilkan data  nama
$hewan = ["Kucing ", "Anjing ","Kelinci ", " Burung "," Ular " ] ;

foreach ($hewan as $he){
    echo " $he";
}

//  2. menampilkan data asosiatif
$mahasiswa = [
    "nama" => "Andi",
    "nim" => "12345678",
    "jurusan" => "Informatika"
    ];

    echo "<p>". $mahasiswa["nama"]."</p>";
    echo "<p>Nik: ".$mahasiswa["nim"]."</p>";
    echo "<p>jurusan: ".$mahasiswa["jurusan"]."</p>";

//  3. menmpilkan nota brang 
$barang = ["Pensil", "Pulpen", "Buku", "Penghapus"];

echo "<ul>";
for ($i = 0; $i < count($barang); $i++) {
    echo "<li>" . $barang[$i] . "</li>";
}
echo "</ul>";

//  4. hitung total nilai
$nilai = [80, 75, 90, 85, 70];
foreach ($nilai as $i => $n) {
    echo "Nilai=" . ($i+1) . ": $n<br>";
}
echo  "<br>";
$jumblah = array_sum ($nilai);
echo "$jumblah ";

//  5. dt multidimensi
$siswa = [
    ["nama" => "Ari", "nilai" => 80],
    ["nama" => "Budi", "nilai" => 90],
    ["nama" => "Citra", "nilai" => 85]
];

foreach ($siswa as $data) {
    echo "Nama: " . $data["nama"] . ", Nilai: " . $data["nilai"] . "<br>";
}

//  6. menghitung rata 2 nilai siswa
$siswa = [
    ["nama" => "Ari", "nilai" => 80],
    ["nama" => "Budi", "nilai" => 90],
    ["nama" => "Citra", "nilai" => 85]
];
foreach ($siswa as $data) {
    echo "Nama: " . $data["nama"] . ", Nilai: " . $data["nilai"] . "<br>";
}
$rata      = array_sum($nilai) / count($nilai);
echo "Rata-rata       = " . number_format($rata, 2);

//  perbaikn no 5 dari chrtgpt
$siswa = [
    ["nama" => "Ari", "nilai" => 80],
    ["nama" => "Budi", "nilai" => 90],
    ["nama" => "Citra", "nilai" => 85]
];

$totalNilai = 0;
$jumlahSiswa = count($siswa);

foreach ($siswa as $data) {
    echo "Nama: " . $data["nama"] . ", Nilai: " . $data["nilai"] . "<br>";
    $totalNilai += $data["nilai"];
}

$rata = $totalNilai / $jumlahSiswa;
echo "Rata-rata = " . number_format($rata, 2);

// no . 7.Tampilkan Data Siswa dalam Tabel HTML
$siswa = [
    ["nama" => "Ari", "nilai" => 80],
    ["nama" => "Budi", "nilai" => 90],
    ["nama" => "Citra", "nilai" => 85],
    ["nama" => "Dina", "nilai" => 70]
];
$angka = 1;
echo "<table border='1'>";
echo "<tr><th>No</th><th>Nama</th><th>nilai</th></tr>"; 
foreach ($siswa as $si) {
    echo "<tr><td>$angka</td><td>$siswa</td></tr>";
    $angka++;
}
echo "</table>";

// perbaiknno 7 
$siswa = [
    ["nama" => "Ari", "nilai" => 80],
    ["nama" => "Budi", "nilai" => 90],
    ["nama" => "Citra", "nilai" => 85],
    ["nama" => "Dina", "nilai" => 70]
];

$angka = 1;
$total = 0;

echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>No</th><th>Nama</th><th>Nilai</th></tr>";

foreach ($siswa as $si) {
    echo "<tr>";
    echo "<td>$angka</td>";
    echo "<td>" . $si["nama"] . "</td>";
    echo "<td>" . $si["nilai"] . "</td>";
    echo "</tr>";

    $total += $si["nilai"];
    $angka++;
}

$rata = $total / count($siswa);

// Baris rata-rata
echo "<tr>";
echo "<td colspan='2'><strong>Rata-rata</strong></td>";
echo "<td><strong>" . number_format($rata, 2) . "</strong></td>";
echo "</tr>";

echo "</table>";
//  8.
$produk = [
    ["nama" => "Pensil", "harga" => 2000],
    ["nama" => "Pulpen", "harga" => 3500],
    ["nama" => "Buku", "harga" => 7000],
    ["nama" => "Penghapus", "harga" => 1500]
];
$angka = 1;
echo "<table border='1'>";
echo "<tr><th>No</th><th>Nama produk</th><th>harga</th></tr>";
 foreach ($produk as $pro) {
    echo "<tr>";
    echo "<td>$angka</td>";
    echo "<td>".$pro ["nama"]."</td>";
    echo "<td>".$pro ["harga"]."</td>";
    echo "</tr>";

    $angka++;
 }
?> -->