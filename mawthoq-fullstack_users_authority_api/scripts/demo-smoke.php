<?php

declare(strict_types=1);

/**
 * Live smoke test of the Mawthoq API and web portal.
 *
 * Runs against a running server (php artisan serve) with the DemoSeeder data.
 * It creates its own throwaway accounts and devices, so it can be repeated
 * without destroying the demo story. Usage:
 *
 *     php scripts/demo-smoke.php
 */

$BASE = rtrim(getenv('MAWTHOQ_BASE') ?: 'http://127.0.0.1:8000', '/');
$JAR = tempnam(sys_get_temp_dir(), 'mawthoq-cookies-');

// The authority account has no default password; pass it through the same
// variable DatabaseSeeder reads, e.g.
// MAWTHOQ_ADMIN_PASSWORD='...' php scripts/demo-smoke.php
$ADMIN_EMAIL = (string) (getenv('MAWTHOQ_ADMIN_EMAIL') ?: 'admin@mawthoq.local');
$ADMIN_PASSWORD = (string) (getenv('MAWTHOQ_ADMIN_PASSWORD') ?: '');

if ($ADMIN_PASSWORD === '') {
    fwrite(STDERR, "MAWTHOQ_ADMIN_PASSWORD is required for the authority login checks.\n");
    exit(2);
}

$pass = 0;
$fail = 0;
$failed = [];

function http(
    string $method,
    string $path,
    $body = null,
    ?string $token = null,
    bool $form = false,
    bool $multipart = false,
    bool $acceptJson = true,
    bool $follow = false
): array {
    global $BASE, $JAR;

    $ch = curl_init($BASE.$path);
    $headers = [$acceptJson ? 'Accept: application/json' : 'Accept: text/html'];

    if ($token !== null) {
        $headers[] = 'Authorization: Bearer '.$token;
    }

    $options = [
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_COOKIEJAR => $JAR,
        CURLOPT_COOKIEFILE => $JAR,
        CURLOPT_FOLLOWLOCATION => $follow,
    ];

    if ($multipart) {
        $options[CURLOPT_POSTFIELDS] = $body;
    } elseif ($body !== null && $form) {
        $headers[] = 'Content-Type: application/x-www-form-urlencoded';
        $options[CURLOPT_POSTFIELDS] = http_build_query($body);
    } elseif ($body !== null) {
        $headers[] = 'Content-Type: application/json';
        $options[CURLOPT_POSTFIELDS] = json_encode($body, JSON_UNESCAPED_UNICODE);
    }

    $options[CURLOPT_HTTPHEADER] = $headers;
    curl_setopt_array($ch, $options);

    // The public IMEI lookup is rate limited on purpose; wait it out instead of
    // reporting a false failure.
    $attempts = 0;

    do {
        $raw = (string) curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $headerSize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $head = substr($raw, 0, $headerSize);

        if ($code === 429 && $attempts < 2) {
            $attempts++;
            $wait = 2;

            if (preg_match('/^Retry-After:\s*(\d+)/mi', $head, $m) === 1) {
                $wait = max(1, (int) $m[1]) + 1;
            }

            echo "      (throttled, waiting {$wait}s)\n";
            sleep(min(70, $wait));

            continue;
        }

        break;
    } while (true);

    curl_close($ch);

    $bodyRaw = substr($raw, $headerSize);
    $json = json_decode($bodyRaw, true);
    $location = null;

    if (preg_match('/^Location:\s*(.+)$/mi', $head, $m) === 1) {
        $location = trim($m[1]);
    }

    return [
        'code' => $code,
        'json' => is_array($json) ? $json : null,
        'raw' => $bodyRaw,
        'location' => $location,
    ];
}

function check(string $name, bool $ok, string $detail = ''): void
{
    global $pass, $fail, $failed;

    if ($ok) {
        $pass++;
        echo "PASS  {$name}\n";

        return;
    }

    $fail++;
    $failed[] = $name.($detail !== '' ? ' ['.$detail.']' : '');
    echo "FAIL  {$name}".($detail !== '' ? '  -> '.$detail : '')."\n";
}

