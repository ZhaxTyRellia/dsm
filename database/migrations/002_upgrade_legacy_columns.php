<?php

declare(strict_types=1);

/**
 * Brings databases created by older versions up to date:
 * adds missing columns and folds the legacy `system_meta` table into identity.
 *
 * @return array{legacy_activate_key?: string}
 */
return static function (PDO $pdo): array {
    $addMissing = static function (string $table, array $columns) use ($pdo): void {
        $existing = [];
        foreach ($pdo->query("PRAGMA table_info({$table})")->fetchAll() as $col) {
            $existing[(string) $col['name']] = true;
        }
        foreach ($columns as $name => $definition) {
            if (!isset($existing[$name])) {
                $pdo->exec("ALTER TABLE {$table} ADD COLUMN {$name} {$definition}");
            }
        }
    };

    $addMissing('identity', [
        'activate_key' => "TEXT NOT NULL DEFAULT ''",
        'display_mode' => "TEXT NOT NULL DEFAULT 'auto'",
        'audio_enabled' => 'INTEGER NOT NULL DEFAULT 0',
        'slide_settings' => "TEXT NOT NULL DEFAULT ''",
        'display_reload_token' => 'INTEGER NOT NULL DEFAULT 0',
        'display_test_trigger' => "TEXT NOT NULL DEFAULT ''",
    ]);

    $addMissing('shalattime', [
        'subuh_duration' => 'INTEGER NOT NULL DEFAULT 25',
        'dzuhur_duration' => 'INTEGER NOT NULL DEFAULT 30',
        'ashar_duration' => 'INTEGER NOT NULL DEFAULT 30',
        'maghrib_duration' => 'INTEGER NOT NULL DEFAULT 35',
        'isya_duration' => 'INTEGER NOT NULL DEFAULT 30',
        'jumat_duration' => 'INTEGER NOT NULL DEFAULT 95',
    ]);

    $context = [];
    $hasLegacyMeta = (int) $pdo->query(
        "SELECT COUNT(*) FROM sqlite_master WHERE type = 'table' AND name = 'system_meta'"
    )->fetchColumn() > 0;

    if ($hasLegacyMeta) {
        $legacyKey = $pdo->query("SELECT meta_value FROM system_meta WHERE meta_key = 'activate_key' LIMIT 1")->fetchColumn();
        if (is_string($legacyKey) && trim($legacyKey) !== '') {
            $legacyKey = trim($legacyKey);
            $hasIdentity = (int) $pdo->query('SELECT COUNT(*) FROM identity WHERE id = 1')->fetchColumn() > 0;
            if ($hasIdentity) {
                $pdo->prepare(
                    "UPDATE identity SET activate_key = ? WHERE id = 1 AND (activate_key IS NULL OR activate_key = '')"
                )->execute([$legacyKey]);
            } else {
                $context['legacy_activate_key'] = $legacyKey;
            }
        }
        $pdo->exec('DROP TABLE IF EXISTS system_meta');
    }

    return $context;
};
