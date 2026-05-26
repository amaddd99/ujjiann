<?php
include 'koneksi.php';

if(isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "INSERT INTO tb_users (nama,email,password) VALUES('$nama','$email','$password')";
    $hasil = mysqli_query($conn, $query);

    if($hasil) {
        echo "daftar berhasil";
    }else{
        echo "gagal daftar" . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>daftar</h2>
    <form action="" method="POST">
        <input type="text" name="nama" placeholder="nama" required>
        <input type="email" name="email" placeholder="email" required>
        <input type="password" name="password" placeholder="password" required>
        <button type="submit" name="submit">sini</button>
    </form>
</body>
</html>