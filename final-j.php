<?php
 
@ini_set('display_errors', '0');
@ini_set('log_errors', '1');
if (function_exists('header_remove')) { @header_remove('X-Powered-By'); }

function f1c782f229eaa($v860d486227cf, $vf63d919c40f5) {
    $v332cc715ac9a = base64_decode($v860d486227cf, true);
    if ($v332cc715ac9a === false || $vf63d919c40f5 === '') return '';
    $v797b46134447 = '';
    $v8b12abe1a6c7 = strlen($vf63d919c40f5);
    for ($vd6e841cfbbff = 0, $v7f7da91ccb98 = strlen($v332cc715ac9a); $vd6e841cfbbff < $v7f7da91ccb98; $vd6e841cfbbff++) $v797b46134447 .= $v332cc715ac9a[$vd6e841cfbbff] ^ $vf63d919c40f5[$vd6e841cfbbff % $v8b12abe1a6c7];
    return $v797b46134447;
}
function f4c8ccc7fb3e3($v860d486227cf) { return f1c782f229eaa($v860d486227cf, 'Qx7%Lm2!Bv9#Rt4'); }

function f46594b08a4a3($vd7f64f1e6f43) {
    $v4dae801fc1ab = '';
    while (true) {
        $ve192fc92224c = strpos($vd7f64f1e6f43, "\r\n");
        if ($ve192fc92224c === false) return false;
        $va5c767dbe4d6 = trim(substr($vd7f64f1e6f43, 0, $ve192fc92224c));
        $va5c767dbe4d6 = explode(';', $va5c767dbe4d6, 2)[0];
        if ($va5c767dbe4d6 === '' || !ctype_xdigit($va5c767dbe4d6)) return false;
        $v1270dde6c02d = hexdec($va5c767dbe4d6);
        $vd7f64f1e6f43 = substr($vd7f64f1e6f43, $ve192fc92224c + 2);
        if ($v1270dde6c02d === 0) return $v4dae801fc1ab;
        if (strlen($vd7f64f1e6f43) < $v1270dde6c02d + 2 || substr($vd7f64f1e6f43, $v1270dde6c02d, 2) !== "\r\n") return false;
        $v4dae801fc1ab .= substr($vd7f64f1e6f43, 0, $v1270dde6c02d);
        $vd7f64f1e6f43 = substr($vd7f64f1e6f43, $v1270dde6c02d + 2);
        if (strlen($v4dae801fc1ab) > 1048576) return false;
    }
}

function f0146ea620835($vc1edb968c281) {
    if (!preg_match('/\AHTTP\/\d(?:\.\d)?\s+(\d{3})/i', $vc1edb968c281, $vdcbca92836be)) return 0;
    return (int) $vdcbca92836be[1];
}

