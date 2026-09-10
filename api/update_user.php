<?php
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
if (ob_get_length()) ob_clean();

try {
    require_once '../config/database.php';
    require_once '../functions/fonnte.php';

    $id    = $_POST['id'] ?? '';
    $nama  = trim($_POST['nama'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');

    if (empty($id) || empty($nama) || empty($no_hp)) {
        echo json_encode(['status' => false, 'message' => 'Data tidak lengkap']);
        exit;
    }

    // Update data di database
    $stmt = $db->prepare("UPDATE users SET nama = ?, no_hp = ? WHERE id = ?");
    $stmt->bind_param("ssi", $nama, $no_hp, $id);

    if ($stmt->execute()) {
        // Kirim Pesan WA Notifikasi Update
        $pesanWA = "Halo {$nama},\n\nInformasi profil akun Anda berhasil diperbarui di sistem kami.";
        $waResult = kirimWhatsApp($no_hp, $pesanWA);

        // Catat ke log_whatsapp
        $isWaSent = isset($waResult['status']) && ($waResult['status'] === true || $waResult['status'] === 'true');
        $statusLog = $isWaSent ? 'success' : 'failed';
        $rawResponse = is_array($waResult['response'] ?? null) ? json_encode($waResult['response']) : ($waResult['response'] ?? json_encode($waResult));

        $stmtLog = $db->prepare("INSERT INTO log_whatsapp (no_tujuan, pesan, status, response_api) VALUES (?, ?, ?, ?)");
        $stmtLog->bind_param("ssss", $no_hp, $pesanWA, $statusLog, $rawResponse);
        $stmtLog->execute();

        echo json_encode(['status' => true, 'message' => 'Data berhasil diubah dan notifikasi WA dikirim.']);
    } else {
        echo json_encode(['status' => false, 'message' => 'Gagal memperbarui data.']);
    }

} catch (Exception $e) {
    echo json_encode(['status' => false, 'message' => 'Error: ' . $e->getMessage()]);
}