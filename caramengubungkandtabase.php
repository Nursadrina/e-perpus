<?php 
$servername = "localhost";
$username= "root";
$password= "";
$database = "wiwin";

$conn = mysqli_connect($servername, $username ,$password ,$database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . mysqli_connect_error());
} else {
        echo "Koneksi berhasil!";
}


?>