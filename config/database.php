<?php
// config/database.php

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'db_whatsapp_api';

$db = new mysqli($host, $user, $pass, $dbname);

if ($db->connect_error) {
    die(json_encode([
        'status' => false,
        'message' => 'Koneksi database gagal: ' . $db->connect_error
    ]));
}