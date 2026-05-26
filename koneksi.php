<?php
$conn = new mysqli ("localhost","root","","db_registrasi_sistem");
if($conn->connect_error){
    die("koneksi berhsil" . $conn->connect_error);
}
?>