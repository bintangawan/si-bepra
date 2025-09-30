<?php
// koneksi sesuai DB: sibepra_db
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'sibepra_db';

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset('utf8mb4');
