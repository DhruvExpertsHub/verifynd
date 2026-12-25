<?php
// Test cases for rules/php/run-code.yaml
// A "ruleid" comment means the next line MUST be flagged; an "ok" comment
// means it must NOT be.

// ---------- shell-command-from-request ----------
function ping_direct() {
    // ruleid: shell-command-from-request
    system("ping " . $_GET['host']);
}
function ping_variable() {
    $ip = trim($_REQUEST['ip']);
    // ruleid: shell-command-from-request
    $out = shell_exec("ping -c 4 $ip");
}
function characters_removed() {
    $ip = str_replace([';', '&&'], '', $_POST['ip']);
    $cmd = 'ping ' . $ip;
    // ruleid: shell-command-from-request
    exec($cmd, $lines, $code);
}
function backticks() {
    $dir = $_GET['dir'];
    // ruleid: shell-command-from-request
    $list = `ls $dir`;
}
function escapeshellcmd_only() {
    // ruleid: shell-command-from-request
    passthru(escapeshellcmd('curl ' . $_POST['url']));
}
function pipes() {
    // ruleid: shell-command-from-request
    $a = popen('grep ' . filter_input(INPUT_GET, 'q') . ' notes.txt', 'r');
    // ruleid: shell-command-from-request
    $b = proc_open("convert {$_POST['file']} out.png", $spec, $p);
}
function escaped_argument() {
    // ok: shell-command-from-request
    shell_exec('ping -c 4 ' . escapeshellarg($_GET['host']));
}
function number_only() {
    $n = (int) $_GET['n'];
    // ok: shell-command-from-request
    shell_exec("ping -c $n example.com");
}
function valid_ip() {
    $ip = filter_input(INPUT_GET, 'ip', FILTER_VALIDATE_IP);
    // ok: shell-command-from-request
    shell_exec("ping -c 4 $ip");
}
function four_numbers() {
    $o = explode('.', $_GET['ip']);
    if (is_numeric($o[0]) && is_numeric($o[1]) && is_numeric($o[2]) && is_numeric($o[3]) && count($o) == 4) {
        $ip = $o[0] . '.' . $o[1] . '.' . $o[2] . '.' . $o[3];
        // ok: shell-command-from-request
        shell_exec('ping -c 4 ' . $ip);
    }
}
function split_not_checked() {
    $o = explode('.', $_GET['ip']);
    // ruleid: shell-command-from-request
    shell_exec('ping -c 4 ' . $o[0] . '.' . $o[1]);
}
function one_piece_not_checked() {
    $o = explode('.', $_GET['ip']);
    if (is_numeric($o[0])) {
        // ruleid: shell-command-from-request
        shell_exec('ping -c 4 ' . $o[0] . '.' . $o[1]);
    } else {
        echo 'bad address';
    }
}
function from_list() {
    $host = $_GET['host'];
    if (!in_array($host, ['a.example', 'b.example'], true)) { exit; }
    // ok: shell-command-from-request
    system("ping $host");
}
function fixed_command() {
    // ok: shell-command-from-request
    exec('git log -1');
}
function no_command_line() {
    // ok: shell-command-from-request
    proc_open(['ping', '-c', '4', $_GET['host']], $spec, $p);
}
function database_exec($pdo) {
    // ok: shell-command-from-request
    $pdo->exec("SET NAMES " . $_GET['charset']);
}

// ---------- code-from-request ----------
function calculator() {
    // ruleid: code-from-request
    eval('$r = ' . $_POST['sum'] . ';');
}
function file_run_as_code() {
    $id = $_GET['id'];
    // ruleid: code-from-request
    eval('?>' . file_get_contents("help/{$id}.php"));
}
function chosen_function() {
    $action = $_GET['action'];
    if (function_exists($action)) {
        // ruleid: code-from-request
        $action();
    }
}
function chosen_callback() {
    // ruleid: code-from-request
    call_user_func($_GET['fn'], 'hello');
    // ruleid: code-from-request
    call_user_func_array($_POST['fn'], [1, 2]);
}
function old_style() {
    // ruleid: code-from-request
    $f = create_function('$x', $_POST['body']);
}
function action_from_list() {
    $actions = ['save' => 'save_quiz', 'show' => 'show_quiz'];
    $action = $actions[$_GET['action'] ?? 'show'] ?? 'show_quiz';
    // ok: code-from-request
    $action();
}
function action_checked() {
    $action = $_GET['action'];
    if (!in_array($action, ['save_quiz', 'show_quiz'], true)) { exit; }
    // ok: code-from-request
    call_user_func($action);
}
function input_as_argument() {
    // ok: code-from-request
    call_user_func('save_quiz', $_POST['title']);
    $clean = fn($v) => trim($v);
    // ok: code-from-request
    $name = $clean($_POST['name']);
}
function json_body() {
    // ok: code-from-request
    $in = json_decode(file_get_contents('php://input'), true);
}
function own_code() {
    // ok: code-from-request
    eval('$version = 2;');
}

// ---------- unserialize-from-request ----------
function cookie_prefs() {
    // ruleid: unserialize-from-request
    $prefs = unserialize($_COOKIE['prefs']);
}
function decoded_first() {
    $raw = base64_decode($_POST['state']);
    // ruleid: unserialize-from-request
    $state = unserialize($raw);
}
function classes_allowed() {
    // ruleid: unserialize-from-request
    $cart = unserialize($_COOKIE['cart'], ['allowed_classes' => true]);
}
function request_body() {
    // ruleid: unserialize-from-request
    $in = unserialize(file_get_contents("php://input"));
}
function no_objects() {
    // ok: unserialize-from-request
    $prefs = unserialize($_COOKIE['prefs'], ['allowed_classes' => false]);
}
function json_instead() {
    // ok: unserialize-from-request
    $prefs = json_decode($_COOKIE['prefs'], true);
}
function own_cache() {
    // ok: unserialize-from-request
    $cache = unserialize(file_get_contents('cache/menu.txt'));
}
