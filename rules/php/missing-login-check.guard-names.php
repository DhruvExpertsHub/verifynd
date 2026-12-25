<?php
require 'lib.php';
if (!userIsAdmin()) { exit; }
// ok: data-change-without-login-check
mysqli_query($conn, "DELETE FROM users WHERE id=" . intval($_POST['id']));
