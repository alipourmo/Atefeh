<?php
/**
 * Jalali conversion test — compares PHP port against jalaali-js vectors.
 * Usage: php tools/tests/test_jalali.php
 */

declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__, 2));
require APP_ROOT . '/app/helpers.php';
require APP_ROOT . '/app/Core/Jalali.php';

use App\Core\Jalali;

$vectorsFile = getenv('JALALI_VECTORS') ?: (__DIR__ . '/vectors.json');
if (!is_file($vectorsFile)) {
    fwrite(STDERR, "Vectors file not found: {$vectorsFile}\n");
    exit(2);
}
$vectors = json_decode((string) file_get_contents($vectorsFile), true);
if (!is_array($vectors)) {
    fwrite(STDERR, "Invalid vectors\n");
    exit(2);
}

$fail = 0;
$pass = 0;
foreach ($vectors as [$gy, $gm, $gd, $jy, $jm, $jd]) {
    try {
        $got = Jalali::toJalaali($gy, $gm, $gd);
    } catch (\Throwable $e) {
        fwrite(STDERR, "EXCEPTION {$gy}-{$gm}-{$gd}: {$e->getMessage()}\n");
        $fail++;
        continue;
    }
    if ($got['y'] !== $jy || $got['m'] !== $jm || $got['d'] !== $jd) {
        fwrite(STDERR, sprintf(
            "FAIL g2j %04d-%02d-%02d => got %04d/%02d/%02d want %04d/%02d/%02d\n",
            $gy, $gm, $gd, $got['y'], $got['m'], $got['d'], $jy, $jm, $jd
        ));
        $fail++;
        continue;
    }
    // roundtrip
    $back = Jalali::toGregorian($jy, $jm, $jd);
    if ($back['y'] !== $gy || $back['m'] !== $gm || $back['d'] !== $gd) {
        fwrite(STDERR, sprintf(
            "FAIL j2g %04d/%02d/%02d => got %04d-%02d-%02d want %04d-%02d-%02d\n",
            $jy, $jm, $jd, $back['y'], $back['m'], $back['d'], $gy, $gm, $gd
        ));
        $fail++;
        continue;
    }
    $pass++;
}

// String helpers
$jg = Jalali::jalaliToGregorianString('1404/01/01');
if ($jg !== '2025-03-21') {
    fwrite(STDERR, "FAIL jalaliToGregorianString 1404/01/01 => {$jg} (want 2025-03-21)\n");
    $fail++;
} else {
    $pass++;
}
$gj = Jalali::toJalaliString('2025-03-21');
if ($gj !== '1404/01/01') {
    fwrite(STDERR, "FAIL toJalaliString 2025-03-21 => {$gj} (want 1404/01/01)\n");
    $fail++;
} else {
    $pass++;
}
if (Jalali::isValid(1394, 12, 30) !== false || Jalali::isValid(1395, 12, 30) !== true) {
    fwrite(STDERR, "FAIL isValid leap checks\n");
    $fail++;
} else {
    $pass++;
}

echo "jalali: {$pass} passed, {$fail} failed\n";
exit($fail > 0 ? 1 : 0);
