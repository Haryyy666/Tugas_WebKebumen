<?php
$hostname = "localhost";
$username = "root";
$password = "";
$database = "kebumen";

$koneksi = mysqli_connect($hostname, $username, $password, $database);

if(!$koneksi){
    die("koneksi gagal: " . mysqli_connect_error());
}

define("BASE URL", "https//localhost/kebumen/");
?>