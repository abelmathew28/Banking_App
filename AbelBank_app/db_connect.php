<?php

// Copy config.example.php to config.php and put your database login there.
if (!is_file(__DIR__ . '/config.php')) {
	throw new RuntimeException('config.php is missing: copy config.example.php to config.php');
}
$config = require __DIR__ . '/config.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$connect = new mysqli($config['host'], $config['username'], $config['password'], $config['dbname']);
$connect->set_charset('utf8mb4');
