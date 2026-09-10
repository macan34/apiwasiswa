<?php
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
if (ob_get_length()) ob_clean();

try {
    require_once '../config/database.php';
    require_once '../functions/fonnte.php'; // Sertakan fungsi WA

    $id = $_POST['id'] ?? '';

    if (empty($id)) {
        echo json_encode(['status' => false, 'message' => 'ID User tidak ditemukan']);
        exit;
    }

    // 1. Ambil data user sebelum dihapus untuk mendapatkan nomor WA & Nama
    $stmtGet = $db->prepare("SELECT nama, no_hp FROM users WHERE id = ?");
    $stmtGet->bind_param("i", $id);
    $stmtGet->execute();
    $userData = $stmtGet->get_result()->fetch_assoc();

    if (!$userData) {
        echo json_encode(['status' => false, 'message' => 'Data pengguna tidak ditemukan']);
        exit;
    }

    // 2. Hapus data user dari database
    $stmtDelete = $db->prepare("DELETE FROM users WHERE id = ?");
    $stmtDelete->bind_param("i", $id);

    if ($stmtDelete->execute()) {
        // 3. Kirim Pesan WA Pemberitahuan Hapus Akun
        $pesanWA = "Halo {$userData['nama']},\n\nAkun Anda telah dihapus dari sistem kami. Jika ini bukan Anda, silakan hubungi admin.";
        $waResult = kirimWhatsApp($userData['no_hp'], $pesanWA);

        // 4. Catat ke log_whatsapp
        $isWaSent = isset($waResult['status']) && ($waResult['status'] === true || $waResult['status'] === 'true');
        $statusLog = $isWaSent ? 'success' : 'failed';
        $rawResponse = is_array($waResult['response'] ?? null) ? json_encode($waResult['response']) : ($waResult['response'] ?? json_encode($waResult));

        $stmtLog = $db->prepare("INSERT INTO log_whatsapp (no_tujuan, pesan, status, response_api) VALUES (?, ?, ?, ?)");
        $stmtLog->bind_param("ssss", $userData['no_hp'], $pesanWA, $statusLog, $rawResponse);
        $stmtLog->execute();

        echo json_encode(['status' => true, 'message' => 'User berhasil dihapus dan notifikasi WA dikirim.']);
    } else {
        echo json_encode(['status' => false, 'message' => 'Gagal menghapus data.']);
    }

} catch (Exception $e) {
    echo json_encode(['status' => false, 'message' => 'Error: ' . $e->getMessage()]);
}