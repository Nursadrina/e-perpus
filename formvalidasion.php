<?php
// Inisialisasi variabel error
$namaError = $emailError = $passError = "";

// Inisialisasi variabel input
$nama = $email = $password = "";

// Jalankan validasi saat form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validasi Nama
    if (empty($_POST["nama"])) {
        $namaError = "Nama tidak boleh kosong";
    } else {
        $nama = htmlspecialchars(trim($_POST["nama"]));
        if (!preg_match("/^[a-zA-Z-' ]*$/", $nama)) {
            $namaError = "Nama hanya boleh berisi huruf dan spasi";
        }
    }

    // Validasi Email
    if (empty($_POST["email"])) {
        $emailError = "Email tidak boleh kosong";
    } else {
        $email = htmlspecialchars(trim($_POST["email"]));
        // Cek format email valid
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailError = "Format email tidak valid (contoh: nama@gmail.com)";
        }
    }

    // Validasi Password
    if (empty($_POST["password"])) {
        $passError = "Password tidak boleh kosong";
    } else {
        $password = $_POST["password"];
        $errors = [];

        if (strlen($password) < 8) {
            $errors[] = "Minimal 8 karakter";
        }
        if (!preg_match("/[A-Z]/", $password)) {
            $errors[] = "Harus mengandung huruf besar (A–Z)";
        }
        if (!preg_match("/[a-z]/", $password)) {
            $errors[] = "Harus mengandung huruf kecil (a–z)";
        }
        if (!preg_match("/[0-9]/", $password)) {
            $errors[] = "Harus mengandung angka (0–9)";
        }
        if (!preg_match("/[@#$%!]/", $password)) {
            $errors[] = "Harus mengandung simbol khusus (@, #, $, %, !)";
        }

        // Jika ada error, tampilkan
        if (!empty($errors)) {
            $passError = "Password tidak valid:<br>" . implode("<br>", $errors);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Registrasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f3;
            padding: 30px;
        }
        form {
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 350px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }
        .error {
            color: red;
            font-size: 14px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .success {
            text-align: center;
            color: green;
        }
    </style>
</head>
<body>

<h2>Form Registrasi</h2>

<form action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
    <label for="nama">Nama:</label>
    <input type="text" name="nama" id="nama" value="<?= $nama; ?>">
    <div class="error"><?= $namaError; ?></div>

    <label for="email">Email:</label>
    <input type="text" name="email" id="email" value="<?= $email; ?>">
    <div class="error"><?= $emailError; ?></div>

    <label for="password">Password:</label>
    <input type="password" name="password" id="password">
    <div class="error"><?= $passError; ?></div>

    <br>
    <input type="submit" value="Daftar">
</form>

<?php
// Jika semua validasi lolos, tampilkan hasil
if ($_SERVER["REQUEST_METHOD"] == "POST" && !$namaError && !$emailError && !$passError) {
    echo "<p class='success'>Registrasi Berhasil!</p>";
    echo "<p><strong>Nama:</strong> $nama</p>";
    echo "<p><strong>Email:</strong> $email</p>";
}
?>

</body>
</html>