<?php
// The record is fetched first, then its owner is compared with the login.
session_start();
require 'db.php';
$me = $_SESSION['uid'];
// ok: person-id-from-request
$res = mysqli_query($conn, "SELECT * FROM files WHERE owner_id = " . (int) $_GET['owner_id']);
$row = mysqli_fetch_assoc($res);
if ($row['owner_id'] != $me) { exit('Not yours'); }
