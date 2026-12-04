<?php

declare(strict_types=1);

use App\Support\DisplaySlideConfig;
use App\Support\DisplayThemeCatalog;

/**
 * One-time data clean-up for rows written by older versions.
 */
return static function (PDO $pdo): void {
    $identity = $pdo->query('SELECT background, slide_settings FROM identity WHERE id = 1 LIMIT 1')->fetch();
    if ($identity !== false) {
        $background = (string) ($identity['background'] ?? '');
        if (!DisplayThemeCatalog::isValidFile($background)) {
            $pdo->prepare('UPDATE identity SET background = ? WHERE id = 1')
                ->execute([DisplayThemeCatalog::normalize($background)]);
        }
        if (trim((string) ($identity['slide_settings'] ?? '')) === '') {
            $pdo->prepare('UPDATE identity SET slide_settings = ? WHERE id = 1')
                ->execute([DisplaySlideConfig::defaultJson()]);
        }
    }

    $pdo->exec(
        "UPDATE shalattime
         SET subuh = '04:06:00', dzuhur = '11:43:00', ashar = '15:06:00',
             maghrib = '17:56:00', isya = '19:10:00', jumat = '11:43:00'
         WHERE id = 1
           AND subuh = '04:30:00' AND dzuhur = '12:00:00' AND ashar = '15:15:00'
           AND maghrib = '18:00:00' AND isya = '19:15:00' AND jumat = '12:00:00'"
    );
};
