<?php 
$namaEror = $emailEror = $passEror = "";
$nama = $email = $pass = "" ;
if($_SERVER['REQUEST_METHOD'] == "POST") {
    if(empty($_POST["nama"])) {
        $namaEror="ERROR: Nama tidak bokeh kosong";
    }else{
        $nama = htmlspecialchars(stripslashes(trim($_POST["nama"])));
        if(!preg_match("/^['a-zA-z-']*$/",$nama)){
            $namaEror="ERROR:  hanya boleh huruf dan spasi";
        }
    }

    if(empty($_POST["email"])){
        $emailEror="ERROR: Email tidak bokeh kosong";
    }else{
        $email = htmlspecialchars(stripslashes(trim($_POST["email"])));
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
             $emailError = "Format email tidak valid ";
        }
    }

      if (empty($_POST["pass"])) {
        $passEror = "Password tidak boleh kosong";
    }else{
        if(!preg_match("/[A-Z]/", $pass)){
            $passEror= "Harus ada yang menggunakan huruf kapital";
        }
        if(!preg_match("/[a-z]/" , $pass)){
            $passEror="Harus ada yang menggunakan huruf kecil";
        }
        if(!preg_match("/[0-9]/", $pass)){
            $passEror= "Harus mengandung angka";
        }
        if(!preg_match("/[@#$%!]/" , $pass)){
            $passEror = "Harus mengandung simbol khusus (@, #, $, %, !)";
        }
        if (strlen($password) < 8) {
            $errors[] = "Minimal 8 karakter";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Validation</title>
</head>
<body>
    <form action="<?=htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
        <label for="nama"></label>
    </form>
</body>
</html>