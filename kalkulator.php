<?php 
var_dump($_POST["Angka1"]);
var_dump($_POST["Angka2"]);
echo "<br>";

$angka1 = $_POST["Angka1"];
$angka2 = $_POST["Angka2"];
$operator= $_POST["operator"];

if($operator === "+"){
    $hasil= $angka1 + $angka2;
}else{
    $hasil= $angka1 - $angka2;
}

echo ("hasil dari ". $angka1 . $operator . $angka2 . " = ". $hasil)
?>