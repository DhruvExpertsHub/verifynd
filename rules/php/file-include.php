<?php
// Test cases for rules/php/file-include.yaml
// A "ruleid" comment means the next line MUST be flagged; an "ok" comment
// means it must NOT be.

// ---------- include-path-from-request ----------
function direct() {
    // ruleid: include-path-from-request
    include $_GET['page'];
}
function php_added() {
    // ruleid: include-path-from-request
    include($_GET['page'] . ".php");
}
function folder_and_default() {
    $page = $_GET['page'] ?? 'home';
    // ruleid: include-path-from-request
    require_once "pages/{$page}.php";
}
function strip_dots() {
    $file = str_replace(array("../", "..\\"), "", $_GET['page']);
    // ruleid: include-path-from-request
    include_once($file);
}
function exists_is_not_enough() {
    $file = 'pages/' . $_POST['page'] . '.php';
    if (file_exists($file)) {
        // ruleid: include-path-from-request
        require $file;
    }
}
function weak_pattern() {
    $file = $_GET['page'];
    if (!fnmatch("file*", $file) && $file != "include.php") { exit; }
    // ruleid: include-path-from-request
    include $file;
}
function basename_only() {
    $file = basename($_GET['page']);
    // ruleid: include-path-from-request
    include "uploads/" . $file;
}
function language_cookie() {
    // ruleid: include-path-from-request
    $text = include 'lang/' . $_COOKIE['lang'] . '.php';
}
function loose_regex() {
    $page = $_GET['page'];
    if (!preg_match('/[a-z]+/', $page)) { exit; }
    // ruleid: include-path-from-request
    include "pages/$page.php";
}
function other_field_checked() {
    if (in_array($_GET['tab'], ['a', 'b'], true)) {
        // ruleid: include-path-from-request
        include $_GET['page'];
    }
}
function with_filter_input() {
    $page = filter_input(INPUT_GET, 'page');
    // ruleid: include-path-from-request
    include $page . '.php';
}

function filter_input_number() {
    $n = filter_input(INPUT_GET, 'n', FILTER_VALIDATE_INT);
    // ok: include-path-from-request
    include "lessons/$n.php";
}
function fixed_name() {
    // ok: include-path-from-request, include-path-not-set-here
    require_once __DIR__ . '/config.php';
}
function checked_list_stop() {
    $page = $_GET['page'] ?? 'home';
    if (!in_array($page, ['home', 'about', 'quiz'], true)) { $page = 'home'; }
    // ok: include-path-from-request
    include "pages/$page.php";
}
function checked_field_inside_if() {
    if (isset($_GET['page']) && in_array($_GET['page'], ['home', 'quiz'], true)) {
        // ok: include-path-from-request
        include $_GET['page'] . '.php';
    } else {
        // ok: include-path-from-request
        include 'home.php';
    }
}
function checked_field_then_stop() {
    if (!in_array($_GET['page'], ['home', 'quiz'], true)) { exit; }
    // ok: include-path-from-request
    include $_GET['page'] . '.php';
}
function from_own_list() {
    $pages = ['home' => 'home.php', 'quiz' => 'quiz.php'];
    // ok: include-path-from-request
    include $pages[$_GET['page'] ?? 'home'] ?? 'home.php';
}
function by_switch() {
    switch ($_GET['page']) {
        case 'quiz': $file = 'quiz.php'; break;
        default: $file = 'home.php';
    }
    // ok: include-path-from-request, include-path-not-set-here
    include $file;
}
function by_match() {
    $file = match ($_GET['page'] ?? '') { 'quiz' => 'quiz.php', default => 'home.php' };
    // ok: include-path-from-request, include-path-not-set-here
    include $file;
}
function letters_only() {
    $page = $_GET['page'];
    if (!preg_match('/^[a-z0-9_-]+$/', $page)) { exit; }
    // ok: include-path-from-request
    include "pages/$page.php";
}
function lesson_number() {
    // ok: include-path-from-request
    include 'lessons/' . (int) $_GET['n'] . '.php';
}

// ---------- include-path-not-set-here ----------
function set_elsewhere() {
    if (isset($chosen)) {
        // ruleid: include-path-not-set-here
        include($chosen);
    }
}
function passed_in($view) {
    // ruleid: include-path-not-set-here
    require $view;
}
function autoload_list() {
    foreach (glob(__DIR__ . '/lib/*.php') as $lib) {
        // ok: include-path-not-set-here
        require_once $lib;
    }
}
function set_in_branch($quiz) {
    if ($quiz) { $tpl = 'quiz.php'; } else { $tpl = 'home.php'; }
    // ok: include-path-not-set-here
    include $tpl;
}
