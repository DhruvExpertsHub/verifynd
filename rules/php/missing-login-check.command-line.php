<?php
if (PHP_SAPI !== 'cli') { exit; }
$days = $_GET['days'] ?? 30;
// ok: data-change-without-login-check
mysqli_query($conn, "DELETE FROM logs WHERE age > 30");
