<!DOCTYPE html>
<html>
<head>
    <title>Latihan Tipe Data PHP</title>
</head>
<body>

<h1>Latihan Tipe Data PHP</h1>

<?php
// Variabel String
$nama = "Andi Hani";

// Variabel Integer
$umur = 21;

// Variabel Float
$tinggi = 150.5;

// Variabel Boolean
$mahasiswa = true;

// Menampilkan tipe data dan nilainya
echo "<h3>Hasil var_dump()</h3>";

echo "Variabel Nama:<br>";
var_dump($nama);

echo "<br><br>Variabel Umur:<br>";
var_dump($umur);

echo "<br><br>Variabel Tinggi:<br>";
var_dump($tinggi);

echo "<br><br>Variabel Mahasiswa:<br>";
var_dump($mahasiswa);
?>

</body>
</html>