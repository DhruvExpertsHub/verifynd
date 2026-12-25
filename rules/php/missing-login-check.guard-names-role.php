<?php
require 'lib.php';
check_user_role('teacher');
// ok: data-change-without-login-check
mysqli_query($conn, "DELETE FROM users WHERE id=" . intval($_POST['id']));
