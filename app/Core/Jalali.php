<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Jalali (Persian) calendar conversion.
 *
 * Port of the Borkowski algorithm from the MIT-licensed `jalaali-js`
 * package (https://github.com/jalaali/jalaali-js), exact within
 * Jalaali years -61 … 3177.
 *
 * Algorithm: Kazimierz M. Borkowski, "The Persian calendar for 3000 years" (1996).
 */
final class Jalali
{
    private const BREAKS = [
        -61, 9, 38, 199, 426, 686, 756, 818, 1111, 1181,
        1210, 1635, 2060, 2097, 2192, 2262, 2324, 2394, 2456, 3178,
    ];

    private const MIN_YEAR = self::BREAKS[0];
    private const MAX_YEAR = self::BREAKS[19] - 1;

    /** @var array{0:int,1:int}|null */
    private static ?array $firstLastJdn = null;

    /** Gregorian timestamp -> ['y'=>..,'m'=>..,'d'=>..] Jalali */
    public static function fromTimestamp(int $ts): array
    {
        $parts = explode('-', date('Y-n-j', $ts));
        return self::toJalaali((int) $parts[0], (int) $parts[1], (int) $parts[2]);
    }

    /** Gregorian Y-m-d string -> Jalali */
    public static function fromGregorianString(string $date): array
    {
        $ts = strtotime($date);
        return $ts === false ? ['y' => 0, 'm' => 0, 'd' => 0] : self::fromTimestamp($ts);
    }

    /** ['y','m','d'] Jalali -> ['y','m','d'] Gregorian */
    public static function toGregorian(int $jy, int $jm, int $jd): array
    {
        return self::d2g(self::j2d($jy, $jm, $jd));
    }

    /** Gregorian Y-n-j -> Jalali ['y','m','d'] */
    public static function toJalaali(int $gy, int $gm, int $gd): array
    {
        return self::d2j(self::g2d($gy, $gm, $gd));
    }

    /** '1404/09/24' (Jalali) -> 'Y-m-d' Gregorian (for DB storage) */
    public static function jalaliToGregorianString(string $jalaliDate): ?string
    {
        $jalaliDate = trim(en_num($jalaliDate));
        if (!preg_match('/^(\d{4})[\/\-](\d{1,2})[\/\-](\d{1,2})$/', $jalaliDate, $m)) {
            return null;
        }
        $jy = (int) $m[1];
        $jm = (int) $m[2];
        $jd = (int) $m[3];
        if (!self::isValid($jy, $jm, $jd)) {
            return null;
        }
        $g = self::toGregorian($jy, $jm, $jd);
        return sprintf('%04d-%02d-%02d', $g['y'], $g['m'], $g['d']);
    }

    /** Gregorian 'Y-m-d' -> 'Y/m/d' Jalali string */
    public static function toJalaliString(string $gregorianDate): string
    {
        $ts = strtotime($gregorianDate);
        if ($ts === false) {
            return '';
        }
        $j = self::fromTimestamp($ts);
        return sprintf('%04d/%02d/%02d', $j['y'], $j['m'], $j['d']);
    }

    public static function isValid(int $jy, int $jm, int $jd): bool
    {
        if ($jy < self::MIN_YEAR || $jy > self::MAX_YEAR || $jm < 1 || $jm > 12) {
            return false;
        }
        return $jd >= 1 && $jd <= self::monthLength($jy, $jm);
    }

    public static function monthLength(int $jy, int $jm): int
    {
        if ($jm <= 6) {
            return 31;
        }
        if ($jm <= 11) {
            return 30;
        }
        return self::isLeap($jy) ? 30 : 29;
    }

    public static function isLeap(int $jy): bool
    {
        return self::jalCalLeap($jy) === 0;
    }

    // ------------------------------------------------------------------
    // Internals
    // ------------------------------------------------------------------

    private static function div(int $a, int $b): int
    {
        return intdiv($a, $b);
    }

    private static function mod(int $a, int $b): int
    {
        return $a - intdiv($a, $b) * $b;
    }

    /** @return array{gy:int,march:int,jump:int,n:int} */
    private static function jalCalCore(int $jy): array
    {
        if ($jy < self::MIN_YEAR || $jy > self::MAX_YEAR) {
            throw new \RangeError("Invalid Jalaali year {$jy}");
        }
        $gy = $jy + 621;
        $leapJ = -14;
        $jp = self::BREAKS[0];
        $jm = 0;
        $jump = 0;
        $count = count(self::BREAKS);
        for ($i = 1; $i < $count; $i++) {
            $jm = self::BREAKS[$i];
            $jump = $jm - $jp;
            if ($jy < $jm) {
                break;
            }
            $leapJ = $leapJ + self::div($jump, 33) * 8 + self::div(self::mod($jump, 33), 4);
            $jp = $jm;
        }
        $n = $jy - $jp;
        $leapJ = $leapJ + self::div($n, 33) * 8 + self::div(self::mod($n, 33) + 3, 4);
        if (self::mod($jump, 33) === 4 && $jump - $n === 4) {
            $leapJ++;
        }
        $leapG = self::div($gy, 4) - self::div((self::div($gy, 100) + 1) * 3, 4) - 150;
        $march = 20 + $leapJ - $leapG;
        return ['gy' => $gy, 'march' => $march, 'jump' => $jump, 'n' => $n];
    }

    private static function leapFromCycle(int $jump, int $n): int
    {
        $adjusted = $n;
        if ($jump - $n < 6) {
            $adjusted = $n - $jump + self::div($jump + 4, 33) * 33;
        }
        $leap = self::mod(self::mod($adjusted + 1, 33) - 1, 4);
        if ($leap === -1) {
            $leap = 4;
        }
        return $leap;
    }

    private static function jalCalLeap(int $jy): int
    {
        $jp = self::BREAKS[0];
        $jump = 0;
        $count = count(self::BREAKS);
        for ($i = 1; $i < $count; $i++) {
            $jm = self::BREAKS[$i];
            $jump = $jm - $jp;
            if ($jy < $jm) {
                break;
            }
            $jp = $jm;
        }
        return self::leapFromCycle($jump, $jy - $jp);
    }

    private static function g2d(int $gy, int $gm, int $gd): int
    {
        $d = self::div(($gy + self::div($gm - 8, 6) + 100100) * 1461, 4)
            + self::div(153 * self::mod($gm + 9, 12) + 2, 5)
            + $gd - 34840408;
        $d = $d - self::div(self::div($gy + 100100 + self::div($gm - 8, 6), 100) * 3, 4) + 752;
        return $d;
    }

    /** @return array{y:int,m:int,d:int} */
    private static function d2g(int $jdn): array
    {
        $j = 4 * $jdn + 139361631;
        $j = $j + self::div(self::div(4 * $jdn + 183187720, 146097) * 3, 4) * 4 - 3908;
        $i = self::div(self::mod($j, 1461), 4) * 5 + 308;
        $gd = self::div(self::mod($i, 153), 5) + 1;
        $gm = self::mod(self::div($i, 153), 12) + 1;
        $gy = self::div($j, 1461) - 100100 + self::div(8 - $gm, 6);
        return ['y' => $gy, 'm' => $gm, 'd' => $gd];
    }

    private static function j2d(int $jy, int $jm, int $jd): int
    {
        $r = self::jalCalCore($jy);
        return self::g2d($r['gy'], 3, $r['march'])
            + ($jm - 1) * 31
            - self::div($jm, 7) * ($jm - 7)
            + $jd - 1;
    }

    /** @return array{y:int,m:int,d:int} */
    private static function d2j(int $jdn): array
    {
        if (self::$firstLastJdn === null) {
            self::$firstLastJdn = [
                self::j2d(self::MIN_YEAR, 1, 1),
                self::j2d(self::MAX_YEAR, 12, self::monthLength(self::MAX_YEAR, 12)),
            ];
        }
        if ($jdn < self::$firstLastJdn[0] || $jdn > self::$firstLastJdn[1]) {
            throw new \RangeError("Invalid Julian Day number {$jdn}");
        }

        $gy = self::d2g($jdn)['y'];
        $jy = min($gy - 621, self::MAX_YEAR);
        $r = self::jalCal($jy);
        $jdn1f = self::g2d($r['gy'], 3, $r['march']);
        $k = $jdn - $jdn1f;
        if ($k >= 0) {
            if ($k <= 185) {
                return ['y' => $jy, 'm' => 1 + self::div($k, 31), 'd' => self::mod($k, 31) + 1];
            }
            $k -= 186;
        } else {
            $jy -= 1;
            $k += 179;
            if ($r['leap'] === 1) {
                $k += 1;
            }
        }
        return ['y' => $jy, 'm' => 7 + self::div($k, 30), 'd' => self::mod($k, 30) + 1];
    }

    /** @return array{leap:int,gy:int,march:int} */
    private static function jalCal(int $jy): array
    {
        $core = self::jalCalCore($jy);
        return [
            'leap' => self::leapFromCycle($core['jump'], $core['n']),
            'gy' => $core['gy'],
            'march' => $core['march'],
        ];
    }
}