function imei(string $base14): string
{
    $sum = 0;
    $double = true;

    for ($i = 13; $i >= 0; $i--) {
        $digit = (int) $base14[$i];

        if ($double) {
            $digit *= 2;

            if ($digit > 9) {
                $digit -= 9;
            }
        }

        $sum += $digit;
        $double = ! $double;
    }

    return $base14.((10 - ($sum % 10)) % 10);
}

function webToken(string $path): string
{
    $page = http('GET', $path, null, null, false, false, false);

    if (preg_match('/name="_token"\s+value="([^"]+)"/', $page['raw'], $m) === 1) {
        return $m[1];
    }

    return '';
}

/**
 * The smoke test runs against the local app. Since it cannot read a real
 * mailbox, it replaces the newest local challenge hash with a known code and
 * then exercises the real /login/verify and /api/login/verify endpoints.
 * Remote runs need a real code and are intentionally not automated here.
 */
function bootLocalApp(): bool
{
    global $BASE;

    $host = parse_url($BASE, PHP_URL_HOST);

    if (! in_array($host, ['127.0.0.1', 'localhost'], true)) {
        return false;
    }

    static $booted = false;

    if ($booted) {
        return true;
    }

    require_once __DIR__.'/../vendor/autoload.php';
    $app = require __DIR__.'/../bootstrap/app.php';
    $app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    $booted = true;

    return true;
}

function localCodeForChallenge(int $challengeId): ?string
{
    if (! bootLocalApp()) {
        return null;
    }

    $challenge = \App\Models\VerificationCode::query()->find($challengeId);

    if ($challenge === null) {
        return null;
    }

    $code = '246810';
    $challenge->forceFill(['code_hash' => \Illuminate\Support\Facades\Hash::make($code)])->save();

    return $code;
}

function localCodeForEmail(string $email): ?string
{
    if (! bootLocalApp()) {
        return null;
    }

    $user = \App\Models\User::query()->where('email', $email)->first();
    $challenge = $user?->getKey() === null ? null : \App\Models\VerificationCode::query()
        ->where('user_id', $user->getKey())
        ->where('purpose', \App\Models\VerificationCode::PURPOSE_LOGIN)
        ->whereNull('consumed_at')
        ->latest('id')
        ->first();

    return $challenge === null ? null : localCodeForChallenge((int) $challenge->getKey());
}

function apiLogin(string $email, string $password): array
{
    $login = http('POST', '/api/login', ['email' => $email, 'password' => $password]);

    return [
        'login' => $login,
        'token' => (string) ($login['json']['data']['token'] ?? ''),
    ];
}

function webLogin(string $email, string $password): array
{
    $token = webToken('/login');
    $login = http('POST', '/login', [
        '_token' => $token,
        'email' => $email,
        'password' => $password,
    ], null, true, false, false);

    return ['login' => $login];
}

echo "Target: {$BASE}\n";
echo str_repeat('-', 72)."\n";

// ---------------------------------------------------------------- public area

$cleanImei = '356938035643809';   // iPhone 15 Pro, صالح
$stolenImei = '359876543210983';  // Poco X6, بلاغ سرقة نشط
$pendingImei = '493333333333333'; // Oppo Reno 11, بيع معلق

$r = http('POST', '/api/check-imei', ['imei' => $cleanImei]);
check('public lookup: clean device', $r['code'] === 200 && ($r['json']['data']['status'] ?? '') === 'clean', 'status '.$r['code']);
check('public lookup: masked owner name', isset($r['json']['data']['owner_name']) && str_contains((string) $r['json']['data']['owner_name'], '*'));
check('public lookup: identity not exposed', ! str_contains($r['raw'], '1077777777'));

$r = http('POST', '/api/check-imei', ['imei' => $stolenImei]);
check('public lookup: stolen device', $r['code'] === 200 && ($r['json']['data']['status'] ?? '') === 'stolen');
check('public lookup: stolen hides owner', array_key_exists('owner_name', $r['json']['data'] ?? []) && $r['json']['data']['owner_name'] === null);

