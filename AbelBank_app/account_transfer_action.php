<?php

require_once 'helpers.php';

$account = require_account($connect);

// Move the money. Returns an error message, or null if it worked.
// The sender and balances come from the database, never from the form.
function transfer($connect, $sender_id, $beneficiaryacc, $amount) {
	if (!preg_match('/^\d{1,9}(\.\d{1,2})?$/', $amount) || (float) $amount <= 0) {
		return 'Please enter an amount greater than 0, with at most 2 decimal places.';
	}
	$recipient = ctype_digit($beneficiaryacc) ? db_row($connect,
		"SELECT d.detail_id FROM holders_detail d
		 JOIN account_holders h ON h.holder_id = d.holder_id
		 WHERE d.account_number = ? AND h.status = 'active'", [$beneficiaryacc]) : null;
	if (!$recipient) {
		return 'Invalid account number. Please check it and try again.';
	}
	$recipient_id = $recipient['detail_id'];
	if ($recipient_id == $sender_id) {
		return 'You cannot transfer money to your own account.';
	}

	$connect->begin_transaction();
	try {
		// Lock both accounts, always in the same order, so transfers can't clash.
		db_query($connect, "SELECT detail_id FROM holders_detail WHERE detail_id IN (?, ?) ORDER BY detail_id FOR UPDATE",
			[$sender_id, $recipient_id])->get_result();

		$date = date('Y-m-d');
		$debit = db_query($connect,
			"UPDATE holders_detail SET current_balance = current_balance - ?, last_transaction_date = ?, last_transaction_amount = ?, transaction_type = 'transfer'
			 WHERE detail_id = ? AND current_balance >= ?",
			[$amount, $date, $amount, $sender_id, $amount]);
		if ($debit->affected_rows !== 1) {
			$connect->rollback();
			return 'You do not have enough money for this transfer.';
		}
		db_query($connect,
			"UPDATE holders_detail SET current_balance = current_balance + ?, last_transaction_date = ?, last_transaction_amount = ?, transaction_type = 'deposit'
			 WHERE detail_id = ?",
			[$amount, $date, $amount, $recipient_id]);
		db_query($connect,
			"INSERT INTO account_activity (transaction_type, amount, detail_id, activity_date, status) VALUES ('transfer', ?, ?, ?, 'active')",
			[$amount, $sender_id, $date]);
		db_query($connect,
			"INSERT INTO account_account_details (depositer_detail_id, recipient_detail_id, account_activity_id, status) VALUES (?, ?, ?, 'active')",
			[$sender_id, $recipient_id, $connect->insert_id]);
		$connect->commit();
	} catch (Throwable $e) {
		$connect->rollback();
		throw $e;
	}
	return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$beneficiaryacc = post('beneficiaryacc');
	$error = csrf_valid()
		? transfer($connect, $account['detail_id'], $beneficiaryacc, post('amount'))
		: 'Your form has expired. Please try again.';
	$_SESSION['transfer_result'] = ['error' => $error, 'to' => $beneficiaryacc];
	// Redirect, so refreshing the result page can't send the money twice.
	redirect('account_transfer_action.php');
}

if (empty($_SESSION['transfer_result'])) {
	redirect('account_to_account.php');
}
$transfer = $_SESSION['transfer_result'];
unset($_SESSION['transfer_result']);

if ($transfer['error'] === null) {
	echo "<h3>Hi Successfully Transferred Amount</h3>";
	echo "<p>Account Number: " . e($account['account_number']) . " To " . e($transfer['to']) . " Account Type: " . e($account['account_type']) . "</p>";
	echo "<p>Your Current Balance is : $" . e($account['current_balance']) . "</p>";
} else {
	echo "<h3>" . e($transfer['error']) . "</h3>";
	echo "<p><a href='account_to_account.php'>Try again</a></p>";
}
echo "<a href='home.php'>Click here to Home</a>";
