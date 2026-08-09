<?php
$host = 'mysql';
$db   = 'clinic_db';
$user = 'clinic';
$pass = 'clinicpass';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
