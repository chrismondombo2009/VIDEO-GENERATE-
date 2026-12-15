<?php
if (!function_exists('str_contains')) {
    function str_contains($haystack, $needle) {
        $haystack = (string)$haystack;
        $needle = (string)$needle;
        return $needle === '' || strpos($haystack, $needle) !== false;
    }
}
if (!function_exists('str_ends_with')) {
    function str_ends_with($haystack, $needle) {
        $haystack = (string)$haystack;
        $needle = (string)$needle;
        if ($needle === '') return true;
        $len = strlen($needle);
        return $len === 0 ? true : substr($haystack, -$len) === $needle;
    }
}

error_reporting(0);
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('expose_php', '0');
ini_set('html_errors', '0');
ini_set('log_errors', '0');
set_time_limit(180);
ignore_user_abort(true);
if (function_exists('header_remove')) { @header_remove('X-Powered-By'); }

set_error_handler(function () { return true; });
set_exception_handler(function () {
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode([
        'api'       => 'xalif Text2Video',
        'developer' => 'DARK xalif',
        'api_owner' => '@x_xalif',
        'telegram'  => 'http://v902.cc',
        'status'    => 'error',
        'error'     => 'Request failed'
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
});
register_shutdown_function(function () {
    $e = error_get_last();
    if (!$e) return;
    $fatal = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR];
    if (!in_array($e['type'], $fatal, true)) return;
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode([
        'api'       => 'xalif Text2Video',
        'developer' => 'DARK xalif',
        'api_owner' => '@x_xalif',
        'telegram'  => 'http://v902.cc*',
        'status'    => 'error',
        'error'     => 'Request failed'
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
});

while (function_exists('ob_get_level') && ob_get_level() > 0) {
    @ob_end_clean();
}

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Accept, X-Requested-With');
header('Access-Control-Max-Age: 86400');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

define('API_NAME',  'xalif Text2Video');
define('DEVELOPER', 'DARK xalif');
define('API_OWNER', '@x_xalif');
define('TELEGRAM',  'http://v902.cc');
define('UPSTREAM',  'https://host.optikl.ink/ai/txt2vid');

$action = strtolower(trim($_GET['action'] ?? $_POST['action'] ?? ''));
if ($action === 'download' || isset($_GET['download'])) {
    stream_download();
    exit;
}

$prompt = trim($_GET['text'] ?? $_POST['text'] ?? '');
if ($prompt === '' && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $body = json_decode(file_get_contents('php://input') ?: '', true);
    if (is_array($body)) {
        $prompt = trim((string)($body['text'] ?? $body['prompt'] ?? ''));
    }
}

if ($prompt === '') {
    send_json([
        'api'       => API_NAME,
        'developer' => DEVELOPER,
        'api_owner' => API_OWNER,
        'telegram'  => TELEGRAM,
        'status'    => 'error',
        'error'     => 'text parameter is required'
    ], 400);
}

if (is_nsfw($prompt)) {
    error_json('Prompt flagged as NSFW');
}

list($code, $raw) = upstream_post($prompt);

if ($raw === false || $raw === null || $raw === '') {
    error_json('Video request failed');
}

$data = json_decode($raw, true);
if (!is_array($data)) {
    error_json('Video generation failed');
}

$url = '';
if (isset($data['data']['url'])) {
    $url = (string)$data['data']['url'];
} elseif (isset($data['url'])) {
    $url = (string)$data['url'];
}

$ok = ($code >= 200 && $code < 300) || $code === 0;
if (!$ok || empty($data['success']) || $url === '') {
    error_json('Video generation failed');
}

$filename = video_filename($prompt);
$base = basename($_SERVER['SCRIPT_NAME'] ?? 'api.php');

send_json([
    'api'       => API_NAME,
    'developer' => DEVELOPER,
    'api_owner' => API_OWNER,
    'telegram'  => TELEGRAM,
    'status'    => 'success',
    'prompt'    => $prompt,
    'style'     => detect_style($prompt),
    'ratio'     => isset($data['data']['aspect_ratio']) ? $data['data']['aspect_ratio'] : '16:9',
    'duration'  => 5,
    'filename'  => $filename,
    'url'       => $url,
    'download'  => $base . '?action=download&url=' . rawurlencode($url) . '&name=' . rawurlencode($filename)
]);

function public_error($msg) {
    $clean = trim((string)$msg);
    if ($clean === '') $clean = 'Request failed';
    $clean = preg_replace('~https?://[^\s"\'<>]+~i', '', $clean);
    $clean = preg_replace('~\b[\w.-]*(optikl\.ink|aritek\.app|botzaku|txt2vid)[\w.-]*\b~i', '', $clean);
    $clean = preg_replace('~\b(curl|ssl|openssl|resolve host|could not connect|failed to connect)[^\n]*~i', '', $clean);
    $clean = preg_replace('/\s+/', ' ', $clean);
    $clean = trim($clean, " \t\n\r\0\x0B-:,.");
    if ($clean === '' || strlen($clean) > 120) $clean = 'Request failed';
    return $clean;
}

function send_json($data, $code = 200) {
    if (!is_array($data)) $data = ['status' => 'error', 'error' => 'Request failed'];
    if (($data['status'] ?? '') === 'error' && isset($data['error'])) {
        $data['error'] = public_error($data['error']);
    }
    unset($data['upstream'], $data['source'], $data['provider'], $data['raw'], $data['trace'], $data['debug']);
    $json = pretty($data);
    while (function_exists('ob_get_level') && ob_get_level() > 0) {
        @ob_end_clean();
    }
    if (function_exists('header_remove')) { @header_remove('X-Powered-By'); }
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Length: ' . strlen($json));
    header('Connection: close');
    echo $json;
    if (function_exists('fastcgi_finish_request')) {
        @fastcgi_finish_request();
    }
    exit;
}

function stream_download() {
    $url  = trim($_GET['url'] ?? '');
    $name = basename(trim($_GET['name'] ?? 'xalif_Text2Video_video.mp4'));

    if ($name === '' || $name === '.' || $name === '..') {
        $name = 'xalif_Text2Video_video.mp4';
    }
    if (!preg_match('/\.mp4$/i', $name)) {
        $name .= '.mp4';
    }

    $parts = parse_url($url);
    $host  = strtolower($parts['host'] ?? '');
    $okHost = $host !== '' && (
        str_ends_with($host, 'aritek.app') ||
        str_ends_with($host, 'optikl.ink')
    );

    if (($parts['scheme'] ?? '') !== 'https' || !$okHost) {
        send_json([
            'api'    => API_NAME,
            'status' => 'error',
            'error'  => 'Invalid download url'
        ], 400);
    }

    while (function_exists('ob_get_level') && ob_get_level() > 0) {
        @ob_end_clean();
    }

    $bin = fetch_mp4_bytes($url);
    if ($bin === null || strlen($bin) < 32 || substr($bin, 4, 4) !== 'ftyp') {
        send_json([
            'api'    => API_NAME,
            'status' => 'error',
            'error'  => 'Original video unavailable'
        ], 502);
    }

    $safe = str_replace(['"', "\r", "\n"], '', $name);
    header('Content-Type: video/mp4');
    header('Content-Disposition: attachment; filename="' . $safe . '"');
    header('Content-Length: ' . strlen($bin));
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    echo $bin;
    exit;
}

function fetch_mp4_bytes($url) {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 150,
            CURLOPT_CONNECTTIMEOUT => 20,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4,
            CURLOPT_USERAGENT      => 'Mozilla/5.0',
            CURLOPT_HTTPHEADER     => ['Accept: video/mp4,video/*,*/*'],
            CURLOPT_ENCODING       => ''
        ]);
        $bin  = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if (defined('PHP_VERSION_ID') && PHP_VERSION_ID < 80500) { @curl_close($ch); }
        if ($bin === false || $code < 200 || $code >= 300) return null;
        return $bin;
    }

    $ctx = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => "Accept: video/mp4,video/*,*/*\r\nUser-Agent: Mozilla/5.0\r\n",
            'timeout' => 150,
            'follow_location' => 1,
            'ignore_errors' => true
        ],
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false
        ]
    ]);
    $bin = @file_get_contents($url, false, $ctx);
    return ($bin === false) ? null : $bin;
}

