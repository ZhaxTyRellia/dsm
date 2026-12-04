<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Kernel;
use App\Service\DateTimeService;
use App\Service\FileUploadService;
use App\Service\PrayerTimeService;
use App\Support\DisplaySlideConfig;
use App\Support\DisplayThemeCatalog;
use InvalidArgumentException;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use RuntimeException;
use Slim\Views\PhpRenderer;
use Throwable;

final class ControlController extends AbstractController
{
    private const DEFAULT_PRAYER_DURATIONS = [
        'subuh' => 25,
        'dzuhur' => 30,
        'ashar' => 30,
        'maghrib' => 35,
        'isya' => 30,
        'jumat' => 95,
    ];

    /** @var callable */
    private $shutdownRunner;

    public function __construct(
        Kernel $kernel,
        PhpRenderer $view,
        string $basePath,
        private readonly FileUploadService $fileUploadService,
        private readonly DateTimeService $dateTimeService,
        private readonly PrayerTimeService $prayerTimeService,
        ?callable $shutdownRunner = null
    ) {
        parent::__construct($kernel, $view, $basePath);
        $this->shutdownRunner = $shutdownRunner ?? static function (): void {
            system('shutdown -s -t 1');
        };
    }

    public function showIdentity(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $identities = $this->pdo()->query('SELECT * FROM identity')->fetchAll();

        return $this->renderAdmin(
            $request,
            $response,
            'control/identity.php',
            ['identities' => $identities],
            'Masjid Profile',
            'control-identity'
        );
    }

    public function updateIdentity(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $this->assertActivated($request);
        $pdo = $this->pdo();
        $row = $pdo->query('SELECT logo FROM identity LIMIT 1')->fetch();
        $oldLogo = $row !== false ? (string) ($row['logo'] ?? '') : '';

        $body = $this->body($request);
        $tittle = trim((string) ($body['tittle'] ?? ''));
        $name = (string) ($body['name'] ?? '');
        $marquee = (string) ($body['marquee'] ?? '');
        $logo = $oldLogo;

        if ($tittle === '') {
            $this->flash('error', 'Masjid name cannot be empty.');

            return $this->redirect($response, '/');
        }

        $files = $this->files($request);
        if (isset($files['logo']) && $files['logo']->getError() !== UPLOAD_ERR_NO_FILE) {
            try {
                $logo = $this->fileUploadService->moveUploadedImage(
                    $files['logo'],
                    FileUploadService::CATEGORY_IDENTITY,
                    'Profil_'
                );
            } catch (InvalidArgumentException|RuntimeException $e) {
                $this->flash('error', $e->getMessage());

                return $this->redirect($response, '/');
            }
        }

        try {
            $stmt = $pdo->prepare('UPDATE identity SET logo = ?, tittle = ?, name = ?, marquee = ?');
            $stmt->execute([$logo, $tittle, $name, $marquee]);

            if ($oldLogo !== '' && $logo !== $oldLogo) {
                $this->fileUploadService->deleteImage(FileUploadService::CATEGORY_IDENTITY, $oldLogo);
            }

            $this->flash('success', 'Masjid profile updated successfully.');
        } catch (Throwable) {
            if ($logo !== $oldLogo) {
                $this->fileUploadService->deleteImage(FileUploadService::CATEGORY_IDENTITY, $logo);
            }
            $this->flash('error', 'Unable to save masjid profile.');
        }

        return $this->redirect($response, '/');
    }

