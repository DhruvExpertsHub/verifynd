<?php
// The same checks in a page whose code is not inside any function, which is
// how many student pages are written. See docs/EVALUATION.md.
require 'db.php';
$raw = mysqli_real_escape_string($conn, $_GET['raw']);
// ruleid: sqli-escaped-value-as-name
$sql0 = "SELECT * FROM results ORDER BY $raw";

$sort = mysqli_real_escape_string($conn, $_GET['sort']);
if (!in_array($sort, ['date', 'score'], true)) { exit; }
// ok: sqli-escaped-value-as-name
$sql1 = "SELECT * FROM results ORDER BY $sort";
// ok: sqli-escaped-value-as-name
$sql2 = "SELECT * FROM results ORDER BY " . $sort;