function pretty($data) {
    return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function error_json($msg) {
    send_json([
        'api'       => API_NAME,
        'developer' => DEVELOPER,
        'api_owner' => API_OWNER,
        'telegram'  => TELEGRAM,
        'status'    => 'error',
        'error'     => $msg
    ], 500);
}

function upstream_post($prompt) {
    $payload = json_encode([
        'prompt'       => $prompt,
        'aspect_ratio' => '16:9',
        'ai_sound'     => true
    ]);

    if (function_exists('curl_init')) {
        $ch = curl_init(UPSTREAM);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Accept: application/json'
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 150,
            CURLOPT_CONNECTTIMEOUT => 20,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4,
            CURLOPT_USERAGENT      => 'xalif-Text2Video/1.0',
            CURLOPT_ENCODING       => ''
        ]);
        $raw  = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if (defined('PHP_VERSION_ID') && PHP_VERSION_ID < 80500) { @curl_close($ch); }
        if ($raw === false) {
            return [0, null];
        }
        return [$code, $raw];
    }

    $ctx = stream_context_create([
        'http' => [
            'method'  => 'POST',
            'header'  => "Content-Type: application/json\r\nAccept: application/json\r\nUser-Agent: xalif-Text2Video/1.0\r\n",
            'content' => $payload,
            'timeout' => 150,
            'ignore_errors' => true
        ],
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false
        ]
    ]);
    $raw = @file_get_contents(UPSTREAM, false, $ctx);
    $code = 0;
    if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
        $code = (int)$m[1];
    }
    if ($raw === false) {
        return [0, null];
    }
    return [$code, $raw];
}

function is_nsfw($prompt) {
    $p = strtolower($prompt);
    $bad = ['nsfw', 'nude', 'naked', 'porn', 'sex', 'xxx', 'erotic', 'explicit'];
    foreach ($bad as $w) {
        if (str_contains($p, $w)) return true;
    }
    return false;
}

function video_filename($prompt) {
    $slug = strtolower(trim($prompt));
    $slug = preg_replace('/[^\p{L}\p{N}]+/u', '_', $slug);
    $slug = trim($slug, '_');
    $slug = preg_replace('/_+/', '_', $slug);
    if ($slug === '') $slug = 'video';
    $slug = function_exists('mb_substr') ? mb_substr($slug, 0, 60) : substr($slug, 0, 60);
    $slug = trim($slug, '_');
    return 'xalif_Text2Video_' . $slug . '.mp4';
}

function detect_style($prompt) {
    $p = strtolower($prompt);
    $map = [
        'cinematic' => ['cinematic', 'film', 'movie', 'dramatic'],
        'anime'     => ['anime', 'manga', 'cartoon'],
        'realistic' => ['realistic', 'ultra realistic', 'photorealistic', '4k'],
        '3d'        => ['3d', 'render', 'blender'],
        'artistic'  => ['artistic', 'painting', 'illustration'],
    ];
    foreach ($map as $style => $kws) {
        foreach ($kws as $kw) {
            if (str_contains($p, $kw)) return $style;
        }
    }
    return 'standard';
}