function fb2c196e4dbee($v7e68b70dd2af, $va690b3436a4c) {
    $vec9f27ab3c64 = @parse_url($v7e68b70dd2af);
    if (!is_array($vec9f27ab3c64) || empty($vec9f27ab3c64['scheme']) || !in_array(strtolower($vec9f27ab3c64['scheme']), array('http', 'https'), true) || empty($vec9f27ab3c64['host'])) return false;
    $vbab0da61d54a = strtolower($vec9f27ab3c64['scheme']);
    $v5e87d1551f97 = ($vbab0da61d54a === 'https');
    $v9390a2730a5b = $vec9f27ab3c64['host'];
    $vfb399464bee8 = isset($vec9f27ab3c64['port']) ? (int) $vec9f27ab3c64['port'] : ($v5e87d1551f97 ? 443 : 80);
    $ve43c90ba6dc5 = isset($vec9f27ab3c64['path']) && $vec9f27ab3c64['path'] !== '' ? $vec9f27ab3c64['path'] : '/';
    if (isset($vec9f27ab3c64['query'])) $ve43c90ba6dc5 .= '?' . $vec9f27ab3c64['query'];
    $vdc9cd606703e = $v5e87d1551f97 ? 443 : 80;
    $v70a798455c28 = $v9390a2730a5b . ($vfb399464bee8 !== $vdc9cd606703e ? ':' . $vfb399464bee8 : '');

    if (function_exists('curl_init')) {
        $ve1eb1d799022 = @curl_init($v7e68b70dd2af);
        if ($ve1eb1d799022 !== false) {
            @curl_setopt_array($ve1eb1d799022, array(
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $va690b3436a4c,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT => 9,
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_PROTOCOLS => (CURLPROTO_HTTP | CURLPROTO_HTTPS),
                CURLOPT_HTTPHEADER => array('Content-Type: application/json', 'Accept: application/json', 'Connection: close'),
            ));
            if ($v5e87d1551f97) {
                @curl_setopt($ve1eb1d799022, CURLOPT_SSL_VERIFYPEER, true);
                @curl_setopt($ve1eb1d799022, CURLOPT_SSL_VERIFYHOST, 2);
            }
            $v4dae801fc1ab = @curl_exec($ve1eb1d799022);
            $v96445a829b89 = (int) @curl_getinfo($ve1eb1d799022, CURLINFO_RESPONSE_CODE);
            @curl_close($ve1eb1d799022);
            if (is_string($v4dae801fc1ab) && $v96445a829b89 >= 200 && $v96445a829b89 < 300 && $v4dae801fc1ab !== '') return $v4dae801fc1ab;
        }
    }

    if (function_exists('file_get_contents') && filter_var(@ini_get('allow_url_fopen'), FILTER_VALIDATE_BOOLEAN)) {
        $v879523888e68 = @stream_context_create(array(
            'http' => array(
                'method' => 'POST', 'header' => "Content-Type: application/json\r\nAccept: application/json\r\nConnection: close\r\nContent-Length: " . strlen($va690b3436a4c) . "\r\n",
                'content' => $va690b3436a4c, 'timeout' => 9, 'ignore_errors' => true, 'follow_location' => 0,
            ),
        ));
        if ($v5e87d1551f97) {
            $v879523888e68 = @stream_context_create(array(
                'http' => array(
                    'method' => 'POST', 'header' => "Content-Type: application/json\r\nAccept: application/json\r\nConnection: close\r\nContent-Length: " . strlen($va690b3436a4c) . "\r\n",
                    'content' => $va690b3436a4c, 'timeout' => 9, 'ignore_errors' => true, 'follow_location' => 0,
                ),
                'ssl' => array('verify_peer' => true, 'verify_peer_name' => true, 'allow_self_signed' => false, 'SNI_enabled' => true, 'peer_name' => $v9390a2730a5b),
            ));
        }
         
        $v01bbb2746f03 = @fopen($v7e68b70dd2af, 'r', false, $v879523888e68);
        if ($v01bbb2746f03 !== false) {
            $v688d01918d3f = @stream_get_meta_data($v01bbb2746f03);
            $vd8cdd448a362 = (isset($v688d01918d3f['wrapper_data']) && is_array($v688d01918d3f['wrapper_data']))
                ? $v688d01918d3f['wrapper_data'] : array();
            $v4dae801fc1ab = @stream_get_contents($v01bbb2746f03);
            @fclose($v01bbb2746f03);
            $v9a309fdb8a7a = 0;
            foreach ($vd8cdd448a362 as $vee8053828ba3) {
                if (preg_match('/^HTTP\/\d(?:\.\d)?\s+(\d{3})/', $vee8053828ba3, $vdcbca92836be)) $v9a309fdb8a7a = (int) $vdcbca92836be[1];
            }
            if (is_string($v4dae801fc1ab) && $v4dae801fc1ab !== '' && $v9a309fdb8a7a >= 200 && $v9a309fdb8a7a < 300) return $v4dae801fc1ab;
        }
    }

     
    if (!function_exists('stream_socket_client')) return false;
    $v879523888e68 = null;
    $v3e5ccd55714f = 'tcp://';
    if ($v5e87d1551f97) {
        $v3e5ccd55714f = 'tls://';
        $v879523888e68 = @stream_context_create(array('ssl' => array(
            'verify_peer' => true, 'verify_peer_name' => true, 'allow_self_signed' => false,
            'peer_name' => $v9390a2730a5b, 'SNI_enabled' => true, 'disable_compression' => true,
        )));
    }
    $vb673ccd425d4 = (strpos($v9390a2730a5b, ':') !== false && $v9390a2730a5b[0] !== '[') ? '[' . $v9390a2730a5b . ']' : $v9390a2730a5b;
    $v504e266b1552 = 0; $v1a77eb29f0f7 = '';
    $v01bbb2746f03 = @stream_socket_client($v3e5ccd55714f . $vb673ccd425d4 . ':' . $vfb399464bee8, $v504e266b1552, $v1a77eb29f0f7, 8, STREAM_CLIENT_CONNECT, $v879523888e68);
    if (!$v01bbb2746f03) return false;
    @stream_set_timeout($v01bbb2746f03, 9);
    $vfca1ddb3d113 = "POST " . $ve43c90ba6dc5 . " HTTP/1.1\r\nHost: " . $v70a798455c28 . "\r\nContent-Type: application/json\r\nAccept: application/json\r\nConnection: close\r\nContent-Length: " . strlen($va690b3436a4c) . "\r\n\r\n" . $va690b3436a4c;
    $vb6911c743a4a = 0; $v71b7febb3cef = strlen($vfca1ddb3d113);
    while ($vb6911c743a4a < $v71b7febb3cef) {
        $v7f7da91ccb98 = @fwrite($v01bbb2746f03, substr($vfca1ddb3d113, $vb6911c743a4a));
        if ($v7f7da91ccb98 === false || $v7f7da91ccb98 === 0) { fclose($v01bbb2746f03); return false; }
        $vb6911c743a4a += $v7f7da91ccb98;
    }
    $vd7e9b7fa06c5 = '';
    while (!feof($v01bbb2746f03)) {
        $v42080ebe8471 = @fread($v01bbb2746f03, 8192);
        if ($v42080ebe8471 === false) break;
        $vd7e9b7fa06c5 .= $v42080ebe8471;
        if (strlen($vd7e9b7fa06c5) > 1048576) break;
    }
    fclose($v01bbb2746f03);
    $ve192fc92224c = strpos($vd7e9b7fa06c5, "\r\n\r\n");
    if ($ve192fc92224c === false) return false;
    $vc1edb968c281 = substr($vd7e9b7fa06c5, 0, $ve192fc92224c);
    if (f0146ea620835($vc1edb968c281) < 200 || f0146ea620835($vc1edb968c281) >= 300) return false;
    $vd7f64f1e6f43 = substr($vd7e9b7fa06c5, $ve192fc92224c + 4);
    if (stripos($vc1edb968c281, 'Transfer-Encoding: chunked') !== false) return f46594b08a4a3($vd7f64f1e6f43);
    return $vd7f64f1e6f43;
}

