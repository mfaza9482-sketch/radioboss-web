<?php
header('Content-Type: application/json; charset=utf-8');

// --- CONFIG: ubah jika diperlukan ---
$status_url = "http://78.129.237.51:23479/status.xsl";
$live_keywords = ['mic', 'live', 'on air', 'dj', 'microphone']; // keywords (case-insensitive) untuk deteksi Live/Mic
// -------------------------------------

// Ambil konten dengan file_get_contents, fallback ke cURL
function fetch_url($url) {
    $opts = @file_get_contents($url);
    if ($opts !== FALSE) return $opts;

    if (function_exists('curl_version')) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        $res = curl_exec($ch);
        curl_close($ch);
        if ($res !== false) return $res;
    }
    return false;
}

$data = fetch_url($status_url);
if ($data === false) {
    echo json_encode(['error' => 'Gagal mengambil status.xsl']);
    exit;
}

// Helper fungsi regex yang fleksibel
function extract_row($label, $html) {
    $pattern = '/' . preg_quote($label, '/') . '\s*<\/td>\s*<td[^>]*>(.*?)<\/td>/is';
    if (preg_match($pattern, $html, $m)) {
        return trim(html_entity_decode(strip_tags($m[1])));
    }
    return null;
}

// Coba beberapa label yang umum
$stream_title = extract_row('Stream Title:', $data) ?? extract_row('Stream Title', $data);
$current_song = extract_row('Current Song:', $data) ?? extract_row('Current Song', $data);
$listeners = extract_row('Current Listeners:', $data) ?? extract_row('Current Listeners', $data);
$bitrate = extract_row('Bitrate:', $data) ?? extract_row('Bitrate', $data);

// Kadang "source" muncul sebagai array; jika tidak ditemukan, coba cari dengan pattern lebih umum "Current Song:"
if (!$current_song) {
    // fallback: cari "Current Song" teks bebas di HTML
    if (preg_match('/Current Song[:\s]*<\/strong>\s*(.*?)\s*(?:<\/li>|<\/td>)/is', $data, $m2)) {
        $current_song = trim(html_entity_decode(strip_tags($m2[1])));
    } elseif (preg_match('/Current Song[:\s]*([^<\r\n]+)/i', $data, $m3)) {
        $current_song = trim(html_entity_decode(strip_tags($m3[1])));
    }
}

// Jika masih null isi default
if ($stream_title === null) $stream_title = 'Tidak tersedia';
if ($current_song === null) $current_song = 'Tidak ada informasi lagu';
if ($listeners === null) $listeners = '0';
if ($bitrate === null) $bitrate = 'Unknown';

// Deteksi Live/Mic dengan keyword (case-insensitive)
$is_live = false;
$check_text = strtolower($current_song . ' ' . $stream_title);
foreach ($live_keywords as $kw) {
    if (strpos($check_text, strtolower($kw)) !== false) {
        $is_live = true;
        break;
    }
}

// Jika RadioBOSS mengosongkan title saat mic on air, kita juga bisa deteksi perubahan cepat pada judul:
$response = [
    'stream_title' => $stream_title,
    'current_song' => $current_song,
    'listeners'    => $listeners,
    'bitrate'      => $bitrate,
    'is_live'      => $is_live,
    'fetched_at'   => gmdate('Y-m-d H:i:s').' +0000'
];

echo json_encode($response, JSON_UNESCAPED_UNICODE);