    public function showBackground(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $row = $this->pdo()->query('SELECT background, display_mode, slide_settings FROM identity WHERE id = 1 LIMIT 1')->fetch();
        $currentBackground = DisplayThemeCatalog::normalize($row !== false ? ($row['background'] ?? null) : null);
        $currentDisplayMode = strtolower(trim((string) ($row !== false ? ($row['display_mode'] ?? 'auto') : 'auto')));
        if (!in_array($currentDisplayMode, ['auto', 'portrait', 'landscape'], true)) {
            $currentDisplayMode = 'auto';
        }

        return $this->renderAdmin(
            $request,
            $response,
            'control/background.php',
            [
                'themes' => DisplayThemeCatalog::all(),
                'currentBackground' => $currentBackground,
                'currentDisplayMode' => $currentDisplayMode,
                'slideConfig' => DisplaySlideConfig::parse($row !== false ? ($row['slide_settings'] ?? null) : null),
                'slideDefinitions' => DisplaySlideConfig::definitions(),
            ],
            'Display Theme',
            'control-background'
        );
    }

    public function updateBackground(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $this->assertActivated($request);
        $body = $this->body($request);
        $bg = trim((string) ($body['background'] ?? ''));
        $mode = strtolower(trim((string) ($body['display_mode'] ?? 'auto')));
        $allowedModes = ['auto', 'portrait', 'landscape'];

        if (!DisplayThemeCatalog::isValidFile($bg)) {
            $this->flash('error', 'Please choose a valid display theme.');

            return $this->redirect($response, '/');
        }

        if (!in_array($mode, $allowedModes, true)) {
            $this->flash('error', 'Please choose a valid display orientation.');

            return $this->redirect($response, '/');
        }

        try {
            $stmt = $this->pdo()->prepare('UPDATE identity SET background = ?, display_mode = ? WHERE id = 1');
            $stmt->execute([$bg, $mode]);

            $this->flash('success', 'Display theme and orientation updated successfully.');
        } catch (Throwable) {
            $this->flash('error', 'Unable to save display theme.');
        }

        return $this->redirect($response, '/');
    }

    public function updateSlides(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $this->assertActivated($request);
        $body = $this->body($request);
        $rawSlides = isset($body['slides']) && is_array($body['slides']) ? $body['slides'] : [];

        try {
            $parsed = DisplaySlideConfig::fromFormInput($rawSlides);
            $encoded = (string) json_encode($parsed, JSON_UNESCAPED_UNICODE);

            $stmt = $this->pdo()->prepare('UPDATE identity SET slide_settings = ? WHERE id = 1');
            $stmt->execute([$encoded]);

            $this->flash('success', 'Slide rotation settings updated successfully.');
        } catch (InvalidArgumentException $e) {
            $this->flash('error', $e->getMessage());
        } catch (Throwable) {
            $this->flash('error', 'Unable to save slide rotation settings.');
        }

        return $this->redirect($response, '/');
    }

    public function reloadDisplay(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $this->assertActivated($request);

        try {
            $pdo = $this->pdo();
            $pdo->exec('UPDATE identity SET display_reload_token = COALESCE(display_reload_token, 0) + 1 WHERE id = 1');
            $newToken = (int) ($pdo->query('SELECT display_reload_token FROM identity WHERE id = 1 LIMIT 1')->fetchColumn() ?: 0);

            return $this->json($response, [
                'success' => true,
                'reload_token' => $newToken,
                'message' => 'Live display refresh signal sent.',
            ]);
        } catch (Throwable) {
            return $this->json($response, [
                'success' => false,
                'message' => 'Unable to send display refresh signal.',
            ], 500);
        }
    }

    public function showAudio(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $row = $this->pdo()->query('SELECT audio, audio_enabled FROM identity WHERE id = 1 LIMIT 1')->fetch();
        $audioEnabled = (int) ($row !== false ? ($row['audio_enabled'] ?? 0) : 0) === 1;
        $currentAudioPath = ltrim((string) ($row !== false ? ($row['audio'] ?? 'uploads/audio/audio.mp3') : 'uploads/audio/audio.mp3'), '/');

        return $this->renderAdmin(
            $request,
            $response,
            'control/audio.php',
            [
                'audioEnabled' => $audioEnabled,
                'currentAudioPath' => $currentAudioPath,
            ],
            'Background Music',
            'control-audio'
        );
    }

