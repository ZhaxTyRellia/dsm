<?php

declare(strict_types=1);

namespace App\Service;

use DateTimeImmutable;
use DateTimeInterface;
use PDO;

/**
 * Offline astronomical prayer-time calculator using the Kemenag RI standard
 * (Fajr 20°, Isha 18°, Shafi'i Asr, solar transit Dhuhr, sunset 0.833° Maghrib).
 */
final class PrayerTimeService
{
    public const DEFAULT_LOCATION_CODE = 'jakarta';

    /** @var array<string, array{name: string, lat: float, lon: float, tz: float}> */
    private const LOCATIONS = [
        'banda_aceh'     => ['name' => 'Banda Aceh (WIB)',          'lat' =>  5.5483, 'lon' =>  95.3238, 'tz' => 7.0],
        'medan'          => ['name' => 'Medan (WIB)',               'lat' =>  3.5952, 'lon' =>  98.6722, 'tz' => 7.0],
        'padang'         => ['name' => 'Padang (WIB)',              'lat' => -0.9471, 'lon' => 100.4172, 'tz' => 7.0],
        'pekanbaru'      => ['name' => 'Pekanbaru (WIB)',           'lat' =>  0.5071, 'lon' => 101.4478, 'tz' => 7.0],
        'batam'          => ['name' => 'Batam (WIB)',               'lat' =>  1.0456, 'lon' => 104.0305, 'tz' => 7.0],
        'jambi'          => ['name' => 'Jambi (WIB)',               'lat' => -1.6101, 'lon' => 103.6131, 'tz' => 7.0],
        'palembang'      => ['name' => 'Palembang (WIB)',           'lat' => -2.9761, 'lon' => 104.7754, 'tz' => 7.0],
        'bengkulu'       => ['name' => 'Bengkulu (WIB)',            'lat' => -3.7928, 'lon' => 102.2608, 'tz' => 7.0],
        'bandar_lampung' => ['name' => 'Bandar Lampung (WIB)',      'lat' => -5.4292, 'lon' => 105.2610, 'tz' => 7.0],
        'pangkal_pinang' => ['name' => 'Pangkal Pinang (WIB)',      'lat' => -2.1316, 'lon' => 106.1169, 'tz' => 7.0],
        'jakarta'        => ['name' => 'DKI Jakarta (WIB)',         'lat' => -6.2088, 'lon' => 106.8456, 'tz' => 7.0],
        'bogor'          => ['name' => 'Bogor (WIB)',               'lat' => -6.5971, 'lon' => 106.8060, 'tz' => 7.0],
        'depok'          => ['name' => 'Depok (WIB)',               'lat' => -6.4025, 'lon' => 106.7942, 'tz' => 7.0],
        'tangerang'      => ['name' => 'Tangerang (WIB)',           'lat' => -6.1783, 'lon' => 106.6319, 'tz' => 7.0],
        'bekasi'         => ['name' => 'Bekasi (WIB)',              'lat' => -6.2383, 'lon' => 106.9756, 'tz' => 7.0],
        'serang'         => ['name' => 'Serang (WIB)',              'lat' => -6.1200, 'lon' => 106.1503, 'tz' => 7.0],
        'bandung'        => ['name' => 'Bandung (WIB)',             'lat' => -6.9175, 'lon' => 107.6191, 'tz' => 7.0],
        'cirebon'        => ['name' => 'Cirebon (WIB)',             'lat' => -6.7320, 'lon' => 108.5523, 'tz' => 7.0],
        'semarang'       => ['name' => 'Semarang (WIB)',            'lat' => -6.9667, 'lon' => 110.4167, 'tz' => 7.0],
        'solo'           => ['name' => 'Surakarta / Solo (WIB)',    'lat' => -7.5755, 'lon' => 110.8243, 'tz' => 7.0],
        'yogyakarta'     => ['name' => 'Yogyakarta (WIB)',          'lat' => -7.7956, 'lon' => 110.3695, 'tz' => 7.0],
        'purwokerto'     => ['name' => 'Purwokerto (WIB)',          'lat' => -7.4214, 'lon' => 109.2344, 'tz' => 7.0],
        'surabaya'       => ['name' => 'Surabaya (WIB)',            'lat' => -7.2575, 'lon' => 112.7521, 'tz' => 7.0],
        'malang'         => ['name' => 'Malang (WIB)',              'lat' => -7.9666, 'lon' => 112.6326, 'tz' => 7.0],
        'kediri'         => ['name' => 'Kediri (WIB)',              'lat' => -7.8480, 'lon' => 112.0178, 'tz' => 7.0],
        'pontianak'      => ['name' => 'Pontianak (WIB)',           'lat' => -0.0263, 'lon' => 109.3425, 'tz' => 7.0],
        'palangkaraya'   => ['name' => 'Palangka Raya (WIB)',       'lat' => -2.2161, 'lon' => 113.9139, 'tz' => 7.0],
        'banjarmasin'    => ['name' => 'Banjarmasin (WITA)',        'lat' => -3.3194, 'lon' => 114.5908, 'tz' => 8.0],
        'balikpapan'     => ['name' => 'Balikpapan (WITA)',         'lat' => -1.2379, 'lon' => 116.8529, 'tz' => 8.0],
        'samarinda'      => ['name' => 'Samarinda (WITA)',          'lat' => -0.5022, 'lon' => 117.1536, 'tz' => 8.0],
        'tarakan'        => ['name' => 'Tarakan (WITA)',            'lat' =>  3.3274, 'lon' => 117.5785, 'tz' => 8.0],
        'denpasar'       => ['name' => 'Denpasar (WITA)',           'lat' => -8.6705, 'lon' => 115.2126, 'tz' => 8.0],
        'mataram'        => ['name' => 'Mataram (WITA)',            'lat' => -8.5833, 'lon' => 116.1167, 'tz' => 8.0],
        'kupang'         => ['name' => 'Kupang (WITA)',             'lat' => -10.1772, 'lon' => 123.6070, 'tz' => 8.0],
        'makassar'       => ['name' => 'Makassar (WITA)',           'lat' => -5.1477, 'lon' => 119.4327, 'tz' => 8.0],
        'palu'           => ['name' => 'Palu (WITA)',               'lat' => -0.8917, 'lon' => 119.8707, 'tz' => 8.0],
        'kendari'        => ['name' => 'Kendari (WITA)',            'lat' => -3.9985, 'lon' => 122.5130, 'tz' => 8.0],
        'gorontalo'      => ['name' => 'Gorontalo (WITA)',          'lat' =>  0.5435, 'lon' => 123.0568, 'tz' => 8.0],
        'manado'         => ['name' => 'Manado (WITA)',             'lat' =>  1.4748, 'lon' => 124.8421, 'tz' => 8.0],
        'ternate'        => ['name' => 'Ternate (WIT)',             'lat' =>  0.7893, 'lon' => 127.3776, 'tz' => 9.0],
        'ambon'          => ['name' => 'Ambon (WIT)',               'lat' => -3.6954, 'lon' => 128.1814, 'tz' => 9.0],
        'sorong'         => ['name' => 'Sorong (WIT)',              'lat' => -0.8762, 'lon' => 131.2558, 'tz' => 9.0],
        'jayapura'       => ['name' => 'Jayapura (WIT)',            'lat' => -2.5916, 'lon' => 140.6690, 'tz' => 9.0],
    ];

