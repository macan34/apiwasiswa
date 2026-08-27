<?php
// api/history.php
header('Content-Type: application/json');

require_once '../config/database.php';

// Ambil data log WhatsApp diurutkan dari yang terbaru
$query = "SELECT id, no_tujuan, pesan, status, created_at FROM log_whatsapp ORDER BY id DESC";
$result = $db->query($query);

$logs = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $logs[] = $row;
    }
}

echo json_encode([
    'status' => true,
    'data' => $logs
]);