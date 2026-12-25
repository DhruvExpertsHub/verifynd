<?php
// The same checks in a page whose code is not inside any function, which is
// how many student pages are written. See docs/EVALUATION.md.
require 'db.php';
$raw = $_GET['raw'];
// ruleid: sqli-request-in-query
$r0 = mysqli_query($conn, "SELECT * FROM results ORDER BY $raw");

$sort = $_GET['sort'];
if (!in_array($sort, ['date', 'score'], true)) { exit; }
// ok: sqli-request-in-query
$r1 = mysqli_query($conn, "SELECT * FROM results ORDER BY $sort");
$sql = "SELECT * FROM results ORDER BY $sort";
// ok: sqli-request-in-query
$r2 = mysqli_query($conn, $sql);
// ok: sqli-request-pasted-into-prepare
$stmt = $conn->prepare("SELECT * FROM results WHERE id = ? ORDER BY $sort");

$key = $_GET['key'];
if (array_key_exists($key, $columns)) {
    // ok: sqli-request-in-query
    $r3 = mysqli_query($conn, "SELECT * FROM results ORDER BY $key");
} else {
    $r3 = null;
}

$dir = $_GET['dir'];
$good = in_array($dir, ['ASC', 'DESC'], true);
if (!$good) { exit; }
// ok: sqli-request-in-query
$r4 = mysqli_query($conn, "SELECT * FROM results ORDER BY score $dir");

// Checked, but then replaced by something that was not.
$col = $_GET['col'];
if (!in_array($col, ['date', 'score'], true)) { exit; }
$col = $_GET['other'];
// ruleid: sqli-request-in-query
$r5 = mysqli_query($conn, "SELECT * FROM results ORDER BY $col");
