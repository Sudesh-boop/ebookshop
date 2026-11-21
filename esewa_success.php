<?php
require_once('config/config.php'); // session_start() is inside config.php

$user_id    = $_SESSION['user_id'] ?? null;
$cart_books = $_SESSION['selected_books'] ?? [];
$total_amount = $_SESSION['total_price'] ?? 0;

if ($user_id && !empty($cart_books)) {
    $last_purchase_id = null;

    foreach ($cart_books as $book_id) {
        $insertSQL = "
            INSERT INTO purchases
            (user_id, book_id, quantity, price, purchased_at, payment_method, created_at)
            VALUES (?, ?, 1, ?, NOW(), 'esewa', NOW())
        ";
        $insertStmt = mysqli_prepare($connection, $insertSQL);
        mysqli_stmt_bind_param($insertStmt, "iid", $user_id, $book_id, $total_amount);
        mysqli_stmt_execute($insertStmt);

        // capture last purchase_id for linking payment
        $last_purchase_id = mysqli_insert_id($connection);
    }

    // Insert into payments table with success message
    if ($last_purchase_id) {
        $payment_status = "success";
        $success_message = "Payment Successful via eSewa";
        $method = "esewa";

        $paymentSQL = "
            INSERT INTO payments (purchase_id, method, amount, status, success_message, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
        ";
        $paymentStmt = mysqli_prepare($connection, $paymentSQL);
        mysqli_stmt_bind_param($paymentStmt, "isdss", $last_purchase_id, $method, $total_amount, $payment_status, $success_message);
        mysqli_stmt_execute($paymentStmt);
    }

    unset($_SESSION['selected_books']); // clear cart
    header("Location: download.php?success=1");
    exit;
} else {
    // Log failed payment attempt
    $payment_status = "failed";
    $success_message = "Payment Failed via eSewa";
    $method = "esewa";

    $paymentSQL = "
        INSERT INTO payments (purchase_id, method, amount, status, success_message, created_at)
        VALUES (NULL, ?, ?, ?, ?, NOW())
    ";
    $paymentStmt = mysqli_prepare($connection, $paymentSQL);
    mysqli_stmt_bind_param($paymentStmt, "sdss", $method, $total_amount, $payment_status, $success_message);
    mysqli_stmt_execute($paymentStmt);

    header("Location: download.php?error=no_items");
    exit;
}
?>