$r = http('POST', '/api/check-imei', ['imei' => $pendingImei]);
check('public lookup: pending transfer', $r['code'] === 200 && ($r['json']['data']['status'] ?? '') === 'pending_transfer');

$r = http('POST', '/api/check-imei', ['imei' => imei('35222222222299')]);
check('public lookup: unregistered device', $r['code'] === 200 && ($r['json']['data']['status'] ?? '') === 'unregistered');

$r = http('POST', '/api/check-imei', ['imei' => '123']);
check('public lookup: invalid IMEI rejected', $r['code'] === 422 && isset($r['json']['errors']['imei']));

$r = http('GET', '/');
check('web home renders', $r['code'] === 200 && str_contains($r['raw'], 'فحص IMEI'));

// ------------------------------------------------------------- web anonymous

$r = http('GET', '/dashboard', null, null, false, false, false);
check('web dashboard needs a session', $r['code'] === 302 && str_contains((string) $r['location'], '/login'));

$token = webToken('/');
$r = http('POST', '/check-imei', ['_token' => $token, 'imei' => $cleanImei], null, true, false, false);
$r = http('GET', '/', null, null, false, false, false);
check('web IMEI check shows a clean record', str_contains($r['raw'], 'سجل نظيف'));

// ------------------------------------------------------------------- API auth

$auth = apiLogin('saleh@mawthoq.local', 'Demo!12345');
$salehToken = $auth['token'];
check('existing user logs in directly', $auth['login']['code'] === 200 && $salehToken !== '', 'status '.$auth['login']['code']);

$r = http('POST', '/api/login', ['email' => 'saleh@mawthoq.local', 'password' => 'wrong-password']);
check('login rejects a bad password', $r['code'] === 401);

$r = http('GET', '/api/devices', null, null);
check('guest cannot list devices', $r['code'] === 401);

$r = http('GET', '/api/profile', null, $salehToken);
check('profile returns the seller', $r['code'] === 200 && ($r['json']['data']['email'] ?? '') === 'saleh@mawthoq.local');

$r = http('GET', '/api/devices', null, $salehToken);
$sellerDevices = $r['json']['data'] ?? [];
check('seller device list', $r['code'] === 200 && count($sellerDevices) >= 3, count($sellerDevices).' devices');

$r = http('GET', '/api/devices/1/history', null, $salehToken);
check('owner reads ownership history', $r['code'] === 200 && count($r['json']['data'] ?? []) >= 1);

$r = http('GET', '/api/transactions', null, $salehToken);
check('seller transaction list', $r['code'] === 200 && count($r['json']['data'] ?? []) >= 1);

$r = http('GET', '/api/transactions?role=purchases', null, $salehToken);
check('buyer purchase list includes the completed transfer', $r['code'] === 200 && count($r['json']['data'] ?? []) >= 1);

$r = http('GET', '/api/transactions?role=all', null, $salehToken);
check('combined transaction list', $r['code'] === 200 && count($r['json']['data'] ?? []) >= 2);

$r = http('GET', '/api/notifications', null, $salehToken);
$notificationId = (int) ($r['json']['data'][0]['id'] ?? 0);
check('notifications list with unread counter', $r['code'] === 200 && ($r['json']['meta']['unread'] ?? 0) > 0);

$r = http('PATCH', "/api/notifications/{$notificationId}/read", null, $salehToken);
check('notification can be marked read', $r['code'] === 200 && ($r['json']['data']['read_at'] ?? null) !== null);

// -------------------------------------------------------------- registration

$stamp = date('His').random_int(100, 999);
$newEmail = "demo.{$stamp}@mawthoq.local";

// Chapter 4.1: no account is created without an identity image and number.
$idImage = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8AAAwAB/wF9he0AAAAASUVORK5CYII=');
$idImagePath = tempnam(sys_get_temp_dir(), 'id').'.png';
file_put_contents($idImagePath, $idImage);

