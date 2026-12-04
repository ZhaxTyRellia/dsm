<?php
$isEmbedded = !empty($embeddedSection);
$shalatRow = $shalatTimeData ?? $data ?? [];
$locations = $prayerLocations ?? (new \App\Service\PrayerTimeService())->locations();

$selectedCode = (string) ($shalatRow['location_code'] ?? \App\Service\PrayerTimeService::DEFAULT_LOCATION_CODE);
$isCustom = $selectedCode === 'custom' || !isset($locations[$selectedCode]);
if ($isCustom && $selectedCode !== 'custom') {
    $selectedCode = \App\Service\PrayerTimeService::DEFAULT_LOCATION_CODE;
    $isCustom = false;
}

$latVal = (string) ($shalatRow['latitude'] ?? -6.2088);
$lonVal = (string) ($shalatRow['longitude'] ?? 106.8456);
$tzVal = (string) ($shalatRow['timezone_offset'] ?? 7);
$ihtiyatVal = (int) ($shalatRow['ihtiyat'] ?? 2);
$locationNameVal = (string) ($shalatRow['location_name'] ?? 'DKI Jakarta (WIB)');

$prayerSlots = [
    'subuh' => 'Subuh',
    'dzuhur' => 'Dzuhur',
    'jumat' => "Jum'at",
    'ashar' => 'Ashar',
    'maghrib' => 'Maghrib',
    'isya' => 'Isya',
];

