<?php
// api/users.php
error_reporting(0);
ini_set('display_errors', 0);
session_start();

header('Content-Type: application/json; charset=utf-8');
if (ob_get_length())
    ob_clean();

require_once '../config/database.php';
require_once '../functions/fonnte.php';

// Helper: Format Nomor WhatsApp ke format '62xxx'
function formatPhoneNumber($number)
{
    $number = preg_replace('/[^0-9]/', '', $number);
    if (substr($number, 0, 1) === '0') {
        return '62' . substr($number, 1);
    }
    return $number;
}

// Helper: Kirim Notifikasi WA & Catat ke log_whatsapp
function sendAndLogWA($db, $no_hp, $pesanWA)
{
    $formattedNo = formatPhoneNumber($no_hp);
    $waResult = kirimWhatsApp($formattedNo, $pesanWA);

    $isWaSent = isset($waResult['status']) && ($waResult['status'] === true || $waResult['status'] === 'true');
    $statusLog = $isWaSent ? 'success' : 'failed';
    $rawResponse = is_array($waResult['response'] ?? null)
        ? json_encode($waResult['response'])
        : ($waResult['response'] ?? json_encode($waResult));

    $stmtLog = $db->prepare("INSERT INTO log_whatsapp (no_tujuan, pesan, status, response_api) VALUES (?, ?, ?, ?)");
    if ($stmtLog) {
        $stmtLog->bind_param("ssss", $formattedNo, $pesanWA, $statusLog, $rawResponse);
        $stmtLog->execute();
    }

    return [
        'sent' => $isWaSent,
        'response' => $waResult
    ];
}

$action = $_REQUEST['action'] ?? '';