$r = http('POST', '/api/register', [
    'full_name' => 'مشتري تجريبي',
    'national_id_or_passport' => '1'.random_int(100000000, 999999999),
    'identity_document_type' => 'national_id',
    'email' => $newEmail,
    'password' => 'Secret!12345',
    'password_confirmation' => 'Secret!12345',
    'phone_number' => '0551234567',
    'user_type' => 'individual',
    'id_document' => new CURLFile($idImagePath, 'image/png', 'id.png'),
], null, false, true);
$challengeId = (int) ($r['json']['data']['challenge_id'] ?? 0);
$code = localCodeForChallenge($challengeId);
$verified = $code === null ? ['code' => 0, 'json' => []] : http('POST', '/api/register/verify', [
    'challenge_id' => $challengeId,
    'code' => $code,
    'device_name' => 'demo-smoke',
]);
$newToken = (string) ($verified['json']['data']['token'] ?? '');
check('register a new account and verify its email code', $r['code'] === 201 && $challengeId > 0 && $verified['code'] === 200 && $newToken !== '', 'status '.$r['code'].'/'.$verified['code']);

$r = http('GET', '/api/profile', null, $newToken);
check('new account waits for identity review', $r['code'] === 200 && ($r['json']['data']['identity_status'] ?? '') === 'pending');

$r = http('POST', '/api/register', [
    'full_name' => 'بلا وثيقة',
    'email' => "nodoc.{$stamp}@mawthoq.local",
    'password' => 'Secret!12345',
    'password_confirmation' => 'Secret!12345',
    'user_type' => 'individual',
]);
check('registration is rejected without an identity document', $r['code'] === 422);

$r = http('POST', '/api/register', [
    'full_name' => 'مسؤول مزيف',
    'email' => "fake.{$stamp}@mawthoq.local",
    'password' => 'Secret!12345',
    'password_confirmation' => 'Secret!12345',
    'user_type' => 'authority_admin',
]);
check('public registration cannot create an authority account', $r['code'] === 422);

// ------------------------------------------------------------ device + sale

// Unique per run so the script can be repeated against the same database.
$deviceImei = imei('3522'.substr((string) random_int(1000000000, 9999999999), 0, 10));
$r = http('POST', '/api/devices', [
    'imei' => $deviceImei,
    'brand' => 'Realme',
    'model' => '12 Pro',
    'color' => 'ذهبي',
], $newToken);
$deviceId = (int) ($r['json']['data']['id'] ?? 0);
check('register a device', $r['code'] === 201 && $deviceId > 0, 'status '.$r['code']);

$r = http('POST', '/api/devices', ['imei' => $deviceImei, 'brand' => 'Realme', 'model' => '12 Pro'], $salehToken);
check('the same IMEI cannot be registered twice', $r['code'] === 422);

$r = http('POST', '/api/check-imei', ['imei' => $deviceImei]);
check('fresh device looks clean in public lookup', ($r['json']['data']['status'] ?? '') === 'clean');

$r = http('GET', "/api/devices/{$deviceId}", null, $salehToken);
check('another user cannot read the device', $r['code'] === 403);

$r = http('GET', "/api/devices/{$deviceId}/history", null, $newToken);
check('new device starts with one ownership period', $r['code'] === 200 && count($r['json']['data'] ?? []) === 1);

$salePayload = [
    'device_id' => $deviceId,
    'buyer_full_name' => 'سعد التجريبي',
    'buyer_national_id_or_passport' => '1022334455',
    'buyer_phone' => '0500000000',
    'sale_price' => 1999,
    'holding_hours' => 24,
];

$r = http('POST', '/api/transactions', $salePayload, $newToken);
$pendingId = (int) ($r['json']['data']['id'] ?? 0);
check('start a sale inside the holding window', $r['code'] === 201 && ($r['json']['data']['status'] ?? '') === 'pending' && ($r['json']['data']['holding_hours'] ?? 0) === 24);