$defaultDurations = [
    'subuh' => 25,
    'dzuhur' => 30,
    'jumat' => 95,
    'ashar' => 30,
    'maghrib' => 35,
    'isya' => 30,
];
?>
<?php if (!$isEmbedded): ?><div class="control-wrap"><?php endif; ?>
    <div class="section-card">
        <div class="card-header">
            <div class="card-header-left">
                <div class="card-badge-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div>
                    <h2 class="card-title">Jadwal Waktu Shalat Otomatis</h2>
                    <p class="card-subtitle">Calculated daily using Kemenag RI astronomical method (offline &amp; permanent)</p>
                </div>
            </div>
            <?php if (!$isEmbedded): ?>
                <a href="" class="btn btn-outline btn-sm">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    <span>Back to Overview</span>
                </a>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <form action="control/shalat-time" method="POST">
                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:14px; margin-bottom:16px;">
                    <div class="form-group">
                        <label class="form-label" for="prayer_location_code">Lokasi Masjid (Kota / Kabupaten)</label>
                        <select id="prayer_location_code" name="location_code" class="form-control">
                            <?php foreach ($locations as $locCode => $locInfo): ?>
                                <option value="<?= $e($locCode) ?>" <?= $selectedCode === $locCode ? 'selected' : '' ?>>
                                    <?= $e($locInfo['name']) ?>
                                </option>
                            <?php endforeach; ?>
                            <option value="custom" <?= $isCustom ? 'selected' : '' ?>>Koordinat Kustom (Latitude / Longitude)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="prayer_ihtiyat">Koreksi / Ihtiyat (Menit)</label>
                        <input type="number" id="prayer_ihtiyat" name="ihtiyat" class="form-control"
                            min="-15" max="15" step="1" value="<?= (int) $ihtiyatVal ?>">
                    </div>
                </div>

                <div id="customLocationFields" style="display:<?= $isCustom ? 'grid' : 'none' ?>; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:14px; margin-bottom:16px; padding:14px; border-radius:12px; background:rgba(15, 23, 42, 0.04);">
                    <div class="form-group">
                        <label class="form-label" for="custom_loc_name">Nama Lokasi</label>
                        <input type="text" id="custom_loc_name" name="location_name" class="form-control" value="<?= $e($locationNameVal) ?>" placeholder="Contoh: Masjid Al-Ikhlas">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="custom_lat">Latitude</label>
                        <input type="number" id="custom_lat" name="latitude" class="form-control" step="0.0001" min="-90" max="90" value="<?= $e($latVal) ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="custom_lon">Longitude</label>
                        <input type="number" id="custom_lon" name="longitude" class="form-control" step="0.0001" min="-180" max="180" value="<?= $e($lonVal) ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="custom_tz">Zona Waktu</label>
                        <select id="custom_tz" name="timezone_offset" class="form-control">
                            <option value="7" <?= (float) $tzVal === 7.0 ? 'selected' : '' ?>>WIB (UTC+7)</option>
                            <option value="8" <?= (float) $tzVal === 8.0 ? 'selected' : '' ?>>WITA (UTC+8)</option>
                            <option value="9" <?= (float) $tzVal === 9.0 ? 'selected' : '' ?>>WIT (UTC+9)</option>
                        </select>
                    </div>
                </div>

                <div class="shalat-grid">
                    <?php foreach ($prayerSlots as $slotKey => $slotLabel): ?>
                        <?php
                        $computedTime = substr((string) ($shalatRow[$slotKey] ?? '--:--'), 0, 5);
                        $durVal = (int) ($shalatRow[$slotKey . '_duration'] ?? $defaultDurations[$slotKey]);
                        if ($durVal < 1 || $durVal > 180) {
                            $durVal = $defaultDurations[$slotKey];
                        }
                        ?>
                        <div class="shalat-item">
                            <label class="form-label"><?= $e($slotLabel) ?></label>
                            <div style="font-size:26px; font-weight:800; letter-spacing:0.04em; padding:8px 0; font-variant-numeric:tabular-nums;">
                                <?= $e($computedTime) ?>
                            </div>
                            <div class="shalat-duration-row">
                                <label class="shalat-duration-label" for="dur_<?= $e($slotKey) ?>">Reminder Duration</label>
                                <div class="shalat-duration-field">
                                    <input type="number"
                                        id="dur_<?= $e($slotKey) ?>"
                                        name="shalat_duration[<?= $e($slotKey) ?>]"
                                        class="form-control shalat-duration-input"
                                        min="1"
                                        max="180"
                                        step="1"
                                        required
                                        value="<?= (int) $durVal ?>">
                                    <span class="shalat-duration-unit">min</span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div style="display:flex; justify-content:flex-end; gap:10px;">
                    <?php if (!$isEmbedded): ?>
                        <a href="" class="btn btn-outline">Cancel</a>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        <span>Save Location &amp; Durations</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function() {
            var locSelect = document.getElementById('prayer_location_code');
            var customBox = document.getElementById('customLocationFields');
            if (!locSelect || !customBox) return;
            locSelect.addEventListener('change', function() {
                customBox.style.display = locSelect.value === 'custom' ? 'grid' : 'none';
            });
        })();
    </script>

    <div class="section-card">
        <div class="card-header">
            <div class="card-header-left">
                <div class="card-badge-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                </div>
                <div>
                    <h2 class="card-title">Test Reminder on Display</h2>
                    <p class="card-subtitle">Show the prayer reminder or Friday sermon banner on the live display for a few seconds</p>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="test-modal-bar">
                <div class="test-modal-controls">
                    <div class="form-group">
                        <label class="form-label" for="testPrayerNameSelect">Prayer Label (Regular Test)</label>
                        <select id="testPrayerNameSelect" class="form-control">
                            <option value="SUBUH">Subuh</option>
                            <option value="DZUHUR" selected>Dzuhur</option>
                            <option value="ASHAR">Ashar</option>
                            <option value="MAGHRIB">Maghrib</option>
                            <option value="ISYA">Isya</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="testModalDurationSelect">Test Duration</label>
                        <select id="testModalDurationSelect" class="form-control">
                            <option value="5">5 seconds</option>
                            <option value="10" selected>10 seconds</option>
                            <option value="15">15 seconds</option>
                            <option value="30">30 seconds</option>
                        </select>
                    </div>
                </div>
                <div class="test-modal-actions">
                    <button type="button"
                        class="btn btn-primary"
                        data-test-modal-type="prayer"
                        data-prayer-select="testPrayerNameSelect"
                        data-duration-select="testModalDurationSelect">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                        <span>Test Prayer Reminder</span>
                    </button>
                    <button type="button"
                        class="btn btn-gold"
                        data-test-modal-type="jumat"
                        data-duration-select="testModalDurationSelect">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                        <span>Test Khotbah Jum'at Banner</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
<?php if (!$isEmbedded): ?></div><?php endif; ?>