    public function toggleAudio(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $this->assertActivated($request);
        $body = $this->body($request);
        $enabled = ((string) ($body['audio_enabled'] ?? '0')) === '1' ? 1 : 0;

        try {
            $stmt = $this->pdo()->prepare('UPDATE identity SET audio_enabled = ? WHERE id = 1');
            $stmt->execute([$enabled]);

            return $this->json($response, [
                'success' => true,
                'audio_enabled' => $enabled === 1,
                'message' => $enabled === 1 ? 'Background music turned on.' : 'Background music turned off.',
            ]);
        } catch (Throwable) {
            return $this->json($response, [
                'success' => false,
                'message' => 'Unable to update background music status.',
            ], 500);
        }
    }

    public function updateAudio(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $this->assertActivated($request);
        $body = $this->body($request);
        $files = $this->files($request);
        $hasEnabledParam = array_key_exists('audio_enabled', $body);
        $enabledValue = $hasEnabledParam ? (((string) ($body['audio_enabled'] ?? '0')) === '1' ? 1 : 0) : null;

        $uploadedFile = $files['audio_file'] ?? null;
        $hasUploadedFile = $uploadedFile !== null && $uploadedFile->getError() !== UPLOAD_ERR_NO_FILE;

        if (!$hasUploadedFile) {
            if ($enabledValue !== null) {
                try {
                    $stmt = $this->pdo()->prepare('UPDATE identity SET audio_enabled = ? WHERE id = 1');
                    $stmt->execute([$enabledValue]);
                    $this->flash(
                        'success',
                        $enabledValue === 1 ? 'Background music turned on.' : 'Background music turned off.'
                    );
                } catch (Throwable) {
                    $this->flash('error', 'Unable to save background music settings.');
                }

                return $this->redirect($response, '/');
            }

            $this->flash('error', 'Please choose an audio file first.');

            return $this->redirect($response, '/');
        }

        if ($uploadedFile->getError() !== UPLOAD_ERR_OK) {
            $this->flash('error', 'Unable to upload the audio file.');

            return $this->redirect($response, '/');
        }

        $pdo = $this->pdo();
        $targetId = 1;

        $selectStmt = $pdo->prepare('SELECT audio FROM identity WHERE id = ? LIMIT 1');
        $selectStmt->execute([$targetId]);
        $row = $selectStmt->fetch();
        $oldAudio = $row !== false ? ($row['audio'] ?? null) : null;

        try {
            $filename = $this->fileUploadService->moveUploadedAudio($uploadedFile);
        } catch (RuntimeException $e) {
            $this->flash('error', $e->getMessage());

            return $this->redirect($response, '/');
        }

        $relativeDbPath = 'uploads/audio/' . $filename;

        try {
            if ($enabledValue !== null) {
                $updateStmt = $pdo->prepare('UPDATE identity SET audio = ?, audio_enabled = ? WHERE id = ?');
                $updateStmt->execute([$relativeDbPath, $enabledValue, $targetId]);
            } else {
                $updateStmt = $pdo->prepare('UPDATE identity SET audio = ? WHERE id = ?');
                $updateStmt->execute([$relativeDbPath, $targetId]);
            }

            if ($oldAudio !== null && $oldAudio !== '') {
                $this->fileUploadService->deleteAudio((string) $oldAudio);
            }

            $this->flash('success', 'Background music updated successfully.');
        } catch (Throwable) {
            $this->fileUploadService->deleteAudio($relativeDbPath);
            $this->flash('error', 'Unable to save background audio.');
        }

        return $this->redirect($response, '/');
    }

