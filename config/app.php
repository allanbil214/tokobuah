<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'tokobuahsegar';

$koneksi = mysqli_connect($host, $user, $pass, $db, 3307);

if (!$koneksi) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}

define('BASE_URL', 'http://localhost/tokobuahsegar/');
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'admin123');
