<?php

require_once 'helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	redirect('userregister.php');
}

function register_error($message) {
	echo "<h3>" . e($message) . "</h3>";
	echo "<a href='userregister.php'>Click here to go back</a>";
	exit;
}

$fname = post('fname');
$lname = post('lname');
$Address1 = post('Address1');
$Address2 = post('Address2');
$state = post('state');
$zipcode = post('zipcode');
$account_type = post('account_type');
$security_question = post('security_questions');
$answer = post('answer');
$phone = post('phone');
$username = post('username');
// Passwords are not trimmed: spaces are allowed in them.
$password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
$cpassword = isset($_POST['cpassword']) ? $_POST['cpassword'] : '';

if (!csrf_valid()) {
	register_error('Your form has expired. Please try again.');
}
if (in_array('', [$fname, $lname, $Address1, $state, $zipcode, $answer, $phone], true)) {
	register_error('Please fill in every field.');
}
if (max(array_map('strlen', [$fname, $lname, $Address1, $Address2, $state, $username])) > 255
	|| strlen($zipcode) > 20 || strlen($phone) > 30) {
	register_error('One of the fields is too long.');
}
if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
	register_error('Please enter a valid email address as your user name.');
}
// bcrypt ignores everything after 72 bytes.
if (strlen($password) < 8 || strlen($password) > 72) {
	register_error('Your password must be between 8 and 72 characters long.');
}
if ($password !== $cpassword) {
	register_error('The two passwords do not match.');
}
if (!in_array($account_type, ['Savings', 'Checking'], true)) {
	register_error('Please select an account type.');
}
if (!ctype_digit($security_question) || !db_row($connect, "SELECT ID FROM security_question WHERE ID = ?", [$security_question])) {
	register_error('Please select a security question.');
}

$connect->begin_transaction();
try {
	db_query($connect, "INSERT INTO login (username, passcode, usertype, status) VALUES (?, ?, 'user', 'active')",
		[$username, password_hash($password, PASSWORD_BCRYPT)]);
	$login_id = $connect->insert_id;

	db_query($connect,
		"INSERT INTO account_holders (first_name, Last_name, address1, address2, state, zip_code, phone, email, login_id, status)
		 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'active')",
		[$fname, $lname, $Address1, $Address2, $state, $zipcode, $phone, $username, $login_id]);
	$holder_id = $connect->insert_id;

	db_query($connect,
		"INSERT INTO holders_detail (holder_id, account_type, IFSC_code, security_question_id, answer, initial_deposit, current_balance, last_transaction_date, last_transaction_amount)
		 VALUES (?, ?, 'ABM000123', ?, ?, 0, 0, ?, 0)",
		[$holder_id, $account_type, $security_question, password_hash(strtolower($answer), PASSWORD_BCRYPT), date('Y-m-d')]);

	// Based on the row's own id, so two people registering at once can't get the same number.
	$detail_id = $connect->insert_id;
	$bank_account_number = 90000 + $detail_id;
	db_query($connect, "UPDATE holders_detail SET account_number = ? WHERE detail_id = ?", [$bank_account_number, $detail_id]);
	$connect->commit();
} catch (Throwable $e) {
	$connect->rollback();
	if ($e instanceof mysqli_sql_exception && $e->getCode() === 1062) { // duplicate user name
		register_error('That user name is already registered.');
	}
	throw $e;
}

echo "<h3>Hi " . e($fname) . " You Successfully Created your Account</h3>";
echo "<p>Your Account Number is : $bank_account_number</p>";
echo "<a href='index.php'>Click here to Login</a>";
