<?php
error_reporting(0);
ini_set('display_errors', 0);
session_start();

header('Content-Type: application/json; charset=utf-8');
if (ob_get_length()) ob_clean();

require_once '../config/database.php';
require_once '../functions/fonnte.php';

$method = $_SERVER['REQUEST_METHOD'];

// Fungsi Helper: Format Nomor HP ke '62xxx' untuk API Fonnte
function formatPhoneNumber($number) {
    $number = preg_replace('/[^0-9]/', '', $number);
    if (substr($number, 0, 1) === '0') {
        return '62' . substr($number, 1);
    }
    return $number;
}

// Fungsi Helper: Kirim WA sekaligus Catat Log ke Database
function sendAndLogWA($db, $no_hp, $pesanWA) {
    $formattedNo = formatPhoneNumber($no_hp);
    $waResult = kirimWhatsApp($formattedNo, $pesanWA);

    $isWaSent = isset($waResult['status']) && ($waResult['status'] === true || $waResult['status'] === 'true');
    $statusLog = $isWaSent ? 'success' : 'failed';
    $rawResponse = is_array($waResult['response'] ?? null) 
        ? json_encode($waResult['response']) 
        : ($waResult['response'] ?? json_encode($waResult));

    $stmtLog = $db->prepare("INSERT INTO log_whatsapp (no_tujuan, pesan, status, response_api) VALUES (?, ?, ?, ?)");
    $stmtLog->bind_param("ssss", $formattedNo, $pesanWA, $statusLog, $rawResponse);
    $stmtLog->execute();

    return $isWaSent;
}

try {
    // --- 1. PROSES REGISTRASI (USER BARU) ---
    if ($method === 'POST' && ($_POST['action'] ?? '') === 'register') {
        $nama     = trim($_POST['nama'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $no_hp    = trim($_POST['no_hp'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($nama) || empty($email) || empty($no_hp) || empty($password)) {
            echo json_encode(['status' => false, 'message' => 'Semua kolom wajib diisi!']);
            exit;
        }

        // Cek Duplikasi Email
        $stmtCheck = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmtCheck->bind_param("s", $email);
        $stmtCheck->execute();
        if ($stmtCheck->get_result()->num_rows > 0) {
            echo json_encode(['status' => false, 'message' => 'Email sudah terdaftar!']);
            exit;
        }

        $hashedPass = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (nama, email, no_hp, password, role) VALUES (?, ?, ?, ?, 'user')");
        $stmt->bind_param("ssss", $nama, $email, $no_hp, $hashedPass);

        if ($stmt->execute()) {
            // Notifikasi WA Registrasi
            $pesanWA = "Selamat {$nama}! 🎉\nRegistrasi akun Anda berhasil.\n\nDetail Akun:\nEmail: {$email}\nNo HP: {$no_hp}\n\nSilakan login ke sistem.";
            sendAndLogWA($db, $no_hp, $pesanWA);

            echo json_encode(['status' => true, 'message' => 'Registrasi berhasil! Silakan login.']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal mendaftar ke sistem.']);
        }
        exit;
    }

    // --- 2. PROSES LOGIN ---
    if ($method === 'POST' && ($_POST['action'] ?? '') === 'login') {
        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($email) || empty($password)) {
            echo json_encode(['status' => false, 'message' => 'Email dan password wajib diisi!']);
            exit;
        }

        $stmt = $db->prepare("SELECT id, nama, email, no_hp, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            $_SESSION['user'] = $user;

            // Notifikasi WA Login
            $waktuLogin = date('Y-m-d H:i:s');
            $pesanWA = "Halo {$user['nama']} 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada {$waktuLogin} WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.";
            sendAndLogWA($db, $user['no_hp'], $pesanWA);

            echo json_encode([
                'status' => true,
                'message' => 'Login berhasil!',
                'data' => $user
            ]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Email atau password salah!']);
        }
        exit;
    }

    // --- 3. AMBIL DATA SESSION / PROFIL USER ---
    if ($method === 'GET' && ($_GET['action'] ?? '') === 'session') {
        if (isset($_SESSION['user'])) {
            $stmt = $db->prepare("SELECT id, nama, email, no_hp, role FROM users WHERE id = ?");
            $stmt->bind_param("i", $_SESSION['user']['id']);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();

            echo json_encode(['status' => true, 'data' => $user]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Belum login']);
        }
        exit;
    }

    // --- 4. LOGOUT ---
    if ($method === 'POST' && ($_POST['action'] ?? '') === 'logout') {
        session_destroy();
        echo json_encode(['status' => true, 'message' => 'Berhasil logout']);
        exit;
    }

    // --- 5. UPDATE PROFIL USER ---
    if ($method === 'POST' && ($_POST['action'] ?? '') === 'update_profile') {
        if (!isset($_SESSION['user'])) {
            echo json_encode(['status' => false, 'message' => 'Sesi habis, silakan login kembali']);
            exit;
        }

        $id       = $_SESSION['user']['id'];
        $nama     = trim($_POST['nama'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $no_hp    = trim($_POST['no_hp'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($nama) || empty($email) || empty($no_hp)) {
            echo json_encode(['status' => false, 'message' => 'Nama, Email, dan No HP tidak boleh kosong']);
            exit;
        }

        if (!empty($password)) {
            $hashedPass = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE users SET nama = ?, email = ?, no_hp = ?, password = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $nama, $email, $no_hp, $hashedPass, $id);
        } else {
            $stmt = $db->prepare("UPDATE users SET nama = ?, email = ?, no_hp = ? WHERE id = ?");
            $stmt->bind_param("sssi", $nama, $email, $no_hp, $id);
        }

        if ($stmt->execute()) {
            $_SESSION['user']['nama'] = $nama;
            $_SESSION['user']['email'] = $email;
            $_SESSION['user']['no_hp'] = $no_hp;

            // Notifikasi WA Update Profil
            $pesanWA = "Halo {$nama} 👋\n\nProfil akun Anda telah berhasil diperbarui.\n\nDetail Terkini:\nNama: {$nama}\nEmail: {$email}\nNo HP: {$no_hp}";
            sendAndLogWA($db, $no_hp, $pesanWA);

            echo json_encode(['status' => true, 'message' => 'Profil berhasil diperbarui dan notifikasi WA terkirim!']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal memperbarui profil']);
        }
        exit;
    }

    // --- 6. DELETE PROFIL / AKUN MANDIRI ---
    if ($method === 'POST' && ($_POST['action'] ?? '') === 'delete_profile') {
        if (!isset($_SESSION['user'])) {
            echo json_encode(['status' => false, 'message' => 'Sesi habis']);
            exit;
        }

        $id    = $_SESSION['user']['id'];
        $nama  = $_SESSION['user']['nama'];
        $no_hp = $_SESSION['user']['no_hp'];

        $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            // Notifikasi WA Delete Akun
            $pesanWA = "Halo {$nama},\n\nAkun Anda telah berhasil dihapus dari sistem kami. Terima kasih telah menggunakan layanan kami.";
            sendAndLogWA($db, $no_hp, $pesanWA);

            session_destroy();
            echo json_encode(['status' => true, 'message' => 'Akun Anda berhasil dihapus']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal menghapus akun']);
        }
        exit;
    }

} catch (Throwable $e) {
    echo json_encode(['status' => false, 'message' => 'Error: ' . $e->getMessage()]);
}