    /**
     * @return array<string, array{name: string, lat: float, lon: float, tz: float}>
     */
    public function locations(): array
    {
        return self::LOCATIONS;
    }

    /**
     * @return array{name: string, lat: float, lon: float, tz: float}|null
     */
    public function findLocation(string $code): ?array
    {
        return self::LOCATIONS[$code] ?? null;
    }

    /**
     * Adds location columns to an existing SQLite `shalattime` table if missing.
     */
    public function ensureColumns(PDO $pdo): void
    {
        $existing = [];
        foreach ($pdo->query('PRAGMA table_info(shalattime)')->fetchAll() as $col) {
            $existing[(string) ($col['name'] ?? '')] = true;
        }

        $columns = [
            'location_code'   => "TEXT NOT NULL DEFAULT 'jakarta'",
            'location_name'   => "TEXT NOT NULL DEFAULT 'DKI Jakarta (WIB)'",
            'latitude'        => 'REAL NOT NULL DEFAULT -6.2088',
            'longitude'       => 'REAL NOT NULL DEFAULT 106.8456',
            'timezone_offset' => 'REAL NOT NULL DEFAULT 7',
            'ihtiyat'         => 'INTEGER NOT NULL DEFAULT 2',
        ];

        foreach ($columns as $name => $def) {
            if (!isset($existing[$name])) {
                $pdo->exec("ALTER TABLE shalattime ADD COLUMN {$name} {$def}");
            }
        }
    }

