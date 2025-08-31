<?php
$icecast_url = "http://78.129.237.51:23479/status.xsl";

// Ambil HTML
$html = file_get_contents($icecast_url);
if ($html === false) {
    die("Gagal mengambil data dari Icecast.");
}

// Parsing pakai DOM
$dom = new DOMDocument();
libxml_use_internal_errors(true); // biar gak error karena HTML Icecast kadang tidak valid
$dom->loadHTML($html);
libxml_clear_errors();

$xpath = new DOMXPath($dom);

// Cari baris "Current Song:"
$nodes = $xpath->query("//td[text()='Current Song:']/following-sibling::td[@class='streamdata']");

if ($nodes->length > 0) {
    $currentSong = trim($nodes->item(0)->nodeValue);

    // Pisahkan Artist - Title
    $parts = explode(" - ", $currentSong, 2);
    $artist = $parts[0] ?? "Annoucment";
    $title  = $parts[1] ?? "MIC ON";

    echo "<b>Artist:</b> " . htmlspecialchars($artist) . "<br>";
    echo "<b>Title:</b> " . htmlspecialchars($title);
} else {
    echo "Tidak ada lagu yang sedang diputar.";
}
?>
