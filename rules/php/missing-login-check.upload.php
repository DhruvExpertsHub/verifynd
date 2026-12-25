<?php
$name = bin2hex(random_bytes(8)) . '.pdf';
// ruleid: data-change-without-login-check
move_uploaded_file($_FILES['notes']['tmp_name'], 'uploads/' . $name);
