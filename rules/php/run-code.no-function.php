<?php
// The same checks in a page whose code is not inside any function, which is
// how many student pages are written. See docs/EVALUATION.md.
$raw = $_GET['raw'];
// ruleid: shell-command-from-request
$o0 = shell_exec("ping $raw");

$host = $_GET['host'];
if (!in_array($host, ['a.example', 'b.example'], true)) { exit; }
// ok: shell-command-from-request
$o1 = shell_exec("ping $host");

$n = $_GET['n'];
if (!ctype_digit($n)) { exit; }
$cmd = "ping -c $n example.com";
// ok: shell-command-from-request
$o2 = shell_exec($cmd);

$name = $_POST['name'];
if (preg_match('/^[a-z]+$/', $name)) {
    // ok: shell-command-from-request
    $o3 = shell_exec("ls $name");
}

$action = $_GET['action'];
if (!in_array($action, ['save_quiz', 'show_quiz'], true)) { exit; }
// ok: code-from-request
$result = $action();
// ok: code-from-request
$again = call_user_func($action);

$ip = explode('.', $_GET['ip']);
if (is_numeric($ip[0]) && is_numeric($ip[1])) {
    // ok: shell-command-from-request
    $o4 = shell_exec('ping ' . $ip[0] . '.' . $ip[1]);
}
