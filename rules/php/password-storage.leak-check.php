<?php
// Asks a public list whether a password has leaked. Only the first five
// characters of the sha1 are sent, and nothing is stored.
// ok: weak-password-hash
$sha = strtoupper(sha1($password));
$list = file_get_contents('https://api.pwnedpasswords.com/range/' . substr($sha, 0, 5));
