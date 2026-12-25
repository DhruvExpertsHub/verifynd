<?php
// The same checks in a page whose code is not inside any function.
$raw = $_GET['raw'];
// ruleid: file-path-from-request
$t0 = file_get_contents("notes/$raw");

$name = basename($_GET['name']);
// ok: file-path-from-request
$t1 = file_get_contents("notes/$name");

$pick = $_GET['pick'];
if (!in_array($pick, ['a.txt', 'b.txt'], true)) { exit; }
// ok: file-path-from-request
$t2 = file_get_contents("notes/$pick");

$path = realpath('files/' . $_GET['f']);
if (strpos($path, $base) !== 0) { exit; }
// ok: file-path-from-request
$t3 = file_get_contents($path);

$bad = $_POST['link'];
// ruleid: web-address-from-request
$c0 = curl_init($bad);

$url = $_POST['url'];
$parts = parse_url($url);
if (!in_array($parts['host'], ['api.example.com'], true)) { exit; }
// ok: web-address-from-request
$c1 = curl_init($url);

$q = $_GET['q'];
$api = "https://api.example.com/search?q=$q";
// ok: web-address-from-request
$c2 = curl_init($api);
