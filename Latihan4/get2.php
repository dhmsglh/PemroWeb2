<?php
$filename = 'test1.txt';
$allContent = "";

if (file_exists($filename)) {
    $handle = fopen($filename, "r");
    if ($handle) {
        // "Selama belum mencapai akhir file (End Of File)..."
        while (!feof($handle)) {
            $allContent .= fgets($handle);
        }
        fclose($handle);
    }
}

echo "<pre>" . htmlspecialchars($allContent) . "</pre>";
?>