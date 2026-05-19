<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pencarian_buku";

$conn = mysqli_connect($host,$user,$pass,$db);

if(!$conn){
    die("Koneksi database gagal");
}

?>