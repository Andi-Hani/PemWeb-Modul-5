<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Tamu Digital STITEK Bontang</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f2f2f2;
        }

        .container{
            width:600px;
            margin:30px auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

        h1{
            text-align:center;
            color:#0066cc;
        }

        label{
            font-weight:bold;
        }

        input[type=text],
        input[type=email],
        textarea{
            width:100%;
            padding:10px;
            margin-top:5px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:5px;
            box-sizing:border-box;
        }

        textarea{
            height:120px;
        }

        input[type=submit]{
            background:#0066cc;
            color:white;
            padding:10px 20px;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }

        input[type=submit]:hover{
            background:#004999;
        }

        .error{
            background:#ffdddd;
            color:red;
            padding:10px;
            border-radius:5px;
            margin-top:20px;
        }

        .hasil{
            background:#ddffdd;
            padding:15px;
            margin-top:20px;
            border-radius:5px;
        }
    </style>

</head>
<body>

<div class="container">

<h1>Buku Tamu Digital STITEK Bontang</h1>

<form method="post" action="">

<label>Nama Lengkap</label>
<input type="text" name="nama">

<label>Alamat Email</label>
<input type="email" name="email">

<label>Pesan / Komentar</label>
<textarea name="pesan"></textarea>

<input type="submit" value="Kirim Pesan">

</form>

<?php

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nama=htmlspecialchars(trim($_POST['nama']));
    $email=htmlspecialchars(trim($_POST['email']));
    $pesan=htmlspecialchars(trim($_POST['pesan']));

    if(empty($nama) || empty($email) || empty($pesan)){

        echo "<div class='error'>";
        echo "<b>Semua kolom harus diisi!</b>";
        echo "</div>";

    }else{

        echo "<div class='hasil'>";

        echo "<h3>Pesan berhasil dikirim.</h3>";

        echo "<p><b>Nama Lengkap :</b> $nama</p>";

        echo "<p><b>Alamat Email :</b> $email</p>";

        echo "<p><b>Pesan / Komentar :</b><br>$pesan</p>";

        echo "</div>";

    }

}

?>

</div>

</body>
</html>