$r = http('POST', '/api/transactions', $salePayload, $newToken);
check('a second sale is blocked while one is pending', $r['code'] === 422);

$r = http('POST', '/api/transactions', array_merge($salePayload, ['device_id' => $deviceId]), $salehToken);
check('strangers cannot sell someone else\'s device', $r['code'] === 422);

$r = http('POST', '/api/check-imei', ['imei' => $deviceImei]);
check('device shows as pending transfer publicly', ($r['json']['data']['status'] ?? '') === 'pending_transfer');

$r = http('GET', "/api/transactions/{$pendingId}", null, $newToken);
check('seller reads the transaction', $r['code'] === 200 && ($r['json']['data']['id'] ?? 0) === $pendingId);

// ------------------------------------------------------- cancel + theft path

$cancelImei = imei('3533'.substr((string) random_int(1000000000, 9999999999), 0, 10));
$r = http('POST', '/api/devices', ['imei' => $cancelImei, 'brand' => 'Honor', 'model' => 'X9'], $newToken);
$cancelDeviceId = (int) ($r['json']['data']['id'] ?? 0);

$r = http('POST', '/api/transactions', [
    'device_id' => $cancelDeviceId,
    'buyer_full_name' => 'مشتري آخر',
    'buyer_national_id_or_passport' => '1022334466',
], $newToken);
$cancelTxId = (int) ($r['json']['data']['id'] ?? 0);
check('second device sale starts', $r['code'] === 201);

$r = http('POST', "/api/transactions/{$cancelTxId}/cancel", ['reason' => 'تراجع المشتري'], $newToken);
check('seller cancels a pending sale', $r['code'] === 200 && ($r['json']['data']['status'] ?? '') === 'cancelled');

$r = http('POST', '/api/check-imei', ['imei' => $cancelImei]);
check('cancelled sale releases the device', ($r['json']['data']['status'] ?? '') === 'clean');

$r = http('POST', '/api/theft-reports', [
    'device_id' => $cancelDeviceId,
    'incident_details' => 'سُرق الجهاز أثناء وجودي في المقهى، وأرفقت رقم المحضر.',
    'police_report_number' => 'PR-SMOKE-1',
], $newToken);
$reportId = (int) ($r['json']['data']['id'] ?? 0);
check('owner files a theft report', $r['code'] === 201 && $reportId > 0);

$r = http('POST', '/api/check-imei', ['imei' => $cancelImei]);
check('theft report marks the device stolen publicly', ($r['json']['data']['status'] ?? '') === 'stolen');

$r = http('POST', '/api/transactions', [
    'device_id' => $cancelDeviceId,
    'buyer_full_name' => 'مشتري ثالث',
    'buyer_national_id_or_passport' => '1022334477',
], $newToken);
check('a stolen device cannot be sold', $r['code'] === 422);

$r = http('GET', '/api/theft-reports', null, $newToken);
check('owner lists own theft reports', $r['code'] === 200 && count($r['json']['data'] ?? []) >= 1);

$r = http('GET', "/api/devices/{$cancelDeviceId}", null, $salehToken);
check('another user cannot read the stolen device', $r['code'] === 403);

// ---------------------------------------------------------------- shop flows

$png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8AAAwAB/wF9he0AAAAASUVORK5CYII=');
$pngPath = tempnam(sys_get_temp_dir(), 'cr').'.png';
file_put_contents($pngPath, $png);

