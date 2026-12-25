<?php
// Shared start-up code: sessions, database connection and security helpers.

set_exception_handler(function ($e) {
	error_log((string) $e);
	http_response_code(500);
	echo "<h3>Something went wrong. Please try again later.</h3>";
});

session_start([
	'cookie_httponly' => true,
	'cookie_samesite' => 'Lax',
	'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
	'use_strict_mode' => true,
]);

require_once __DIR__ . '/db_connect.php';

// Escape a value for output in HTML.
function e($value) {
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Run a prepared statement. Values are always bound, never put into the SQL.
function db_query($connect, $sql, $params = []) {
	$stmt = $connect->prepare($sql);
	if ($params) {
		$stmt->bind_param(str_repeat('s', count($params)), ...$params);
	}
	$stmt->execute();
	return $stmt;
}

function db_row($connect, $sql, $params = []) {
	return db_query($connect, $sql, $params)->get_result()->fetch_assoc();
}

// Read a text field from the submitted form ('' if missing or not text).
function post($name) {
	return isset($_POST[$name]) && is_string($_POST[$name]) ? trim($_POST[$name]) : '';
}

function csrf_field() {
	if (empty($_SESSION['csrf'])) {
		$_SESSION['csrf'] = bin2hex(random_bytes(32));
	}
	return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '" />';
}

function csrf_valid() {
	return !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], post('csrf'));
}

function redirect($page) {
	header("Location: $page");
	exit;
}

// Return the logged-in user's account, or send them to the login page.
function require_account($connect) {
	$account = isset($_SESSION['login_id']) ? db_row($connect,
		"SELECT d.* FROM holders_detail d
		 JOIN account_holders h ON h.holder_id = d.holder_id
		 JOIN login l ON l.id = h.login_id
		 WHERE l.id = ? AND l.status = 'active' AND h.status = 'active'",
		[$_SESSION['login_id']]) : null;
	if (!$account) {
		redirect('index.php');
	}
	return $account;
}
