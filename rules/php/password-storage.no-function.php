<?php
// The same in a page whose code is not inside any function.
$pass = $_POST['password'];
// ruleid: plain-text-password
$sql0 = "INSERT INTO users (password) VALUES ('$pass')";
// ruleid: weak-password-hash
$weak = md5($pass);
// ok: plain-text-password
$sql1 = "INSERT INTO users (password) VALUES ('$weak')";
$pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
// ok: plain-text-password
$sql2 = "INSERT INTO users (password) VALUES ('$pass')";
