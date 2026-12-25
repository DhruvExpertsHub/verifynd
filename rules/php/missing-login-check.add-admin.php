<?php
require 'lib.php';
// Has "admin" in its name, but it is not a check.
add_admin($conn, $_POST['email']);
list_admins($conn);
// ruleid: data-change-without-login-check
mysqli_query($conn, "INSERT INTO log (msg) VALUES ('admin added')");
