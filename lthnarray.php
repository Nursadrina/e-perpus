<?php 
// <-- nomor 1 -->
$nsiswa= ["lisa, ","sifa, ","alif, ", "diva, ", "intan. "];
echo $nsiswa [0] ;
echo $nsiswa [1];
echo $nsiswa [2];
echo $nsiswa [3];
echo $nsiswa [4];
echo "<br>", "<hr>";

// <-- nomor 2 -->
$angka = 1;
echo "<table border='1'>";
echo "<tr><th>No</th><th>Nama</th></tr>"; 
foreach ($nsiswa as $siswa) {
    echo "<tr><td>$angka</td><td>$siswa</td></tr>";
    $angka++;
}
echo "</table>";
echo "<br>","<hr>";

// <-- nomor 3 -->
for ($i = 0 ; $i<count($nsiswa); $i ++ )
echo $nsiswa [$i];
echo "<br>","<hr>";

// <-- nomor 4 -->
$nsiswa[5] = " martin";
echo $nsiswa[5],"<br>";
for ($i = 0 ; $i<count($nsiswa); $i ++ )
echo $nsiswa [$i];
echo "<br>","<hr>";

// <-- nomor 5 -->
unset($nsiswa[1]);
echo "<br>";
print_r($nsiswa);
echo "<br>","<hr>";

// <-- nomor 6 -->
echo $nsiswa [3];
echo "<br>","<hr>";

// <-- nomor 7 -->
$nilai= [70, 85, 90, 65, 80,];
for ($i =0 ; $i < count($nilai); $i++) {
    if ($nilai[$i]>= 75){
    echo " Nilai $nilai[$i] = LULUS, ";
}else{
    echo " Nilai $nilai[$i] = TIDAk lULUS, ";
}
}
echo "<br>","<hr>";

// <-- nomor 8 -->
echo $nilai [2];
echo "<br>","<hr>";

// <-- nomor 9 -->
// 78 = nilai dari penjumblahan semua nilai array dan dibagi  dengn bnyknya jumblah elemen dlam sebuh arrray
$rata= 78;
if ($rata >= 75 ){
    echo "lulus dengan rata-rata $rata ";
}else {
    echo "Tidak lulus dengan rata-rata $rata ";
}
echo "<br>","<hr>";

// <-- nomor 10 -->
foreach ($nilai as $n) {
    $status = ($n >= 75) ? "LULUS" : "TIDAK LULUS"; 
    echo "Nilai $n = $status <br>";
}
$tertinggi = max($nilai);
$terendah  = min($nilai);
$rata      = array_sum($nilai) / count($nilai);
echo "<br>";
echo "Nilai Tertinggi = $tertinggi <br>";
echo "Nilai Terendah  = $terendah <br>";
echo "Rata-rata       = " . number_format($rata, 2);

?>