    public function showShalatTime(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $pdo = $this->pdo();
        $this->prayerTimeService->ensureColumns($pdo);
        $stmt = $pdo->prepare('SELECT * FROM shalattime WHERE id = ? LIMIT 1');
        $stmt->execute([1]);
        $row = $stmt->fetch() ?: [];

        $data = $this->prayerTimeService->resolveSchedule($row);

        return $this->renderAdmin(
            $request,
            $response,
            'control/shalattime.php',
            [
                'data' => $data,
                'prayerLocations' => $this->prayerTimeService->locations(),
            ],
            'Jadwal Waktu Shalat',
            'control-shalat'
        );
    }

    public function updateShalatTime(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $this->assertActivated($request);
        $body = $this->body($request);
        $pdo = $this->pdo();
        $this->prayerTimeService->ensureColumns($pdo);

        $locationCode = trim((string) ($body['location_code'] ?? PrayerTimeService::DEFAULT_LOCATION_CODE));
        $preset = $this->prayerTimeService->findLocation($locationCode);

        if ($preset !== null) {
            $locationName = $preset['name'];
            $latitude = $preset['lat'];
            $longitude = $preset['lon'];
            $tzOffset = $preset['tz'];
        } elseif ($locationCode === 'custom') {
            $latRaw = trim((string) ($body['latitude'] ?? ''));
            $lonRaw = trim((string) ($body['longitude'] ?? ''));
            $tzRaw = trim((string) ($body['timezone_offset'] ?? '7'));
            if (!is_numeric($latRaw) || !is_numeric($lonRaw) || !is_numeric($tzRaw)) {
                $this->flash('error', 'Please enter valid latitude, longitude, and timezone.');

                return $this->redirect($response, '/');
            }
            $latitude = (float) $latRaw;
            $longitude = (float) $lonRaw;
            $tzOffset = (float) $tzRaw;
            if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180 || $tzOffset < -12 || $tzOffset > 14) {
                $this->flash('error', 'Coordinates or timezone are out of valid range.');

                return $this->redirect($response, '/');
            }
            $customLabel = trim((string) ($body['location_name'] ?? ''));
            $locationName = $customLabel !== '' ? $customLabel : sprintf('Custom (%.4f, %.4f)', $latitude, $longitude);
        } else {
            $this->flash('error', 'Please select a valid prayer location.');

            return $this->redirect($response, '/');
        }

        $ihtiyatRaw = trim((string) ($body['ihtiyat'] ?? '2'));
        if (preg_match('/^-?\d+$/', $ihtiyatRaw) !== 1) {
            $this->flash('error', 'Ihtiyat correction must be an integer between -15 and 15 minutes.');

            return $this->redirect($response, '/');
        }
        $ihtiyat = (int) $ihtiyatRaw;
        if ($ihtiyat < -15 || $ihtiyat > 15) {
            $this->flash('error', 'Ihtiyat correction must be between -15 and 15 minutes.');

            return $this->redirect($response, '/');
        }

        $existingRow = $pdo->query('SELECT * FROM shalattime WHERE id = 1 LIMIT 1')->fetch();
        $durationsInput = isset($body['shalat_duration']) && is_array($body['shalat_duration'])
            ? $body['shalat_duration']
            : null;

        $durations = [];
        foreach (self::DEFAULT_PRAYER_DURATIONS as $slot => $defaultMin) {
            if ($durationsInput !== null && array_key_exists($slot, $durationsInput)) {
                $rawDur = trim((string) $durationsInput[$slot]);
                if (preg_match('/^\d+$/', $rawDur) !== 1) {
                    $this->flash('error', 'Reminder duration must be between 1 and 180 minutes.');

                    return $this->redirect($response, '/');
                }
                $parsedDur = (int) $rawDur;
                if ($parsedDur < 1 || $parsedDur > 180) {
                    $this->flash('error', 'Reminder duration must be between 1 and 180 minutes.');

                    return $this->redirect($response, '/');
                }
                $durations[$slot] = $parsedDur;
            } else {
                $existingVal = is_array($existingRow) ? (int) ($existingRow[$slot . '_duration'] ?? $defaultMin) : $defaultMin;
                $durations[$slot] = ($existingVal >= 1 && $existingVal <= 180) ? $existingVal : $defaultMin;
            }
        }