    /**
     * Enriches a `shalattime` DB row (or empty array) with today's computed prayer times.
     *
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    public function resolveSchedule(array $row, ?DateTimeInterface $date = null): array
    {
        $default = self::LOCATIONS[self::DEFAULT_LOCATION_CODE];
        $code = trim((string) ($row['location_code'] ?? self::DEFAULT_LOCATION_CODE));
        $preset = self::LOCATIONS[$code] ?? null;

        $lat = isset($row['latitude']) && is_numeric($row['latitude'])
            ? (float) $row['latitude']
            : ($preset['lat'] ?? $default['lat']);
        $lon = isset($row['longitude']) && is_numeric($row['longitude'])
            ? (float) $row['longitude']
            : ($preset['lon'] ?? $default['lon']);
        $tz = isset($row['timezone_offset']) && is_numeric($row['timezone_offset'])
            ? (float) $row['timezone_offset']
            : ($preset['tz'] ?? $default['tz']);
        $ihtiyat = isset($row['ihtiyat']) && is_numeric($row['ihtiyat'])
            ? max(-15, min(15, (int) $row['ihtiyat']))
            : 2;
        $locationName = trim((string) ($row['location_name'] ?? ''));
        if ($locationName === '') {
            $locationName = $preset['name'] ?? $default['name'];
        }

        $targetDate = $date ?? new DateTimeImmutable('today');
        $times = $this->calculateForDate($targetDate, $lat, $lon, $tz, $ihtiyat);

        return array_merge($row, $times, [
            'location_code'   => $code !== '' ? $code : self::DEFAULT_LOCATION_CODE,
            'location_name'   => $locationName,
            'latitude'        => $lat,
            'longitude'       => $lon,
            'timezone_offset' => $tz,
            'ihtiyat'         => $ihtiyat,
            'subuh_duration'   => (int) ($row['subuh_duration'] ?? 25),
            'dzuhur_duration'  => (int) ($row['dzuhur_duration'] ?? 30),
            'ashar_duration'   => (int) ($row['ashar_duration'] ?? 30),
            'maghrib_duration' => (int) ($row['maghrib_duration'] ?? 35),
            'isya_duration'    => (int) ($row['isya_duration'] ?? 30),
            'jumat_duration'   => (int) ($row['jumat_duration'] ?? 95),
        ]);
    }

    /**
     * Computes prayer times (`HH:MM:SS`) for the given date & coordinates using Kemenag RI angles.
     *
     * @return array{subuh: string, dzuhur: string, ashar: string, maghrib: string, isya: string, jumat: string}
     */
    public function calculateForDate(
        DateTimeInterface $date,
        float $lat,
        float $lon,
        float $tzOffset,
        int $ihtiyat = 2
    ): array {
        $year = (int) $date->format('Y');
        $month = (int) $date->format('n');
        $day = (int) $date->format('j');

        $jd = $this->julianDate($year, $month, $day) - $lon / (15.0 * 24.0);

        // Compute twice at approximate prayer day-fractions for higher precision
        $fajr    = $this->sunAngleTime($jd + 5.0 / 24.0,  20.0,  $lat, true);
        $dhuhr   = $this->midDay($jd + 12.0 / 24.0);
        $asr     = $this->asrTime($jd + 15.0 / 24.0, 1.0, $lat);
        $maghrib = $this->sunAngleTime($jd + 18.0 / 24.0, 0.833, $lat, false);
        $isha    = $this->sunAngleTime($jd + 19.0 / 24.0, 18.0,  $lat, false);

        $adjust = static fn (float $hours): float => $hours + $tzOffset - ($lon / 15.0) + ($ihtiyat / 60.0);

        $dhuhrFormatted = $this->formatHours($adjust($dhuhr));

        return [
            'subuh'   => $this->formatHours($adjust($fajr)),
            'dzuhur'  => $dhuhrFormatted,
            'ashar'   => $this->formatHours($adjust($asr)),
            'maghrib' => $this->formatHours($adjust($maghrib)),
            'isya'    => $this->formatHours($adjust($isha)),
            'jumat'   => $dhuhrFormatted,
        ];
    }

