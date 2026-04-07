<?php
$filename = 'counter.dat';


if (!file_exists($filename)) {
    file_put_contents($filename, "0");
}

$handle = fopen($filename, "r");
$currentValue = (int)fgets($handle); 
fclose($handle);


$newValue = $currentValue + 1;

file_put_contents($filename, $newValue);

echo "Anda adalah pengunjung ke: " . $newValue;
?>