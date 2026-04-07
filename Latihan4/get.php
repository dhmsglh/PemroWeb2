<?php
$filename = 'test1.txt';
$targetLine = 1; // Tentukan baris spesifik yang ingin diambil
$currentLine = 1;
$content = "";

if (file_exists($filename)) {
    $handle = fopen($filename, "r");
    if ($handle) {
        while (($line = fgets($handle)) !== false) {
            if ($currentLine == $targetLine) {
                $content = $line;
                break; 
            }
            $currentLine++;
        }
        fclose($handle);
    }
}

// Tampilkan hasil
echo "Isi baris ke-{$targetLine} adalah: " . htmlspecialchars($content);
?>