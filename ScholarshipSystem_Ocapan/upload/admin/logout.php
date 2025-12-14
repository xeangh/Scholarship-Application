<?php
// Fix path to init.php
require_once __DIR__ . '/../../../init.php';
session_start();
session_destroy();

// Redirect to login page
header('Location: login.php');
exit;