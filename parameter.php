<?php 
// function kenalan($nama, $salam="Assalamualaikum"){
//     echo $salam ;
//     echo " Salam kenal, saya $nama ";
//     echo " semoga harimu menyenangkan ";
// }

// kenalan("Andi", );
//  yang slh  
// function ceklogin($username="admin", $password="123456") {
//    echo "masukan username : . <br>";
//     echo "masukan pasword : . <br>";
//     return $username ="admin";
//     return $password = "123456";
// }
// ceklogin("admin");
// function tampilkanPesan($hasil){
//   $hasil = "true";
//   return $hasil;
// }
// $hsil="true";
// if ($hsil){
//     echo "Login berhasil. Selamat datang!";
// }else{
//     echo "Login gagal. Username atau password salah.";
// }
//  yng benar
function cekLogin($username, $password) {
    $data_username = "admin";
    $data_password = "123456";

    if ($username === $data_username && $password === $data_password) {
        return true;
    } else {
        return false;
    }
}
function tampilkanPesan($hasil) {
    if ($hasil === true) {
        echo "Login berhasil. Selamat datang!";
    } else {
        echo "Login gagal. Username atau password salah.";
    }
}
tampilkanPesan(false)
?>