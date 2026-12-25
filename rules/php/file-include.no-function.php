<?php
// The same checks in a page whose code is not inside any function, which is
// how many student pages are written. See docs/EVALUATION.md.
$raw = $_GET['raw'];
// ruleid: include-path-from-request
$t0 = include "lang/$raw.php";

$page = $_GET['page'] ?? 'home';
if (!in_array($page, ['home', 'quiz'], true)) { $page = 'home'; }
// ok: include-path-from-request
include "pages/$page.php";
$path = "pages/$page.php";
// ok: include-path-from-request
include $path;

$lang = $_COOKIE['lang'];
if (!preg_match('/^[a-z]+$/', $lang)) { exit; }
// ok: include-path-from-request
$text = include "lang/$lang.php";

$part = $_GET['part'];
if (!ctype_alnum($part)) { exit; }
// ok: include-path-from-request
$body = require "parts/$part.php";
