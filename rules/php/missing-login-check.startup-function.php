<?php
require_once 'page.php';
page_start(array('authenticated'));
if (isset($_POST['clear'])) {
    // ok: data-change-without-login-check
    mysqli_query($conn, "TRUNCATE guestbook;");
}
