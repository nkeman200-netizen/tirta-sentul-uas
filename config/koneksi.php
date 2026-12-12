<?php

date_default_timezone_set('Asia/Jakarta');
$host="localhost";
$username="root";
$pass="";
$db="db_tirta_sentul";

$conn=mysqli_connect($host,$username,$pass,$db);

if(!$conn){
    die("Koneksi mysql gagal ". mysqli_connect_error());
}

mysqli_set_charset($conn,"utf8mb4");