    private function julianDate(int $year, int $month, int $day): float
    {
        if ($month <= 2) {
            $year -= 1;
            $month += 12;
        }
        $a = floor($year / 100.0);
        $b = 2 - $a + floor($a / 4.0);

        return floor(365.25 * ($year + 4716)) + floor(30.6001 * ($month + 1)) + $day + $b - 1524.5;
    }

    /**
     * @return array{declination: float, equationOfTime: float}
     */
    private function sunPosition(float $jd): array
    {
        $d = $jd - 2451545.0;
        $g = fmod(357.529 + 0.98560028 * $d, 360.0);
        $q = fmod(280.459 + 0.98564736 * $d, 360.0);
        $l = fmod($q + 1.915 * sin(deg2rad($g)) + 0.020 * sin(deg2rad(2.0 * $g)), 360.0);

        $e = 23.439 - 0.00000036 * $d;
        $ra = rad2deg(atan2(cos(deg2rad($e)) * sin(deg2rad($l)), cos(deg2rad($l)))) / 15.0;
        $ra = fmod($ra + 24.0, 24.0);
        $decl = rad2deg(asin(sin(deg2rad($e)) * sin(deg2rad($l))));
        $eqt = ($q / 15.0) - $ra;
        if ($eqt > 12.0) {
            $eqt -= 24.0;
        } elseif ($eqt < -12.0) {
            $eqt += 24.0;
        }

        return ['declination' => $decl, 'equationOfTime' => $eqt];
    }

    private function midDay(float $jd): float
    {
        $pos = $this->sunPosition($jd);

        return fmod(12.0 - $pos['equationOfTime'] + 24.0, 24.0);
    }

    private function sunAngleTime(float $jd, float $angle, float $lat, bool $ccw): float
    {
        $pos = $this->sunPosition($jd);
        $noon = $this->midDay($jd);
        $decl = deg2rad($pos['declination']);
        $latR = deg2rad($lat);

        $cosT = (-sin(deg2rad($angle)) - sin($decl) * sin($latR)) / (cos($decl) * cos($latR));
        $cosT = max(-1.0, min(1.0, $cosT));
        $t = rad2deg(acos($cosT)) / 15.0;

        return $noon + ($ccw ? -$t : $t);
    }

    private function asrTime(float $jd, float $factor, float $lat): float
    {
        $pos = $this->sunPosition($jd);
        $decl = deg2rad($pos['declination']);
        $latR = deg2rad($lat);
        $angle = -rad2deg(atan(1.0 / ($factor + tan(abs($latR - $decl)))));

        return $this->sunAngleTime($jd, $angle, $lat, false);
    }

    private function formatHours(float $hours): string
    {
        $h = fmod($hours + 24.0, 24.0);
        $totalMinutes = (int) round($h * 60.0);
        $hh = intdiv($totalMinutes, 60) % 24;
        $mm = $totalMinutes % 60;

        return sprintf('%02d:%02d:00', $hh, $mm);
    }
}