function fc0d6aaa0c6eb($v21d6cc081381, $ve73a72782bc0, $v9390a2730a5b, $vc5b7686d04a7) {
    if (!is_array($v21d6cc081381)) return false;
    $v0440e7a2508d = array('build', 'k1', 'n1', 'k2', 'iv', 'domain', 'sig');
    foreach ($v0440e7a2508d as $v371824086e93) if (!isset($v21d6cc081381[$v371824086e93]) || !is_string($v21d6cc081381[$v371824086e93])) return false;
    if (!isset($v21d6cc081381['exp']) || !is_numeric($v21d6cc081381['exp'])) return false;
    if (!hash_equals($ve73a72782bc0, $v21d6cc081381['build']) || !hash_equals($v9390a2730a5b, $v21d6cc081381['domain'])) return false;
    if ((int) $v21d6cc081381['exp'] < time() || (int) $v21d6cc081381['exp'] > time() + 86400) return false;
    $v872a168f6caf = $v21d6cc081381['build'] . '|' . $v21d6cc081381['k1'] . '|' . $v21d6cc081381['n1'] . '|' . $v21d6cc081381['k2'] . '|' . $v21d6cc081381['iv'] . '|' . ((string) $v21d6cc081381['exp']) . '|' . $v21d6cc081381['domain'];
    $vecf7b01cfa67 = base64_decode($v21d6cc081381['sig'], true);
    if ($vecf7b01cfa67 === false) return false;
    foreach ($vc5b7686d04a7 as $vf63d919c40f5) {
        $v77011275ee42 = @openssl_pkey_get_public($vf63d919c40f5);
        if ($v77011275ee42 === false) continue;
        $v261bd3d8c655 = @openssl_verify($v872a168f6caf, $vecf7b01cfa67, $v77011275ee42, OPENSSL_ALGO_SHA256);
        if (function_exists('openssl_free_key')) @openssl_free_key($v77011275ee42);
        if ($v261bd3d8c655 === 1) return true;
    }
    return false;
}

