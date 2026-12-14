<?php
// Matikan tampilan error HTML langsung agar tidak merusak parsing JSON di JS
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');

// Bersihkan output buffer jika ada spasi/teks yang terlanjur keluar
if (ob_get_length()) ob_clean();

try {
    require_once '../config/database.php';
    require_once '../functions/fonnte.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['status' => false, 'message' => 'Method not allowed']);
        exit;
    }

    $nama     = trim($_POST['nama'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $no_hp    = trim($_POST['no_hp'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($nama) || empty($email) || empty($no_hp) || empty($password)) {
        echo json_encode(['status' => false, 'message' => 'Semua field wajib diisi!']);
        exit;
    }

    // Cek Duplikasi Email
    $stmtEmail = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmtEmail->bind_param("s", $email);
    $stmtEmail->execute();
    if ($stmtEmail->get_result()->num_rows > 0) {
        echo json_encode(['status' => false, 'message' => 'Email sudah terdaftar!']);
        exit;
    }

    // Cek Duplikasi Nomor HP
    $stmtHP = $db->prepare("SELECT id FROM users WHERE no_hp = ?");
    $stmtHP->bind_param("s", $no_hp);
    $stmtHP->execute();
    if ($stmtHP->get_result()->num_rows > 0) {
        echo json_encode(['status' => false, 'message' => 'Nomor WhatsApp sudah terdaftar!']);
        exit;
    }

    // Simpan Ke Database Users
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $stmtInsert = $db->prepare("INSERT INTO users (nama, email, no_hp, password) VALUES (?, ?, ?, ?)");
    $stmtInsert->bind_param("ssss", $nama, $email, $no_hp, $hashed_password);

    if ($stmtInsert->execute()) {
        // Buat Pesan WhatsApp
        $pesanWA = "Halo {$nama} 👋\n\nRegistrasi akun Anda telah berhasil.\n\nEmail:\n{$email}\n\nNomor WhatsApp:\n{$no_hp}\n\nTerima kasih telah melakukan registrasi.";

        // Kirim Ke API Fonnte
        $waResult = kirimWhatsApp($no_hp, $pesanWA);

        // Pengecekan fleksibel untuk status pengiriman WA
        $isWaSent = isset($waResult['status']) && ($waResult['status'] === true || $waResult['status'] === 'true');
        $statusLog = $isWaSent ? 'success' : 'failed';
        
        // Format respon API Fonnte ke string untuk disimpan di log
        $rawResponse = is_array($waResult['response'] ?? null) 
            ? json_encode($waResult['response']) 
            : ($waResult['response'] ?? json_encode($waResult));

        // Simpan Ke Tabel log_whatsapp (PENTING untuk fitur Histori WA)
        $stmtLog = $db->prepare("INSERT INTO log_whatsapp (no_tujuan, pesan, status, response_api) VALUES (?, ?, ?, ?)");
        $stmtLog->bind_param("ssss", $no_hp, $pesanWA, $statusLog, $rawResponse);
        $stmtLog->execute();

        // Output JSON sukses
        echo json_encode([
            'status'   => true,
            'message'  => 'Registrasi berhasil!',
            'wa_sent'  => $isWaSent
        ]);
    } else {
        echo json_encode(['status' => false, 'message' => 'Gagal menyimpan data ke database.']);
    }

} catch (Throwable $e) {
    echo json_encode([
        'status'  => false,
        'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
    ]);
}