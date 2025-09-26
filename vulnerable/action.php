<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Method not allowed";
    exit;
}

// Lấy amount từ POST
$amount = isset($_POST['amount']) ? (int)$_POST['amount'] : 0;

// Đơn giản: cộng trừ vào session balance
if (!isset($_SESSION['balance'])) {
    $_SESSION['balance'] = 1000;
}
$_SESSION['balance'] += $amount;

echo "Done. New balance: " . $_SESSION['balance'] . "<br>";
echo '<a href="index.php">Back</a>';
