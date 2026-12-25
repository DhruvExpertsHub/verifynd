<?php
// "author" is not "auth".
require 'author_lib.php';
$in = json_decode(file_get_contents('php://input'), true);
$name = clean_author($in['name']);
// ruleid: data-change-without-login-check
$pdo->prepare('INSERT INTO authors (name) VALUES (?)')->execute([$name]);
