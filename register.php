<?php
require_once('config/config.php');

$redirect = $_GET['redirect'] ?? 'index.php';
$allowed_redirects = ['checkout.php','index.php','books.php','categories.php'];
if (!in_array($redirect, $allowed_redirects, true)) {
    $redirect = 'index.php';
}

$err = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Name
    if (isset($_POST['name']) && !empty($_POST['name']) && trim($_POST['name'])) {
        $name = trim($_POST['name']);
        if (!preg_match("/^[A-Za-z]+(?:[ '-][A-Za-z]+)*$/", $name)) {
            $err['name'] = "Enter valid name";
        }
    } else {
        $err['name'] = "Enter name";
    }

    // Email
    if (isset($_POST['email']) && !empty($_POST['email']) && trim($_POST['email'])) {
        $email = trim($_POST['email']);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $err['email'] = "Enter valid email";
        }
    } else {
        $err['email'] = "Enter email";
    }
        /// Address
    if (isset($_POST['address']) && !empty(trim($_POST['address']))) {
        $address = trim($_POST['address']);
    } else {
        $err['address'] = "Enter address";
    }

    // Phone
    if (isset($_POST['phone']) && !empty(trim($_POST['phone']))) {
        $phone = trim($_POST['phone']);
        if (!preg_match("/^[0-9]{7,15}$/", $phone)) {
            $err['phone'] = "Enter valid phone number";
        }
    } else {
        $err['phone'] = "Enter phone number";
    }
    

    // Password
    if (isset($_POST['password']) && !empty($_POST['password']) && trim($_POST['password'])) {
        $password = $_POST['password'];
        if (strlen($password) < 6) {
            $err['password'] = "Password must be at least 6 characters";
        }
    } else {
        $err['password'] = "Enter password";
    }

    // Confirm Password
    if (isset($_POST['confirm']) && !empty($_POST['confirm']) && trim($_POST['confirm'])) {
        $confirm = $_POST['confirm'];
        if ($confirm !== $password) {
            $err['confirm'] = "Passwords do not match";
        }
    } else {
        $err['confirm'] = "Confirm your password";
    }

    // If no errors, insert user
    if (empty($err)) {
        $check = mysqli_prepare($connection, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        $res = mysqli_stmt_get_result($check);
        if ($res && mysqli_fetch_assoc($res)) {
            $err['general'] = "Email already registered. Please login.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
           $stmt = mysqli_prepare($connection, "INSERT INTO users (name, email, address, phone, password) VALUES (?, ?, ?, ?, ?)");
           mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $address, $phone, $hash);
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['user_id'] = mysqli_insert_id($connection);
                header("Location: ".$redirect);
                exit;
            } else {
                $err['general'] = "Registration failed. Try again.";
            }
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
  h2 { text-align: center; margin-bottom: 20px; }
  label { font-weight: bold; display: block; margin-top: 10px; }
  input[type="text"], input[type="email"], input[type="password"] {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
  }
  .fs-view-btn {
    background: #007BFF;
    color: white;
    font-weight: bold;
    padding: 10px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    width: 100%;
    margin-top: 10px;
  }
  .fs-view-btn:hover { background: #0056b3; }
  .error { color: red; font-size: 14px; margin-top: 5px; }
  .switch-link { text-align: center; margin-top: 15px; }
  .switch-link a { color: #007BFF; text-decoration: none; }
</style>

<div class="fs-auth-box">
  <h2>Register</h2>
  <form method="post">
    <label>Name:</label>
    <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
    <?php if (!empty($err['name'])) echo "<div class='error'>{$err['name']}</div>"; ?>

    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    <?php if (!empty($err['email'])) echo "<div class='error'>{$err['email']}</div>"; ?>

    <label>Address:</label>
         <input type="text" name="address" value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">
          <?php if (!empty($err['address'])) echo "<div class='error'>{$err['address']}</div>"; ?>

            <label>Phone Number:</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
            <?php if (!empty($err['phone'])) echo "<div class='error'>{$err['phone']}</div>"; ?>

    <label>Password:</label>
    <input type="password" name="password">
    <?php if (!empty($err['password'])) echo "<div class='error'>{$err['password']}</div>"; ?>

    <label>Confirm Password:</label>
    <input type="password" name="confirm">
    <?php if (!empty($err['confirm'])) echo "<div class='error'>{$err['confirm']}</div>"; ?>

    <button type="submit" class="fs-view-btn">Register</button>
  </form>

  <?php if (!empty($err['general'])) echo "<div class='error'>{$err['general']}</div>"; ?>

  <div class="switch-link">
    Already a user? <a href="login.php?redirect=<?= urlencode($redirect) ?>">User Login</a>
  </div>
</div>

<?php include('reuse_front/footer.php'); ?>