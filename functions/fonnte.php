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
    $token = "1x2K8nBvLQUFZsKzGT7V"; 
    $endpoint = "https://api.fonnte.com/send";

    $targetFormatted = formatNomorWA($target);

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