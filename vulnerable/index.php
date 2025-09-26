<?php
session_start();

// Khởi tạo balance nếu chưa có
if (!isset($_SESSION['balance'])) {
    $_SESSION['balance'] = 1000;
}
$balance = $_SESSION['balance'];
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Vulnerable App</title></head>
<body>
<h2>Bank demo (vulnerable to CSRF)</h2>
<p>Số dư hiện tại: <strong><?= htmlspecialchars($balance) ?></strong></p>

<form method="post" action="action.php">
    <!-- Không có CSRF token ở đây => vulnerable -->
    Số tiền chuyển (âm để rút): <input type="number" name="amount" value="0"><br><br>
    <button type="submit">Thực hiện</button>
</form>

</body>
</html>