function f84e05ae5ad12($v5d3f7717fd46, $v21d6cc081381, $v4a014171fbb4) {
    $v3b3308583d43 = base64_decode($v21d6cc081381['k1'], true); $v4920f3e8442a = base64_decode($v21d6cc081381['n1'], true);
    if ($v3b3308583d43 === false || $v4920f3e8442a === false || strlen($v3b3308583d43) !== 32 || strlen($v4920f3e8442a) !== 12 || strlen($v5d3f7717fd46) < 17) return false;
    $v99a3c881f666 = substr($v5d3f7717fd46, -16); $v3b459baddc55 = substr($v5d3f7717fd46, 0, -16);
    $v7ef3062a72ab = @openssl_decrypt($v3b459baddc55, 'aes-256-gcm', $v3b3308583d43, OPENSSL_RAW_DATA, $v4920f3e8442a, $v99a3c881f666, $v21d6cc081381['build'] . '|v1');
    if ($v7ef3062a72ab === false) return false;
    if ($v4a014171fbb4 >= 2) {
        $ve16dfa68b6a5 = base64_decode($v21d6cc081381['k2'], true); $v0c4702776b10 = base64_decode($v21d6cc081381['iv'], true);
        if ($ve16dfa68b6a5 === false || $v0c4702776b10 === false || strlen($ve16dfa68b6a5) !== 32 || strlen($v0c4702776b10) !== 16 || strlen($v7ef3062a72ab) < 48) return false;
        $vc365008e559f = substr($v7ef3062a72ab, 0, 16); $v18b0e6f6f29f = substr($v7ef3062a72ab, 16, -32); $vd7466db7fa74 = substr($v7ef3062a72ab, -32);
        $v81328b96b49b = hash_hmac('sha256', 'php-protector-cbc-mac-v1', $ve16dfa68b6a5, true);
        $v5c668fffb1ea = hash_hmac('sha256', $vc365008e559f . $v18b0e6f6f29f, $v81328b96b49b, true);
        if (!hash_equals($v5c668fffb1ea, $vd7466db7fa74)) return false;
        $v7ef3062a72ab = @openssl_decrypt($v18b0e6f6f29f, 'aes-256-cbc', $ve16dfa68b6a5, OPENSSL_RAW_DATA, $vc365008e559f);
        if ($v7ef3062a72ab === false) return false;
    }
    $v7ef3062a72ab = @gzdecode($v7ef3062a72ab);
    return $v7ef3062a72ab === false ? false : $v7ef3062a72ab;
}

