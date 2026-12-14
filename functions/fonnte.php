<?php
// functions/fonnte.php

function formatNomorWA($nomor) {
    // Hapus semua karakter selain angka
    $nomor = preg_replace('/[^0-9]/', '', $nomor);

    // Ubah awalan 0 menjadi 62 (misal: 0857... -> 62857...)
    if (substr($nomor, 0, 1) === '0') {
        $nomor = '62' . substr($nomor, 1);
    }

    return $nomor;
}

function kirimWhatsApp($target, $pesan) {
    // ⚠️ GANTI VALUE INI DENGAN TOKEN FONNTE ASLI DARI DASHBOARD FONNTE.COM
    $token = "DkZS32M6vhx7nkXNkFjL"; 
    $endpoint = "https://api.fonnte.com/send";

    $targetFormatted = formatNomorWA($target);

    if (!function_exists('curl_init')) {
        if (!ini_get('allow_url_fopen')) {
            return [
                'status' => false,
                'message' => 'Ekstensi cURL tidak tersedia dan allow_url_fopen dinonaktifkan.'
            ];
        }

        $payload = http_build_query([
            'target' => $targetFormatted,
            'message' => $pesan,
        ]);

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Authorization: $token\r\n" .
                    "Content-Type: application/x-www-form-urlencoded\r\n" .
                    "Content-Length: " . strlen($payload) . "\r\n",
                'content' => $payload,
                'timeout' => 30,
                'ignore_errors' => true,
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ],
        ]);

        $response = @file_get_contents($endpoint, false, $context);
        if ($response === false) {
            return ['status' => false, 'message' => 'Gagal menghubungi API Fonnte.'];
        }

        $decoded = json_decode($response, true);
        return is_array($decoded) ? $decoded : ['status' => false, 'message' => 'Respons API Fonnte tidak valid.'];
    }

    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => $endpoint,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array(
            'target' => $targetFormatted,
            'message' => $pesan,
        ),
        CURLOPT_HTTPHEADER => array(
            "Authorization: $token"
        ),
        // Bypass SSL untuk menghindari error cURL di localhost (XAMPP/Laragon)
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
    ));

    $response = curl_exec($curl);
    $error = curl_error($curl);

    curl_close($curl);

    if ($error) {
        return [
            'status' => false,
            'message' => 'cURL Error: ' . $error
        ];
    }

    return json_decode($response, true);
}