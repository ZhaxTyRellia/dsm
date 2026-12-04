# DSM - Digital Signage Masjid

    bin/                 CLI scripts (factory reset)
    config/              settings, DI container, routes, middleware
    database/schema.sql  SQLite schema (applied on boot with IF NOT EXISTS)
    public/              web root (index.php, assets, uploads)
    src/                 Controller, Core, Middleware, Service, Support
    storage/database/    SQLite file (not versioned)
    templates/           PHP views
    tools/               optional live-stream proxy (python index.py, port 8787)