try {
    // --- 1. AMBIL STATISTIK DASHBOARD ADMIN ---
    if ($action === 'get_stats') {
        // Hitung total pengguna
        $resUsers = $db->query("SELECT 
            COUNT(*) as total_users,
            SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as total_admin,
            SUM(CASE WHEN role = 'user' THEN 1 ELSE 0 END) as total_regular_user
            FROM users");
        $statsUsers = $resUsers ? $resUsers->fetch_assoc() : ['total_users' => 0, 'total_admin' => 0, 'total_regular_user' => 0];

        // Hitung total WA
        $resWA = $db->query("SELECT 
            COUNT(*) as total_wa,
            SUM(CASE WHEN status = 'success' THEN 1 ELSE 0 END) as total_success,
            SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as total_failed
            FROM log_whatsapp");
        $statsWA = $resWA ? $resWA->fetch_assoc() : ['total_wa' => 0, 'total_success' => 0, 'total_failed' => 0];

        // 5 User terbaru
        $recentUsers = [];
        $resRecentU = $db->query("SELECT id, nama, email, no_hp, role, created_at FROM users ORDER BY id DESC LIMIT 5");
        if ($resRecentU) {
            while ($row = $resRecentU->fetch_assoc()) {
                $recentUsers[] = $row;
            }
        }

        // 5 Log WA terbaru
        $recentLogs = [];
        $resRecentL = $db->query("SELECT id, no_tujuan, pesan, status, created_at FROM log_whatsapp ORDER BY id DESC LIMIT 5");
        if ($resRecentL) {
            while ($row = $resRecentL->fetch_assoc()) {
                $recentLogs[] = $row;
            }
        }

        echo json_encode([
            'status' => true,
            'data' => [
                'total_users' => (int) ($statsUsers['total_users'] ?? 0),
                'total_admin' => (int) ($statsUsers['total_admin'] ?? 0),
                'total_regular_user' => (int) ($statsUsers['total_regular_user'] ?? 0),
                'total_wa' => (int) ($statsWA['total_wa'] ?? 0),
                'total_wa_success' => (int) ($statsWA['total_success'] ?? 0),
                'total_wa_failed' => (int) ($statsWA['total_failed'] ?? 0),
                'recent_users' => $recentUsers,
                'recent_logs' => $recentLogs
            ]
        ]);
        exit;
    }

    // --- 2. AMBIL SEMUA DATA USER (DENGAN PENCARIAN & FILTER ROLE) ---
    if ($action === 'get_users' || $action === '' || $action === 'get_all') {
        $search = trim($_GET['search'] ?? '');
        $role = trim($_GET['role'] ?? '');

        $sql = "SELECT id, nama, email, no_hp, role, created_at FROM users WHERE 1=1";
        $params = [];
        $types = "";

        if (!empty($role) && in_array($role, ['admin', 'user'])) {
            $sql .= " AND role = ?";
            $params[] = $role;
            $types .= "s";
        }

        if (!empty($search)) {
            $sql .= " AND (nama LIKE ? OR email LIKE ? OR no_hp LIKE ?)";
            $searchParam = "%" . $search . "%";
            $params[] = $searchParam;
            $params[] = $searchParam;
            $params[] = $searchParam;
            $types .= "sss";
        }

        $sql .= " ORDER BY id DESC";

        $stmt = $db->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        $users = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
        }

        echo json_encode(['status' => true, 'data' => $users]);
        exit;
    }

    // --- 3. AMBIL DATA USER BY ID ---
    if ($action === 'get_profile' || $action === 'get_user') {
        $id = (int) ($_GET['id'] ?? 0);
        $stmt = $db->prepare("SELECT id, nama, email, no_hp, role, created_at FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if ($result) {
            echo json_encode(['status' => true, 'data' => $result]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Pengguna tidak ditemukan.']);
        }
        exit;
    }

    // --- 4. TAMBAH PENGGUNA BARU (OLEH ADMIN) ---
    if ($action === 'create_user') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['status' => false, 'message' => 'Method tidak diizinkan']);
            exit;
        }

        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $no_hp = trim($_POST['no_hp'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $role = trim($_POST['role'] ?? 'user');
        $send_wa = isset($_POST['send_wa']) ? ($_POST['send_wa'] === '1' || $_POST['send_wa'] === 'true') : true;

        if (empty($nama) || empty($email) || empty($no_hp) || empty($password)) {
            echo json_encode(['status' => false, 'message' => 'Semua kolom wajib diisi!']);
            exit;
        }

        if (!in_array($role, ['admin', 'user'])) {
            $role = 'user';
        }

        // Cek duplikasi email
        $stmtCheckEmail = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmtCheckEmail->bind_param("s", $email);
        $stmtCheckEmail->execute();
        if ($stmtCheckEmail->get_result()->num_rows > 0) {
            echo json_encode(['status' => false, 'message' => 'Email sudah terdaftar']);
            exit;
        }

        // Cek duplikasi nomor HP
        $stmtCheckHP = $db->prepare("SELECT id FROM users WHERE no_hp = ?");
        $stmtCheckHP->bind_param("s", $no_hp);
        $stmtCheckHP->execute();
        if ($stmtCheckHP->get_result()->num_rows > 0) {
            echo json_encode(['status' => false, 'message' => 'Nomor WhatsApp sudah terdaftar']);
            exit;
        }

        $hashedPass = password_hash($password, PASSWORD_DEFAULT);
        $stmtInsert = $db->prepare("INSERT INTO users (nama, email, no_hp, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmtInsert->bind_param("sssss", $nama, $email, $no_hp, $hashedPass, $role);

        if ($stmtInsert->execute()) {
            $newId = $stmtInsert->insert_id;
            $waSentStatus = false;

            if ($send_wa) {
                $pesanWA = "Halo {$nama}! 🎉\n\nAkun Anda telah berhasil dibuat oleh Administrator.\n\nDetail Akun:\n- Email: {$email}\n- Role: " . strtoupper($role) . "\n- Password: {$password}\n\nSilakan segera login dan perbarui kata sandi Anda demi keamanan.";
                $waResult = sendAndLogWA($db, $no_hp, $pesanWA);
                $waSentStatus = $waResult['sent'];
            }

            echo json_encode([
                'status' => true,
                'message' => 'Pengguna berhasil ditambahkan' . ($send_wa ? ($waSentStatus ? ' & WA berhasil dikirim!' : ' (namun pengiriman WA gagal)') : ''),
                'id' => $newId
            ]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal menambahkan pengguna: ' . $db->error]);
        }
        exit;
    }

    // --- 5. UPDATE PENGGUNA (OLEH ADMIN ATAU USER) ---
    if ($action === 'update_profile' || $action === 'update_user') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['status' => false, 'message' => 'Method tidak diizinkan']);
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $no_hp = trim($_POST['no_hp'] ?? '');
        $role = trim($_POST['role'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $send_wa = isset($_POST['send_wa']) ? ($_POST['send_wa'] === '1' || $_POST['send_wa'] === 'true') : true;

        if (empty($id) || empty($nama) || empty($email) || empty($no_hp)) {
            echo json_encode(['status' => false, 'message' => 'Nama, email, dan no HP tidak boleh kosong!']);
            exit;
        }

        // Cek duplikasi email ke user lain
        $stmtCheck = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmtCheck->bind_param("si", $email, $id);
        $stmtCheck->execute();
        if ($stmtCheck->get_result()->num_rows > 0) {
            echo json_encode(['status' => false, 'message' => 'Email sudah digunakan oleh pengguna lain!']);
            exit;
        }

        // Ambil data user lama
        $stmtOld = $db->prepare("SELECT nama, email, no_hp, role FROM users WHERE id = ?");
        $stmtOld->bind_param("i", $id);
        $stmtOld->execute();
        $oldUser = $stmtOld->get_result()->fetch_assoc();

        if (!$oldUser) {
            echo json_encode(['status' => false, 'message' => 'Pengguna tidak ditemukan!']);
            exit;
        }

        // Tentukan apakah role diubah
        $finalRole = in_array($role, ['admin', 'user']) ? $role : $oldUser['role'];

        if (!empty($password)) {
            $hashedPass = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE users SET nama = ?, email = ?, no_hp = ?, role = ?, password = ? WHERE id = ?");
            $stmt->bind_param("sssssi", $nama, $email, $no_hp, $finalRole, $hashedPass, $id);
        } else {
            $stmt = $db->prepare("UPDATE users SET nama = ?, email = ?, no_hp = ?, role = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $nama, $email, $no_hp, $finalRole, $id);
        }

        if ($stmt->execute()) {
            // Update session jika yang diedit adalah akun sendiri
            if (isset($_SESSION['user']) && $_SESSION['user']['id'] == $id) {
                $_SESSION['user']['nama'] = $nama;
                $_SESSION['user']['email'] = $email;
                $_SESSION['user']['no_hp'] = $no_hp;
                $_SESSION['user']['role'] = $finalRole;
            }

            // Kirim notifikasi WA
            $waSentStatus = false;
            if ($send_wa) {
                $pesanWA = "Halo *{$nama}* 👋\n\nInformasi akun Anda di sistem kami telah diperbarui.\n\nDetail Terkini:\n- Nama: {$nama}\n- Email: {$email}\n- No HP: {$no_hp}\n- Role: " . strtoupper($finalRole) . "\n\nJika ini bukan aktivitas yang Anda ketahui, segera hubungi admin.";
                $waResult = sendAndLogWA($db, $no_hp, $pesanWA);
                $waSentStatus = $waResult['sent'];
            }

            echo json_encode([
                'status' => true,
                'message' => 'Data pengguna berhasil diperbarui' . ($send_wa ? ($waSentStatus ? ' & notifikasi WA terkirim!' : ' (notifikasi WA gagal terkirim)') : '')
            ]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal memperbarui data: ' . $db->error]);
        }
        exit;
    }

    // --- 6. HAPUS PENGGUNA (+ NOTIFIKASI WA) ---
    if ($action === 'delete_account' || $action === 'delete_user') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['status' => false, 'message' => 'Method tidak diizinkan']);
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        if (empty($id)) {
            echo json_encode(['status' => false, 'message' => 'ID pengguna tidak valid']);
            exit;
        }

        // Mencegah admin menghapus akunnya sendiri yang sedang aktif login
        if (isset($_SESSION['user']) && $_SESSION['user']['id'] == $id) {
            echo json_encode(['status' => false, 'message' => 'Anda tidak dapat menghapus akun Anda sendiri saat sedang aktif masuk!']);
            exit;
        }

        // Ambil data user sebelum dihapus untuk nomor tujuan WA
        $stmt_get = $db->prepare("SELECT nama, no_hp FROM users WHERE id = ?");
        $stmt_get->bind_param("i", $id);
        $stmt_get->execute();
        $user = $stmt_get->get_result()->fetch_assoc();

        if ($user) {
            $stmt_del = $db->prepare("DELETE FROM users WHERE id = ?");
            $stmt_del->bind_param("i", $id);

            if ($stmt_del->execute()) {
                // Kirim notifikasi WA
                $pesanWA = "Halo *" . $user['nama'] . "*,\n\nAkun Anda telah dinonaktifkan/dihapus dari sistem kami oleh Administrator. Terima kasih atas kerja sama Anda.";
                sendAndLogWA($db, $user['no_hp'], $pesanWA);

                echo json_encode(['status' => true, 'message' => 'Pengguna berhasil dihapus dan notifikasi WA telah dikirimkan.']);
            } else {
                echo json_encode(['status' => false, 'message' => 'Gagal menghapus akun: ' . $db->error]);
            }
        } else {
            echo json_encode(['status' => false, 'message' => 'Pengguna tidak ditemukan.']);
        }
        exit;
    }

    // --- 7. KIRIM PESAN WA CUSTOM LANGSUNG DARI ADMIN ---
    if ($action === 'send_custom_wa') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['status' => false, 'message' => 'Method tidak diizinkan']);
            exit;
        }

        $no_hp = trim($_POST['no_hp'] ?? '');
        $pesan = trim($_POST['pesan'] ?? '');

        if (empty($no_hp) || empty($pesan)) {
            echo json_encode(['status' => false, 'message' => 'Nomor tujuan dan pesan wajib diisi!']);
            exit;
        }

        $res = sendAndLogWA($db, $no_hp, $pesan);

        if ($res['sent']) {
            echo json_encode(['status' => true, 'message' => 'Pesan WhatsApp berhasil dikirim!']);
        } else {
            $errDetail = is_array($res['response']) ? json_encode($res['response']) : ($res['response'] ?? 'Gagal');
            echo json_encode(['status' => false, 'message' => 'Gagal mengirim pesan WhatsApp: ' . $errDetail]);
        }
        exit;
    }

    // Fallback aksi tidak dikenali
    echo json_encode(['status' => false, 'message' => 'Aksi tidak valid atau belum didukung.']);

} catch (Exception $e) {
    echo json_encode(['status' => false, 'message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
}
