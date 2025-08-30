<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'portfolio';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // better errors

$conn = new mysqli($host, $user, $pass, $dbname);
$conn->set_charset('utf8mb4');