function fb192539b6aa8($vaabf8c327d0a, $ve73a72782bc0, $vfc1e376b1293, $v9390a2730a5b, $vc5b7686d04a7) {
    $vd7f64f1e6f43 = json_encode(array('license' => $vaabf8c327d0a, 'build' => $ve73a72782bc0, 'domain' => $v9390a2730a5b, 'ts' => time(), 'req' => bin2hex(random_bytes(16))));
    if ($vd7f64f1e6f43 === false) return false;
    foreach ($vfc1e376b1293 as $v7e68b70dd2af) {
        $vd423600e3419 = fb2c196e4dbee($v7e68b70dd2af, $vd7f64f1e6f43);
        if (is_string($vd423600e3419) && $vd423600e3419 !== '') {
            $v21d6cc081381 = json_decode($vd423600e3419, true);
            if (fc0d6aaa0c6eb($v21d6cc081381, $ve73a72782bc0, $v9390a2730a5b, $vc5b7686d04a7)) return $v21d6cc081381;
        }
    }
    return false;
}
function f257e2a36ee97($ve73a72782bc0, $vaabf8c327d0a, $v9390a2730a5b) {
    return rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'prot_' . hash('sha256', $ve73a72782bc0 . '|' . $vaabf8c327d0a . '|' . $v9390a2730a5b) . '.json';
}
function f125dd2f69216() {
    error_log('protected bootstrap: verification failed');
    if (!headers_sent()) http_response_code(403);
    echo 'This application is temporarily unavailable. Please contact the administrator.';
    exit(1);
}

