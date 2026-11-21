<?php
require_once('config/config.php'); // session_start() is inside config.php

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=process_payment.php");
    exit;
}

// Make sure selected_books is set before payment
if (empty($_SESSION['selected_books'])) {
    header("Location: index.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$payment_method = $_POST['payment_method'] ?? '';

if ($payment_method !== 'esewa') {
    header("Location: checkout.php?error=Please select eSewa");
    exit;
}

// Calculate total price
$total_price = 0;
foreach ($_SESSION['selected_books'] as $book_id) {
    $book_id = (int)$book_id;
    $sql = "SELECT price FROM books WHERE id = ?";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, "i", $book_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($book = mysqli_fetch_assoc($result)) {
        $total_price += $book['price'];
    }
}

// Save order info in session for esewa_success.php
$order_id = uniqid("ORDER");
$_SESSION['order_id'] = $order_id;
$_SESSION['total_price'] = $total_price;   // ✅ important
$_SESSION['selected_books'] = $_SESSION['selected_books']; // ✅ ensure books persist

// Sandbox values
$product_code = ESEWA_PRODUCT_CODE;
$secret = ESEWA_SECRET_KEY;
$tax_amount = 0;
$total_amount = $total_price + $tax_amount;

// Build message string
$message = "total_amount={$total_amount},transaction_uuid={$order_id},product_code={$product_code}";
$signature = base64_encode(hash_hmac('sha256', $message, $secret, true));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Redirecting to eSewa...</title>
</head>
<body onload="document.forms['esewaForm'].submit();">
  <p>Redirecting to eSewa, please wait...</p>
  <form id="esewaForm" action="https://rc-epay.esewa.com.np/api/epay/main/v2/form" method="POST">
    <input type="hidden" name="amount" value="<?php echo $total_price; ?>">
    <input type="hidden" name="tax_amount" value="<?php echo $tax_amount; ?>">
    <input type="hidden" name="total_amount" value="<?php echo $total_amount; ?>">
    <input type="hidden" name="transaction_uuid" value="<?php echo $order_id; ?>">
    <input type="hidden" name="product_code" value="<?php echo $product_code; ?>">
    <input type="hidden" name="product_service_charge" value="0">
    <input type="hidden" name="product_delivery_charge" value="0">
    <input type="hidden" name="success_url" value="http://localhost/ebookshop/esewa_success.php">
    <input type="hidden" name="failure_url" value="http://localhost/ebookshop/esewa_failure.php">
    <input type="hidden" name="signed_field_names" value="total_amount,transaction_uuid,product_code">
    <input type="hidden" name="signature" value="<?php echo $signature; ?>">
  </form>
</body>
</html>