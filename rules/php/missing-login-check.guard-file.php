<?php
require_once __DIR__ . '/includes/check_login.php';
// ok: data-change-without-login-check
mysqli_query($conn, "DELETE FROM users WHERE id=" . intval($_POST['id']));
