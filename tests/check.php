<?php
$handle = fopen(__DIR__ . '/../data/routes.csv', 'r');
fgetcsv($handle, 0, ';', '"', '');
$failed = 0;
while (($row = fgetcsv($handle, 0, ';', '"', '')) !== false) {
    [$method, $path, $controller, $action] = $row;
    $context = stream_context_create(['http' => ['ignore_errors' => true, 'timeout' => 3]]);
    $body = @file_get_contents('http://localhost:8007' . $path, false, $context);
    $expected = $controller === 'ErrorController' ? 404 : 200;
    $ok = $body !== false && str_contains($http_response_header[0] ?? '', ' ' . $expected . '');
    echo ($ok ? 'OK: ' : 'FAIL: ') . $path . ' (' . $expected . ')' . PHP_EOL;
    if (!$ok) $failed++;
}
fclose($handle);
exit($failed ? 1 : 0);
