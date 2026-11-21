<?php
require_once('config/config.php');

$err = [];
$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['email'])) {
        $email = trim($_POST['email']);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $err['email'] = "Enter a valid email.";
        } else {
            // Check if email exists in DB
            $stmt = mysqli_prepare($connection, "SELECT id FROM users WHERE email = ?");
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $user = mysqli_fetch_assoc($res);

            if ($user) {
                // Normally: generate reset token, save to DB, send email
                // For now, just show success message
                $msg = "Password reset instructions have been sent to your email.";
            } else {
                $err['general'] = "No account found with that email.";
            }
        }
    } else {
        $err['email'] = "Enter your email.";
    }
}

include('reuse_front/header.php');
?>

<style>
  .fs-auth-box {
    width: 400px;
    margin: 60px auto;
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 0 10px #000;
    font-size:18px;
  }
  h2 { 
    text-align:center;
     margin-bottom:20px; }
  label {
     font-weight:bold; 
     display:block; margin-top:10px; }
  input[type="email"] {
    width:100%; padding:10px; margin-top:5px; margin-bottom:10px;
    border:1px solid #ccc; border-radius:5px;
  }
  .fs-view-btn {
    background:#007BFF; color:#fff; font-weight:bold;
    padding:10px; border:none; border-radius:5px;
    cursor:pointer; width:100%; margin-top:10px;
  }
  .fs-view-btn:hover { background:#0056b3; }
  .error { color:red; font-size:14px; margin-top:5px; }
  .success { color:green; font-size:14px; margin-top:10px; text-align:center; }
  .switch-link { text-align:center; margin-top:15px; }
  .switch-link a { color:#007BFF; text-decoration:none; }
</style>

<div class="fs-auth-box">
  <h2>Forgot Password</h2>
  <form method="post">
    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    <?php if (!empty($err['email'])) echo "<div class='error'>{$err['email']}</div>"; ?>

    <button type="submit" class="fs-view-btn">Send Reset Link</button>
  </form>

  <?php if (!empty($err['general'])) echo "<div class='error'>{$err['general']}</div>"; ?>
  <?php if (!empty($msg)) echo "<div class='success'>{$msg}</div>"; ?>

  <div class="switch-link">
    <a href="login.php">Back to Login</a>
  </div>
</div>

<?php include('reuse_front/footer.php'); ?>