<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Ganti dengan URL Icecast kamu
$url = "http://78.129.237.51:23479/status.xsl";

// Test dengan cURL
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);
$result = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error = curl_error($ch);
curl_close($ch);

if ($result === false) {
    echo "Gagal konek ke $url<br>";
    echo "Error: $curl_error<br>";
} else {
    echo "Berhasil konek ke $url<br>";
    echo "HTTP Code: $http_code<br>";
    echo "Data (potongan 500 karakter):<br>";
    echo "<pre>" . htmlspecialchars(substr($result, 0, 500)) . "</pre>";
}
?>
