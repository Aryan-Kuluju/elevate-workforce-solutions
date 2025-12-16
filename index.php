<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/helpers/Session.php';

Session::start();

// Redirect to home page
include_once __DIR__ . '/views/home.php';
?>