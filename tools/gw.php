<?php
/**
 * php-wasm request hydrator — invoked by tools/server.mjs for every HTTP
 * request. Reads storage/gw/req.json, populates superglobals, runs the
 * front controller, and appends the session id to RESP_HEADERS for the
 * Node bridge (Set-Cookie emulation).
 */

declare(strict_types=1);

$root = dirname(__DIR__);
$gwDir = $root . '/storage/gw';

$req = json_decode((string) @file_get_contents($gwDir . '/req.json'), true);
if (!is_array($req)) {
    if ($f = getenv('RESP_HEADERS')) {
        file_put_contents($f, "500\nContent-Type: text/plain; charset=utf-8");
    }
    echo 'gateway: bad request file';
    exit;
}

$_SERVER['REQUEST_METHOD'] = (string) ($req['method'] ?? 'GET');
$_SERVER['REQUEST_URI'] = (string) ($req['uri'] ?? '/');
$qPos = strpos($_SERVER['REQUEST_URI'], '?');
$_SERVER['QUERY_STRING'] = $qPos === false ? '' : substr($_SERVER['REQUEST_URI'], $qPos + 1);
$_SERVER['REMOTE_ADDR'] = (string) ($req['ip'] ?? '127.0.0.1');
$_SERVER['HTTP_HOST'] = (string) ($req['host'] ?? 'localhost');
$_SERVER['SERVER_NAME'] = explode(':', $_SERVER['HTTP_HOST'])[0];
$_SERVER['SERVER_PORT'] = (!empty($req['https'])) ? '443' : '80';
$_SERVER['HTTPS'] = (!empty($req['https'])) ? 'on' : '';
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
$_SERVER['DOCUMENT_ROOT'] = $root;
$_SERVER['HTTP_USER_AGENT'] = (string) ($req['ua'] ?? '');
$_SERVER['HTTP_ACCEPT'] = (string) ($req['accept'] ?? 'text/html');
if (!empty($req['referer'])) {
    $_SERVER['HTTP_REFERER'] = (string) $req['referer'];
}
$_SERVER['CONTENT_TYPE'] = (string) ($req['content_type'] ?? '');
if (!empty($req['https'])) {
    $_SERVER['HTTP_X_FORWARDED_PROTO'] = 'https';
}

/**
 * Replicate PHP's native parsing of bracketed form keys
 * (stats[0][value], items[][title], images_remove[]) from the list of
 * [key, value] pairs produced by the Node bridge. Pairs (not a map) are
 * used so repeated keys such as images_remove[] keep every entry.
 *
 * @param list<array{0:string,1:mixed}> $pairs
 * @return array<string,mixed>
 */
function gw_arrayize(array $pairs): array
{
    $out = [];
    foreach ($pairs as $pair) {
        if (!is_array($pair) || !array_key_exists(0, $pair)) {
            continue;
        }
        $key = (string) $pair[0];
        $value = $pair[1] ?? '';
        if (!preg_match('/^([^\[]+)((?:\[[^\]]*\])*)$/', $key, $m) || $m[2] === '') {
            $out[$key] = $value;
            continue;
        }
        $names = [$m[1]];
        preg_match_all('/\[([^\]]*)\]/', $m[2], $segs);
        foreach ($segs[1] as $s) {
            $names[] = $s;
        }
        gw_assign($out, $names, $value);
    }
    return $out;
}

function gw_assign(array &$node, array $names, mixed $value): void
{
    $name = (string) array_shift($names);
    if ($names === []) {
        if ($name === '') {
            $node[] = $value;
        } else {
            $node[$name] = $value;
        }
        return;
    }
    if ($name === '') {
        $node[] = [];
        gw_assign($node[array_key_last($node)], $names, $value);
        return;
    }
    if (!isset($node[$name]) || !is_array($node[$name])) {
        $node[$name] = [];
    }
    gw_assign($node[$name], $names, $value);
}

$_GET = (array) ($req['query'] ?? []);
$_POST = gw_arrayize(is_array($req['post'] ?? null) ? array_values((array) $req['post']) : []);
$_COOKIE = (array) ($req['cookies'] ?? []);

// Node bridge emits files as {field: {multi: bool, items: [...]}} —
// convert to PHP's native $_FILES shapes (single vs parallel arrays).
$_FILES = [];
foreach ((array) ($req['files'] ?? []) as $field => $spec) {
    if (!is_array($spec) || empty($spec['items'])) {
        continue;
    }
    $items = (array) $spec['items'];
    if (!empty($spec['multi'])) {
        $_FILES[$field] = ['name' => [], 'type' => [], 'tmp_name' => [], 'error' => [], 'size' => []];
        foreach ($items as $it) {
            $_FILES[$field]['name'][] = (string) ($it['name'] ?? '');
            $_FILES[$field]['type'][] = (string) ($it['type'] ?? '');
            $_FILES[$field]['tmp_name'][] = (string) ($it['tmp_name'] ?? '');
            $_FILES[$field]['error'][] = (int) ($it['error'] ?? 0);
            $_FILES[$field]['size'][] = (int) ($it['size'] ?? 0);
        }
    } else {
        $it = $items[0];
        $_FILES[$field] = [
            'name' => (string) ($it['name'] ?? ''),
            'type' => (string) ($it['type'] ?? ''),
            'tmp_name' => (string) ($it['tmp_name'] ?? ''),
            'error' => (int) ($it['error'] ?? 0),
            'size' => (int) ($it['size'] ?? 0),
        ];
    }
}

// Gateway requests are HTTP-like: allow sessions even under CLI SAPI.
$_SERVER['ATEFEH_FORCE_SESSION'] = '1';

// Rebind the session id supplied by the client cookie.
$sid = (string) ($_COOKIE['atefeh_session'] ?? $_COOKIE['PHPSESSID'] ?? '');
if ($sid !== '' && preg_match('/^[A-Za-z0-9,-]{1,64}$/', $sid)) {
    session_id($sid);
}

chdir($root);
require $root . '/index.php';

// Emulate Set-Cookie for the bridge.
$outFile = getenv('RESP_HEADERS');
if ($outFile) {
    $extra = '';
    if (session_status() === PHP_SESSION_ACTIVE && session_id() !== '') {
        $extra = "\nX-Session-Id: " . session_id();
    }
    file_put_contents($outFile, (string) @file_get_contents($outFile) . $extra);
}
