<?php
require_once('config/config.php');

$redirect = $_GET['redirect'] ?? 'index.php';
$allowed_redirects = ['checkout.php','index.php','books.php','categories.php'];
if (!in_array($redirect, $allowed_redirects, true)) {
    $redirect = 'index.php';
}

$err = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Email
    if (isset($_POST['email']) && !empty($_POST['email']) && trim($_POST['email'])) {
        $email = trim($_POST['email']);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $err['email'] = "Enter valid email";
        }
    } else {
        $err['email'] = "Enter email";
    }

    // Password
    if (isset($_POST['password']) && !empty($_POST['password']) && trim($_POST['password'])) {
        $password = $_POST['password'];
    } else {
        $err['password'] = "Enter password";
    }

    // If no errors, check DB
    if (empty($err)) {
        $stmt = mysqli_prepare($connection, "SELECT id, password FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($res);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header("Location: ".$redirect);
            exit;
        } else {
            $err['general'] = "Invalid email or password.";
        }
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
  }
  h2 { text-align:center; margin-bottom:20px; }
  label { font-weight:bold; display:block; margin-top:10px; }
  input[type="email"], input[type="password"] {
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
  .switch-link { text-align:center; margin-top:15px; font-size:18px;}
  .switch-link a { color:#007BFF; text-decoration:none; font-size:18px;}
</style>

<div class="fs-auth-box">
  <h2>Login</h2>
  <form method="post">
    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    <?php if (!empty($err['email'])) echo "<div class='error'>{$err['email']}</div>"; ?>

    <label>Password:</label>
    <input type="password" name="password">
    <?php if (!empty($err['password'])) echo "<div class='error'>{$err['password']}</div>"; ?>

    <button type="submit" class="fs-view-btn">Login</button>
  </form>

  <?php if (!empty($err['general'])) echo "<div class='error'>{$err['general']}</div>"; ?>

  <div class="switch-link">
    Don’t have an account? <a href="register.php?redirect=<?= urlencode($redirect) ?>">Register here</a>
  </div>
  <div class="switch-link">
  <a href="forgot_password.php">Forgot your password?</a>
</div>

</div>

<?php include('reuse_front/footer.php'); ?>