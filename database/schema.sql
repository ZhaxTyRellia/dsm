-- DSM schema. Applied on every boot (IF NOT EXISTS); safe to re-run.

CREATE TABLE IF NOT EXISTS user (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS identity (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    logo TEXT NOT NULL DEFAULT 'default.png',
    tittle TEXT NOT NULL DEFAULT '',
    name TEXT NOT NULL DEFAULT '',
    background TEXT NOT NULL DEFAULT 'emerald-gold.svg',
    display_mode TEXT NOT NULL DEFAULT 'auto',
    audio TEXT NOT NULL DEFAULT 'uploads/audio/audio.mp3',
    audio_enabled INTEGER NOT NULL DEFAULT 0,
    marquee TEXT NOT NULL DEFAULT '',
    slide_settings TEXT NOT NULL DEFAULT '',
    display_reload_token INTEGER NOT NULL DEFAULT 0,
    display_test_trigger TEXT NOT NULL DEFAULT '',
    activate_key TEXT NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS data_money (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    opening_date TEXT,
    period_start TEXT,
    report_date TEXT,
    opening_umat REAL,
    opening_masjid REAL,
    opening_total REAL,
    income_umat REAL,
    income_masjid REAL,
    income_total REAL,
    position_date TEXT,
    position_umat REAL,
    position_masjid REAL,
    position_total REAL,
    expense_date TEXT,
    expense_umat REAL,
    expense_masjid REAL,
    expense_total REAL,
    closing_date TEXT,
    closing_umat REAL,
    closing_masjid REAL,
    closing_total REAL,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS data_rawatib (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    data_shalat TEXT NOT NULL,
    hari TEXT NOT NULL,
    name TEXT NOT NULL,
    profile TEXT
);

CREATE TABLE IF NOT EXISTS monthly_planner (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_desc INTEGER NOT NULL DEFAULT 0,
    `desc` TEXT NOT NULL DEFAULT '',
    `time` TEXT NOT NULL DEFAULT '',
    speaker TEXT NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS data_list (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    moon TEXT NOT NULL DEFAULT '',
    `date` TEXT NOT NULL DEFAULT '',
    identity TEXT NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS staff (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tier TEXT NOT NULL DEFAULT '',
    id_no INTEGER NOT NULL DEFAULT 99,
    identity TEXT NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS banner (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    active_slides INTEGER NOT NULL DEFAULT 1,
    pict1 TEXT DEFAULT 'default.png',
    pict2 TEXT DEFAULT 'default.png',
    pict3 TEXT DEFAULT 'default.png',
    pict4 TEXT DEFAULT 'default.png',
    pict5 TEXT DEFAULT 'default.png',
    pict6 TEXT DEFAULT 'default.png',
    pict7 TEXT DEFAULT 'default.png',
    pict8 TEXT DEFAULT 'default.png',
    pict9 TEXT DEFAULT 'default.png'
);

CREATE TABLE IF NOT EXISTS shalattime (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    location_code TEXT NOT NULL DEFAULT 'jakarta',
    location_name TEXT NOT NULL DEFAULT 'DKI Jakarta (WIB)',
    latitude REAL NOT NULL DEFAULT -6.2088,
    longitude REAL NOT NULL DEFAULT 106.8456,
    timezone_offset REAL NOT NULL DEFAULT 7,
    ihtiyat INTEGER NOT NULL DEFAULT 2,
    subuh_duration INTEGER NOT NULL DEFAULT 25,
    dzuhur_duration INTEGER NOT NULL DEFAULT 30,
    ashar_duration INTEGER NOT NULL DEFAULT 30,
    maghrib_duration INTEGER NOT NULL DEFAULT 35,
    isya_duration INTEGER NOT NULL DEFAULT 30,
    jumat_duration INTEGER NOT NULL DEFAULT 95
);

CREATE TABLE IF NOT EXISTS khotbah_view (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL DEFAULT '',
    avatar TEXT NOT NULL DEFAULT 'default.png',
    name TEXT NOT NULL DEFAULT ''
);

DROP TABLE IF EXISTS youtube;
DROP TABLE IF EXISTS schema_migrations;