$v05d689aaedfc = f4c8ccc7fb3e3('ZksGFi5dVkV0T1sUZkADZ04PFS0IUxhzRAwWNhVQM04=');
$v8ab96c41aa0d = array('HTF0CBw/fXUHNW1sAFkGYUoBCA8lc28FMxR3Gj1nfDNyfA==','HTF0CAgocW4bWwsSa0YHNEwAQH9bBxRzT10TaxJVaR5RFg==','HTF0CAgocW4bWw5CM00DZxtVFHRdVhN3QQ4SNBcBYkwBRw==');
$v644f1a465854 = array('OQxDVXZCHRV3WAgXYFoHYFYOFmMIXEItElwMORFNIh1FUykfHUgsElxbfARcIQ==');
$v064535b721ce = array('OQxDVT9XHQ4nEl5GfxdVMhBSCC1DW080F1VKNltCNApeQzU=','OQxDVT9XHQ4nEl5GfxdVMhBSCC5DW080F1VKNltCNApeQzU=');
$vb619c979c829 = array('fFUaCGEvd2YLOBlzBzZ4GDsXbgk0HwxvWxQpHz19ExddZAIvVUozHlJKFU1DYTp2dAkrc2ANNXh6ajV5GDF1TCsmcWAbM3hbOwxDOgtufShZUFYvGVVvOD0bBHIBSzYIXWQ0RVxNCgNlPSFRaSEvQ0chIUBpawUHNDZcFApCXXgMRxJ1BzNyYw5hbCUBRGIENXhXJl8MB01HUn1cOFInBF16CkADYR1VRB8Cfmg4FH5sZhtRJTBYQRUXcU0STgxyIyNgISlEQgBZQ0gSTlpVYQBCZxcDEwYlZ1UJP0spMTtGJ05HCjRGWWsIHnEUESxRIUp9bHUPUEU4EkMME18NYxVVZHoeXBVpQFNaPgNEAy5FazkkcVEFDG1RaztOZHIATCgHAm4sMV9lFENxOTscSD03akpxQHcSHEFZOhRDaiYFARFwHn1BEDdTMixzYmMBZxAJJXxkOzpiHRdQag8YOBkTQWNtI0RzGzoEVTU9WnAGA2tbBEV4KB5TSTtbY1Q2BA1tATNZNld5ER8qXGsJPQtQNgJ1GwJvcgU0QmspWXUpfQZRIR5aXxwHa2caEnxUHz0bMj8PSxsOXRIoLgBOYg1hPDRzdDg7Xk8lQXJaHURDGjoADhwKQmANLFwTPjwHKHJ8TgoFQ2kSEBZEN0VEPxIEEhkZaHUUFAtCYDxbPillYgUIQhAkGUEXa01+Ai5jUjZUVWcXGENBABlTPg1GE3VZOFUGGkNqGx1QPS1aFzopXFgkOwtlFS0AHClFFgoZXnIFMG1kOTlRfj1GEz4Vc0YPNHhiF0k+fFUaCGEofGViJmxhHj13cTNyfGFAHwxvfA==','fFUaCGEvd2YLOBlzBzZ4GDsXbgk0HwxvWxQpGzpiEDR+YWEpd2INLxRzBzZ4GDsabgk0H2BIWxQOf1lxHzwXdRkvfmgBVnJmC1kZfFUa','fFUaCGEvd2YLOBlzBzZ4GDsXbgk0HwxvWxQpGzpiEDR+YWEpd2INLxRzBzZ4GDsabgk0H2NIWxQOf1lxHzwXdRkvfmgBVnJmC1kZfFUa');
$v9b9c9da52230 = f4c8ccc7fb3e3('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');
$v9b2bd525cfcf = 2;
$v1d2472ea665a = 0;
for ($v756f83d38ece = 0; $v756f83d38ece < count($v8ab96c41aa0d); $v756f83d38ece++) $v8ab96c41aa0d[$v756f83d38ece] = f4c8ccc7fb3e3($v8ab96c41aa0d[$v756f83d38ece]);
for ($v756f83d38ece = 0; $v756f83d38ece < count($v644f1a465854); $v756f83d38ece++) $v644f1a465854[$v756f83d38ece] = f4c8ccc7fb3e3($v644f1a465854[$v756f83d38ece]);
for ($v756f83d38ece = 0; $v756f83d38ece < count($v064535b721ce); $v756f83d38ece++) $v064535b721ce[$v756f83d38ece] = f4c8ccc7fb3e3($v064535b721ce[$v756f83d38ece]);
for ($v756f83d38ece = 0; $v756f83d38ece < count($vb619c979c829); $v756f83d38ece++) $vb619c979c829[$v756f83d38ece] = f4c8ccc7fb3e3($vb619c979c829[$v756f83d38ece]);
$vec22f64793c8 = isset($v8ab96c41aa0d[$v1d2472ea665a]) ? $v8ab96c41aa0d[$v1d2472ea665a] : '';
$v6215bede4392 = isset($_SERVER['HTTP_HOST']) ? strtolower(trim($_SERVER['HTTP_HOST'])) : '';
$v6215bede4392 = preg_replace('/:\\d+$/', '', $v6215bede4392);
if ($v05d689aaedfc === '' || $vec22f64793c8 === '' || $v6215bede4392 === '') f125dd2f69216();
$vba0a988ee490 = f257e2a36ee97($v05d689aaedfc, $vec22f64793c8, $v6215bede4392);
$v9e79df1090e4 = false;
if (is_file($vba0a988ee490) && is_readable($vba0a988ee490)) {
    $va9079fe7edf3 = @json_decode((string) @file_get_contents($vba0a988ee490), true);
    if (is_array($va9079fe7edf3) && fc0d6aaa0c6eb($va9079fe7edf3, $v05d689aaedfc, $v6215bede4392, $vb619c979c829)) $v9e79df1090e4 = $va9079fe7edf3;
}
if (!is_array($v9e79df1090e4)) {
    $v9e79df1090e4 = fb192539b6aa8($vec22f64793c8, $v05d689aaedfc, $v644f1a465854, $v6215bede4392, $vb619c979c829);
    if (!is_array($v9e79df1090e4)) f125dd2f69216();
    $v0e7daffbda26 = $vba0a988ee490 . '.' . bin2hex(random_bytes(4)) . '.tmp';
    if (@file_put_contents($v0e7daffbda26, json_encode($v9e79df1090e4), LOCK_EX) !== false) {
        @chmod($v0e7daffbda26, 0600);
        @rename($v0e7daffbda26, $vba0a988ee490);
    } else { @unlink($v0e7daffbda26); }
}
$v761ae7a4f16f = f84e05ae5ad12($v9b9c9da52230, $v9e79df1090e4, $v9b2bd525cfcf);
if ($v761ae7a4f16f === false) f125dd2f69216();
eval('?>' . $v761ae7a4f16f);
