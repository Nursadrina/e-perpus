<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <!--  Method get nya dignti post jika mau menggunakn post -->
    <h1>Login User</h1>
    <form action="listnama.php" method="GET">
       <label for="user">Username</label>
       <input type="text" name="username" id="user">
       <br><br>
       <label for="pass">Password</label>
       <input type="password" name="password" id="pas">
       <br><br>
       <input type="submit" value="login">
    </form>
</body>
</html> 

<!-- <?php 
//var_dump() digunakan untuk menampilkan datany bukn menngkp dt
var_dump($_GET["username"]);
var_dump($_GET["password"]);
echo "<br>";
//  Method get nya dignti post jika mau menggunakn post
$user = $_GET["username"];
$user = $_GET["password"];
echo" Selamat datang " . $user. "<br>";
echo" password kamu adalah " . $user. "<br>";
?> -->

