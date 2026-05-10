<?php
require_once 'db.php';
session_destroy();
header("Location: signin.php");
include 'menu.php';
exit;
?>