<?php
// Test cases for rules/php/file-path.yaml
// A "ruleid" comment means the next line MUST be flagged; an "ok" comment
// means it must NOT be.

// ---------- file-path-from-request ----------
function read_direct() {
    // ruleid: file-path-from-request
    readfile("files/" . $_GET['f']);
}
function delete_any() {
    $name = $_POST['name'];
    // ruleid: file-path-from-request
    unlink("uploads/$name");
}
function dots_removed() {
    $f = str_replace('../', '', $_GET['f']);
    // ruleid: file-path-from-request
    $text = file_get_contents('notes/' . $f);
}
function write_any() {
    // ruleid: file-path-from-request
    file_put_contents('pages/' . $_POST['page'] . '.html', $_POST['text']);
}
function second_name() {
    // ruleid: file-path-from-request
    rename('tmp/a.txt', 'docs/' . $_POST['to']);
}
function exists_is_not_enough() {
    $p = 'files/' . $_GET['f'];
    if (!file_exists($p)) { exit; }
    // ruleid: file-path-from-request
    $h = fopen($p, 'rb');
}
function only_the_name() {
    // ok: file-path-from-request
    readfile('files/' . basename($_GET['f']));
}
function by_number() {
    // ok: file-path-from-request
    readfile('files/' . (int) $_GET['id'] . '.pdf');
}
function real_path_checked() {
    $base = realpath('files');
    $path = realpath('files/' . $_GET['f']);
    if ($path === false || !str_starts_with($path, $base . '/')) { exit; }
    // ok: file-path-from-request
    readfile($path);
}
function from_own_list() {
    $files = ['a' => 'guide.pdf', 'b' => 'rules.pdf'];
    // ok: file-path-from-request
    readfile('files/' . ($files[$_GET['f']] ?? 'guide.pdf'));
}
function visitor_text_not_name() {
    // ok: file-path-from-request
    file_put_contents('log.txt', $_POST['text']);
    // ok: file-path-from-request
    $in = json_decode(file_get_contents('php://input'), true);
}
function fixed_site() {
    // ok: file-path-from-request
    $w = file_get_contents("https://api.example.com/weather?city={$_GET['city']}");
}

// ---------- web-address-from-request ----------
function fetch_any() {
    // ruleid: web-address-from-request
    $ch = curl_init($_GET['url']);
}
function fetch_option($ch) {
    $url = trim($_POST['url']);
    // ruleid: web-address-from-request
    curl_setopt($ch, CURLOPT_URL, $url);
}
function looks_valid_is_not_enough() {
    $url = $_GET['url'];
    if (!filter_var($url, FILTER_VALIDATE_URL)) { exit; }
    // ruleid: web-address-from-request
    $h = get_headers($url);
}
function site_from_visitor() {
    // ruleid: web-address-from-request
    $ch = curl_init("https://{$_GET['site']}.example.com/");
}
function known_site() {
    $url = $_GET['url'];
    if (!in_array(parse_url($url, PHP_URL_HOST), ['api.example.com'], true)) { exit; }
    // ok: web-address-from-request
    $ch = curl_init($url);
}
function known_site_in_steps() {
    $url = $_GET['url'];
    $host = parse_url($url, PHP_URL_HOST);
    if (!in_array($host, ['api.example.com'], true)) { exit; }
    // ok: web-address-from-request
    $ch = curl_init($url);
}
function same_site_other_page() {
    // ok: web-address-from-request
    $ch = curl_init("https://api.example.com/users/{$_GET['name']}");
    // ok: web-address-from-request
    $c2 = curl_init('https://api.example.com/search?q=' . $_GET['q']);
}
