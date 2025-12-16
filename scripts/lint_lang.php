<?php
$files = glob(__DIR__ . '/../resources/lang/*/*.php');
foreach ($files as $f) {
    echo "Checking: $f\n";
    $out = null;
    $ret = null;
    exec("php -l " . escapeshellarg($f), $out, $ret);
    foreach ($out as $line) echo $line.PHP_EOL;
}