$shopEmail = "shop.demo.{$stamp}@mawthoq.local";
$r = http('POST', '/api/register', [
    'full_name' => 'محل الاختبار للاتصالات',
    'national_id_or_passport' => '1'.random_int(100000000, 999999999),
    'email' => $shopEmail,
    'password' => 'Secret!12345',
    'password_confirmation' => 'Secret!12345',
    'phone_number' => '0559876543',
    'user_type' => 'shop_owner',
    'identity_document_type' => 'national_id',
    'id_document' => new CURLFile($idImagePath, 'image/png', 'id.png'),
    // Flattened because PHP curl cannot serialise nested arrays in multipart.
    'shop[shop_name]' => 'محل الاختبار للاتصالات',
    'shop[owner_name]' => 'تركي التجريبي',
    'shop[commercial_register_number]' => 'CR-'.$stamp,
    'shop[phone]' => '0114445566',
    'shop[email]' => $shopEmail,
    'shop[commercial_register_document]' => new CURLFile($pngPath, 'image/png', 'register.png'),
], null, false, true);
$shopChallenge = (int) ($r['json']['data']['challenge_id'] ?? 0);
$shopCode = localCodeForChallenge($shopChallenge);
$shopVerified = $shopCode === null ? ['code' => 0, 'json' => []] : http('POST', '/api/register/verify', [
    'challenge_id' => $shopChallenge,
    'code' => $shopCode,
    'device_name' => 'demo-smoke',
]);
$shopToken = (string) ($shopVerified['json']['data']['token'] ?? '');
check('register a shop and verify its email code', $r['code'] === 201 && $shopChallenge > 0 && $shopVerified['code'] === 200 && $shopToken !== '', 'status '.$r['code'].'/'.$shopVerified['code']);

$r = http('GET', '/api/shops/profile', null, $shopToken);
check('new shop profile is pending review', $r['code'] === 200 && ($r['json']['data']['verification_status'] ?? '') === 'pending');

$r = http('GET', '/api/shops/profile', null, $newToken);
check('individual accounts have no shop profile', $r['code'] === 404);

// -------------------------------------------------------------- authority API

$auth = apiLogin($ADMIN_EMAIL, $ADMIN_PASSWORD);
$adminToken = $auth['token'];
check('authority logs in directly', $auth['login']['code'] === 200 && $adminToken !== '', 'status '.$auth['login']['code']);

$r = http('GET', '/api/admin/dashboard', null, $newToken);
check('normal users cannot open the authority API', $r['code'] === 403);

$r = http('GET', '/api/admin/dashboard', null, $adminToken);
check('authority dashboard counters', $r['code'] === 200 && ($r['json']['data']['devices'] ?? 0) >= 6);

$r = http('GET', '/api/admin/transactions', null, $adminToken);
check('authority sees all transactions', $r['code'] === 200 && count($r['json']['data'] ?? []) >= 3);

$r = http('POST', "/api/admin/transactions/{$pendingId}/dispute", null, $adminToken);
check('authority opens a dispute', $r['code'] === 200 && ($r['json']['data']['status'] ?? '') === 'disputed');

$r = http('POST', "/api/admin/transactions/{$pendingId}/resolve-dispute", [
    'outcome' => 'completed',
    'notes' => 'البيانات مطابقة، أُكمل النقل.',
], $adminToken);
check('authority resolves the dispute by completing the transfer', $r['code'] === 200 && ($r['json']['data']['status'] ?? '') === 'completed');

$r = http('GET', "/api/devices/{$deviceId}/history", null, $newToken);
check('previous owner loses access after the transfer', $r['code'] === 403);

$r = http('GET', "/api/admin/devices/{$deviceImei}/history", null, $adminToken);
check('completed transfer opens a second ownership period', $r['code'] === 200 && count($r['json']['data']['history'] ?? []) === 2, 'status '.$r['code']);

$r = http('POST', '/api/check-imei', ['imei' => $deviceImei]);
check('completed transfer leaves the device clean', ($r['json']['data']['status'] ?? '') === 'clean');

$r = http('GET', '/api/admin/theft-reports?status=active', null, $adminToken);
check('authority lists open theft reports', $r['code'] === 200 && count($r['json']['data'] ?? []) >= 1);

$r = http('PATCH', "/api/admin/theft-reports/{$reportId}/resolve", [
    'decision' => 'rejected',
    'notes' => 'البلاغ غير مكتمل المستندات.',
], $adminToken);
check('authority rejects a theft report', $r['code'] === 200 && ($r['json']['data']['status'] ?? '') === 'rejected');

