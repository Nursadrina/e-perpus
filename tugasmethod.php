<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Kalkulator Sederhana</h1>
    <br>
    <form action="kalkulator.php" method="POST">
        <label for="angka1">Masukan Angka Pertama</label>
        <input type="number" name="Angka1" id="Angka1">
        <br><br><br>
        <label for="angka2">Masukan Angka Kedua</label>
        <input type="number" name="Angka2" id="Angka2">
        <br><br><br>
        <label for="operator">Operator :</label>
        <select name="operator" id="operator">
             <option value="+">+</option>
             <option value="-">-</option>
        </select>
        <br><br><br>
        <input type="submit" value="hasil">
    </form>
</body>
</html>