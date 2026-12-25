<?php
// Runs only on the very first start, before the site opens. It accepts one file:
// the data archive whose SHA-256 is in import.sha256. Anything else is refused.
header('Content-Type: text/plain');
if ($_SERVER['REQUEST_METHOD'] !== 'PUT') { http_response_code(503); exit("The site is being set up.\n"); }
if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 50_000_000) { http_response_code(413); exit("Too large.\n"); }
$tmp = tempnam('/data', 'in');
file_put_contents($tmp, fopen('php://input', 'r'));
if (!hash_equals(trim(file_get_contents(__DIR__.'/import.sha256')), hash_file('sha256', $tmp))) {
    unlink($tmp); http_response_code(403); exit("Refused.\n");
}
exec('tar -xzf '.escapeshellarg($tmp).' -C /data 2>&1', $out, $code);
unlink($tmp);
if ($code) { http_response_code(500); exit("Could not unpack.\n"); }
touch('/data/.imported');
echo "Imported.\n";
