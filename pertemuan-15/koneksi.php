<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pwd_2611500064"; // sesuaikan dengan nama database kamu di phpMyAdmin

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi basis data gagal: " . mysqli_connect_error());
}