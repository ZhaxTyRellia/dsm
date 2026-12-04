# DSM - Digital Signage Masjid

    bin/                 CLI scripts (factory reset)
    config/              settings, DI container, routes, middleware
    database/migrations/ versioned schema changes (run automatically, once each)
    public/              web root (index.php, assets, uploads)
    src/                 Controller, Core, Database, Middleware, Service, Support
    storage/database/    SQLite file (not versioned)
    templates/           PHP views
    tools/makkah-live/   optional live-stream proxy (python index.py, port 8787)

New schema change: add `database/migrations/00N_name.php` returning `function (PDO $pdo)`.