<?php
$conn = new mysqli('localhost', 'app', 'secret', 'school');
$id = (int) $_GET['id'];
// ruleid: data-change-without-login-check
$conn->query("delete from students where id = $id");