        try {
            if ($existingRow !== false) {
                $stmt = $pdo->prepare(
                    'UPDATE shalattime SET location_code = ?, location_name = ?, latitude = ?, longitude = ?, timezone_offset = ?, ihtiyat = ?, '
                    . 'subuh_duration = ?, dzuhur_duration = ?, ashar_duration = ?, maghrib_duration = ?, isya_duration = ?, jumat_duration = ? '
                    . 'WHERE id = ?'
                );
                $stmt->execute([
                    $locationCode,
                    $locationName,
                    $latitude,
                    $longitude,
                    $tzOffset,
                    $ihtiyat,
                    $durations['subuh'],
                    $durations['dzuhur'],
                    $durations['ashar'],
                    $durations['maghrib'],
                    $durations['isya'],
                    $durations['jumat'],
                    1,
                ]);
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO shalattime (id, location_code, location_name, latitude, longitude, timezone_offset, ihtiyat, '
                    . 'subuh_duration, dzuhur_duration, ashar_duration, maghrib_duration, isya_duration, jumat_duration) '
                    . 'VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    1,
                    $locationCode,
                    $locationName,
                    $latitude,
                    $longitude,
                    $tzOffset,
                    $ihtiyat,
                    $durations['subuh'],
                    $durations['dzuhur'],
                    $durations['ashar'],
                    $durations['maghrib'],
                    $durations['isya'],
                    $durations['jumat'],
                ]);
            }

