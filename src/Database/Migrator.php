<?php

declare(strict_types=1);

namespace App\Database;

use PDO;
use RuntimeException;
use Throwable;

/**
 * Minimal versioned migration runner for SQLite.
 *
 * Each file in the migrations directory (database/migrations/NNN_name.php) returns
 * a callable `function (PDO $pdo): ?array`. Files run once, in filename order, each
 * inside its own transaction, and are recorded in the `schema_migrations` table.
 * A migration may return an associative array; all returned arrays are merged and
 * handed back to the caller (e.g. data carried over from a legacy table).
 */
final class Migrator
{
    public function __construct(private readonly string $migrationsDir)
    {
    }

    /**
     * @return array<string, mixed> merged context returned by migrations that ran now
     */
    public function migrate(PDO $pdo): array
    {
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS schema_migrations (
                version TEXT PRIMARY KEY,
                applied_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
            )'
        );

        $applied = $pdo->query('SELECT version FROM schema_migrations')->fetchAll(PDO::FETCH_COLUMN);
        $applied = array_flip(array_map('strval', $applied));

        $files = glob(rtrim($this->migrationsDir, '/\\') . DIRECTORY_SEPARATOR . '*.php') ?: [];
        sort($files, SORT_STRING);

        $context = [];
        foreach ($files as $file) {
            $version = basename($file, '.php');
            if (isset($applied[$version])) {
                continue;
            }

            $migration = require $file;
            if (!is_callable($migration)) {
                throw new RuntimeException("Migration {$version} must return a callable.");
            }

            $pdo->beginTransaction();
            try {
                $result = $migration($pdo);
                $pdo->prepare('INSERT INTO schema_migrations (version) VALUES (?)')->execute([$version]);
                $pdo->commit();
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw new RuntimeException("Migration {$version} failed: " . $e->getMessage(), 0, $e);
            }

            if (is_array($result)) {
                $context = array_merge($context, $result);
            }
        }

        return $context;
    }
}
