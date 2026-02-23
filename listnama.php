<?php 
//var_dump() digunakan untuk menampilkan datany bukn menngkp dt
var_dump($_GET["username"]);
var_dump($_GET["password"]);
echo "<br>";
//  Method get nya dignti post jika mau menggunakn post
$user = htmlspecialchars($_GET["username"]);
$user = htmlspecialchars($_GET["password"]);
echo" Selamat datang " . $user. "<br>";
echo" password kamu adalah " . $user. "<br>";
?>