$r = http('POST', '/api/check-imei', ['imei' => $cancelImei]);
check('rejected report returns the device to circulation', ($r['json']['data']['status'] ?? '') === 'clean');

$r = http('GET', '/api/admin/shops?status=pending', null, $adminToken);
$pendingShops = $r['json']['data'] ?? [];
$pendingShopId = (int) ($pendingShops[0]['id'] ?? 0);
check('authority lists pending shops', $r['code'] === 200 && $pendingShopId > 0, count($pendingShops).' pending');

$r = http('PATCH', "/api/admin/shops/{$pendingShopId}/review", [
    'decision' => 'approved',
    'notes' => 'السجل التجاري مطابق.',
], $adminToken);
check('authority approves a shop', $r['code'] === 200 && ($r['json']['data']['verification_status'] ?? '') === 'approved');

$r = http('GET', '/api/admin/users?q=noura@mawthoq.local', null, $adminToken);
$nouraId = (int) ($r['json']['data'][0]['id'] ?? 0);
check('authority searches users', $r['code'] === 200 && $nouraId > 0);

// Chapter 4.1: the verify path only accepts an identity decision, never a bare flag.
$r = http('PATCH', "/api/admin/users/{$nouraId}/verify", ['is_verified' => true], $adminToken);
check('manual verification without an identity decision is rejected', $r['code'] === 422);

$r = http('PATCH', "/api/admin/users/{$nouraId}/verify", ['decision' => 'approved'], $adminToken);
check('identity approval without a number match is rejected', $r['code'] === 422);

$r = http('GET', "/api/admin/devices/{$cleanImei}/history", null, $adminToken);
check('authority reads a full device history by IMEI', $r['code'] === 200 && ($r['json']['data']['device']['id'] ?? 0) > 0);
check('authority history includes identity for verification', isset($r['json']['data']['current_owner']['national_id_or_passport']));

$r = http('GET', '/api/admin/devices/'.imei('35222222222299').'/history', null, $adminToken);
check('unknown IMEI returns 404', $r['code'] === 404);

$r = http('GET', '/api/admin/devices/123/history', null, $adminToken);
check('malformed IMEI returns 422', $r['code'] === 422);

// ------------------------------------------------------------ web (sessions)

$r = http('POST', '/api/logout', null, $newToken);
check('API logout works', $r['code'] === 200);

$r = http('GET', '/api/devices', null, $newToken);
check('token is invalid after logout', $r['code'] === 401);

$web = webLogin('saleh@mawthoq.local', 'Demo!12345');
check('web login opens the user dashboard directly', $web['login']['code'] === 302 && str_contains((string) $web['login']['location'], '/dashboard'), (string) $web['login']['location']);

$r = http('GET', '/dashboard', null, null, false, false, false);
check('web dashboard renders the account', $r['code'] === 200 && str_contains($r['raw'], 'صالح أحمد المطيري'));

$r = http('GET', '/authority', null, null, false, false, false);
check('individual cannot open the web authority panel', $r['code'] === 403);

$token = webToken('/dashboard');
$r = http('POST', '/logout', ['_token' => $token], null, true, false, false);
check('web logout works', $r['code'] === 302);

$webAdmin = webLogin($ADMIN_EMAIL, $ADMIN_PASSWORD);
check('authority web login redirects to the panel', $webAdmin['login']['code'] === 302 && str_contains((string) $webAdmin['login']['location'], '/authority'), (string) $webAdmin['login']['location']);

$r = http('GET', '/authority', null, null, false, false, false);
check('authority panel renders', $r['code'] === 200 && str_contains($r['raw'], 'موثوق'));

// ------------------------------------------------------------------- summary

echo str_repeat('-', 72)."\n";
echo "Passed: {$pass}   Failed: {$fail}\n";

if ($fail > 0) {
    echo "Failures:\n";
    foreach ($failed as $name) {
        echo "  - {$name}\n";
    }
    exit(1);
}

echo "Demo shop awaiting web approval: {$shopEmail} / Secret!12345\n";
exit(0);