            $this->flash('success', 'Prayer location and reminder durations updated.');
        } catch (Throwable) {
            $this->flash('error', 'Unable to save prayer location.');
        }

        return $this->redirect($response, '/');
    }

    public function triggerModalTest(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $this->assertActivated($request);
        $body = $this->body($request);

        $type = strtolower(trim((string) ($body['type'] ?? 'prayer')));
        if (!in_array($type, ['prayer', 'jumat'], true)) {
            return $this->json($response, [
                'success' => false,
                'message' => 'Invalid test display type.',
            ], 400);
        }

        $durationRaw = trim((string) ($body['duration'] ?? '10'));
        if (preg_match('/^\d+$/', $durationRaw) !== 1) {
            return $this->json($response, [
                'success' => false,
                'message' => 'Test duration must be between 3 and 60 seconds.',
            ], 400);
        }
        $durationSec = (int) $durationRaw;
        if ($durationSec < 3 || $durationSec > 60) {
            return $this->json($response, [
                'success' => false,
                'message' => 'Test duration must be between 3 and 60 seconds.',
            ], 400);
        }

        if ($type === 'jumat') {
            $label = "JUM'AT";
        } else {
            $prayerName = strtoupper(trim((string) ($body['prayer_name'] ?? 'DZUHUR')));
            $allowedPrayers = ['SUBUH', 'DZUHUR', 'ASHAR', 'MAGHRIB', 'ISYA'];
            $label = in_array($prayerName, $allowedPrayers, true) ? $prayerName : 'DZUHUR';
        }

        try {
            $pdo = $this->pdo();
            $rawPrev = (string) ($pdo->query('SELECT display_test_trigger FROM identity WHERE id = 1 LIMIT 1')->fetchColumn() ?: '');
            $prevData = json_decode($rawPrev, true);
            $prevToken = is_array($prevData) ? max(0, (int) ($prevData['token'] ?? 0)) : 0;
            $nextToken = $prevToken + 1;

            $payload = [
                'token' => $nextToken,
                'type' => $type,
                'label' => $label,
                'duration' => $durationSec,
            ];

            $stmt = $pdo->prepare('UPDATE identity SET display_test_trigger = ? WHERE id = 1');
            $stmt->execute([(string) json_encode($payload, JSON_UNESCAPED_UNICODE)]);

            $message = $type === 'jumat'
                ? "Friday banner test sent to live display for {$durationSec} seconds."
                : "Prayer reminder ({$label}) test sent to live display for {$durationSec} seconds.";

            return $this->json($response, [
                'success' => true,
                'trigger' => $payload,
                'message' => $message,
            ]);
        } catch (Throwable) {
            return $this->json($response, [
                'success' => false,
                'message' => 'Unable to send test signal to the live display.',
            ], 500);
        }
    }

    public function showKhotbahDay(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $this->assertActivated($request);
        $query = $request->getQueryParams();
        $id = isset($query['id']) ? (int) $query['id'] : 1;

        $pdo = $this->pdo();
        $stmt = $pdo->prepare('SELECT * FROM khotbah_view WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $khotbahView = $stmt->fetch();

        if ($khotbahView === false) {
            $khotbahView = [
                'id' => $id,
                'title' => '',
                'avatar' => 'default.png',
                'name' => '',
            ];
        }

        $speakers = $pdo->query("SELECT DISTINCT * FROM data_list WHERE identity != ''")->fetchAll();
        $fridays = $this->dateTimeService->upcomingFridays(8);

        return $this->renderAdmin(
            $request,
            $response,
            'control/khotbah_day.php',
            [
                'p' => $khotbahView,
                'speakers' => $speakers,
                'totalRows' => count($speakers),
                'fridays' => $fridays,
            ],
            'Banner Khotbah Jum\'at',
            'control-khotbah'
        );
    }

    public function updateKhotbahDay(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $this->assertActivated($request);
        $body = $this->body($request);
        $id = (int) ($body['id'] ?? 1);
        $name = trim((string) ($body['speaker'] ?? ''));
        $title = trim((string) ($body['title'] ?? ''));

        $pdo = $this->pdo();
        $selectStmt = $pdo->prepare('SELECT avatar FROM khotbah_view WHERE id = ? LIMIT 1');
        $selectStmt->execute([$id]);
        $row = $selectStmt->fetch();
        $oldAvatar = $row !== false ? (string) ($row['avatar'] ?? '') : '';
        $avatar = $oldAvatar;

        $files = $this->files($request);
        if (isset($files['avatar']) && $files['avatar']->getError() !== UPLOAD_ERR_NO_FILE) {
            try {
                $avatar = $this->fileUploadService->moveUploadedImage(
                    $files['avatar'],
                    FileUploadService::CATEGORY_KHOTBAH,
                    'Avatar_',
                    ['png', 'jpg', 'jpeg']
                );
            } catch (InvalidArgumentException|RuntimeException $e) {
                $this->flash('error', $e->getMessage());

                return $this->redirect($response, '/');
            }
        }

        try {
            if ($row !== false) {
                $updateStmt = $pdo->prepare('UPDATE khotbah_view SET name = ?, title = ?, avatar = ? WHERE id = ?');
                $updateStmt->execute([$name, $title, $avatar, $id]);
            } else {
                $saveAvatar = $avatar !== '' ? $avatar : 'default.png';
                $insertStmt = $pdo->prepare('INSERT INTO khotbah_view (id, name, title, avatar) VALUES (?, ?, ?, ?)');
                $insertStmt->execute([$id, $name, $title, $saveAvatar]);
            }

            if ($oldAvatar !== '' && $avatar !== $oldAvatar) {
                $this->fileUploadService->deleteImage(FileUploadService::CATEGORY_KHOTBAH, $oldAvatar);
            }

            $this->flash('success', 'Banner Khotbah Jum\'at updated successfully.');
        } catch (Throwable) {
            if ($avatar !== $oldAvatar) {
                $this->fileUploadService->deleteImage(FileUploadService::CATEGORY_KHOTBAH, $avatar);
            }
            $this->flash('error', 'Unable to update Banner Khotbah Jum\'at.');
        }

        return $this->redirect($response, '/');
    }

    public function showInformation(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $activateKey = (string) ($this->pdo()->query('SELECT activate_key FROM identity WHERE id = 1 LIMIT 1')->fetchColumn() ?: '');

        return $this->renderAdmin(
            $request,
            $response,
            'control/information.php',
            [
                'systemInfo' => [
                    'isActivated' => $this->kernel->isActivated(),
                    'deviceId' => $this->kernel->getDeviceId(),
                    'activateKey' => $activateKey,
                    'appName' => 'Masjid Display',
                    'developer' => 'Zhax Ty Rellia',
                    'brand' => 'Gautavaris DigiSoft HUB',
                    'website' => 'https://gautavaris.web.id/',
                ],
            ],
            'Information',
            'control-information'
        );
    }

    public function showGuide(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return $this->renderAdmin(
            $request,
            $response,
            'control/guide.php',
            [],
            'Buku Panduan',
            'guide'
        );
    }

    public function updatePassword(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $this->assertActivated($request);
        $body = $this->body($request);

        $currentPassword = (string) ($body['current_password'] ?? '');
        $newPassword = (string) ($body['new_password'] ?? '');
        $confirmPassword = (string) ($body['confirm_password'] ?? '');

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            $this->flash('error', 'Please fill in all password fields.');

            return $this->redirect($response, '/');
        }

        if (strlen($newPassword) < 6) {
            $this->flash('error', 'New password must be at least 6 characters.');

            return $this->redirect($response, '/');
        }

        if ($newPassword !== $confirmPassword) {
            $this->flash('error', 'New password and confirmation do not match.');

            return $this->redirect($response, '/');
        }

        $pdo = $this->pdo();
        $sessionUser = trim((string) ($_SESSION['username'] ?? ''));
        if ($sessionUser !== '') {
            $stmt = $pdo->prepare('SELECT id, username, password FROM user WHERE username = ? LIMIT 1');
            $stmt->execute([$sessionUser]);
            $userRow = $stmt->fetch();
        } else {
            $userRow = $pdo->query('SELECT id, username, password FROM user ORDER BY id ASC LIMIT 1')->fetch();
        }

        if ($userRow === false) {
            $this->flash('error', 'Account record not found.');

            return $this->redirect($response, '/');
        }

        $storedPassword = (string) ($userRow['password'] ?? '');
        if (!password_verify($currentPassword, $storedPassword) && !hash_equals($storedPassword, $currentPassword)) {
            $this->flash('error', 'Current password is incorrect.');

            return $this->redirect($response, '/');
        }

        try {
            $updateStmt = $pdo->prepare('UPDATE user SET password = ? WHERE id = ?');
            $updateStmt->execute([
                password_hash($newPassword, PASSWORD_DEFAULT),
                (int) $userRow['id'],
            ]);

            $this->flash('success', 'Password updated successfully.');
        } catch (Throwable) {
            $this->flash('error', 'Unable to update password.');
        }

        return $this->redirect($response, '/');
    }

    public function unbindActivationKey(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $this->assertActivated($request);
        try {
            $this->kernel->deactivate();
            $this->flash('success', 'Activation key unbound from this device.');
        } catch (Throwable) {
            $this->flash('error', 'Unable to unbind activation key.');
        }

        return $this->redirect($response, '/');
    }

    public function factoryReset(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $this->assertActivated($request);
        try {
            $this->kernel->factoryReset($this->fileUploadService, false);
            $this->flash('success', 'All settings have been restored to their defaults.');
        } catch (Throwable) {
            $this->flash('error', 'Unable to restore default settings.');
        }

        return $this->redirect($response, '/');
    }

    public function shutdown(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $this->assertActivated($request);
        ($this->shutdownRunner)();

        return $this->text($response, 'Shutting down computer.', 200);
    }
}
