<?php
// Compare locale keys between en and other languages.
// Usage: php scripts/check_locale_keys.php

function flatten(array $arr, $prefix = '') {
    $res = [];
    foreach ($arr as $k => $v) {
        $key = $prefix === '' ? $k : ($prefix . '.' . $k);
        if (is_array($v)) {
            $res = array_merge($res, flatten($v, $key));
        } else {
            $res[$key] = true;
        }
    }
    return $res;
}

$baseDir = __DIR__ . '/../resources/lang';
if (!is_dir($baseDir)) {
    fwrite(STDERR, "resources/lang directory not found\n");
    exit(2);
}

$dirs = array_filter(scandir($baseDir), function($d){ return $d !== '.' && $d !== '..' && is_dir(__DIR__ . '/../resources/lang/' . $d); });
$dirs = array_values($dirs);
if (!in_array('en', $dirs)) {
    fwrite(STDERR, "English base directory 'en' not found under resources/lang\n");
    exit(2);
}

$baseFiles = array_values(array_filter(scandir($baseDir . '/en'), function($f){ return substr($f, -4) === '.php'; }));

$report = [];
$hasIssues = false;

foreach ($dirs as $lang) {
    if ($lang === 'en') continue;
    $report[$lang] = [
        'missing_files' => [],
        'missing_keys' => [],
        'extra_keys' => [],
    ];

    foreach ($baseFiles as $file) {
        $basePath = $baseDir . '/en/' . $file;
        $otherPath = $baseDir . '/' . $lang . '/' . $file;
        if (!file_exists($otherPath)) {
            $report[$lang]['missing_files'][] = $file;
            $hasIssues = true;
            continue;
        }
        try {
            $baseArr = include $basePath;
            $otherArr = include $otherPath;
            if (!is_array($baseArr) || !is_array($otherArr)) {
                fwrite(STDERR, "Unexpected format in $file for $lang\n");
                $hasIssues = true;
                continue;
            }
            $baseKeys = array_keys(flatten($baseArr));
            $otherKeys = array_keys(flatten($otherArr));

            $missing = array_diff($baseKeys, $otherKeys);
            $extra = array_diff($otherKeys, $baseKeys);
            if (!empty($missing)) {
                sort($missing);
                $report[$lang]['missing_keys'][$file] = array_values($missing);
                $hasIssues = true;
            }
            if (!empty($extra)) {
                sort($extra);
                $report[$lang]['extra_keys'][$file] = array_values($extra);
            }
        } catch (Throwable $e) {
            fwrite(STDERR, "Error loading $file for $lang: " . $e->getMessage() . "\n");
            $hasIssues = true;
        }
    }
}

// Print report
foreach ($report as $lang => $data) {
    echo "== $lang ==\n";
    if (!empty($data['missing_files'])) {
        echo "  Missing files: \n";
        foreach ($data['missing_files'] as $f) echo "    - $f\n";
    }
    if (!empty($data['missing_keys'])) {
        echo "  Missing keys:\n";
        foreach ($data['missing_keys'] as $file => $keys) {
            echo "    $file:\n";
            foreach ($keys as $k) echo "      - $k\n";
        }
    }
    if (!empty($data['extra_keys'])) {
        echo "  Extra keys (present in $lang but not in en):\n";
        foreach ($data['extra_keys'] as $file => $keys) {
            echo "    $file:\n";
            foreach ($keys as $k) echo "      - $k\n";
        }
    }
    if (empty($data['missing_files']) && empty($data['missing_keys'])) {
        echo "  OK\n";
    }
    echo "\n";
}

if ($hasIssues) {
    echo "One or more languages have missing keys/files.\n";
    exit(1);
}

echo "All language files are consistent with 'en'.\n";
exit(0);
