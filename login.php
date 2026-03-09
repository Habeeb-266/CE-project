<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require('db.php'); // your old mysql_* connection

$error = "";

// Fallback for old PHP without password_verify
if (!function_exists('password_verify')) {
    function password_verify($password, $hash) {
        // bcrypt hash check
        if (substr($hash, 0, 4) === '$2y$' || substr($hash, 0, 4) === '$2a$') {
            return crypt($password, $hash) === $hash;
        }
        // fallback plaintext check
        return $password === $hash;
    }
}

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // --- Admin login check ---
    $adminQuery = mysql_query("SELECT * FROM admin WHERE username='" . mysql_real_escape_string($username) . "'");
    if ($adminQuery && mysql_num_rows($adminQuery) == 1) {
        $admin = mysql_fetch_assoc($adminQuery);
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['user_id'] = $admin['id'];
            $_SESSION['user_role'] = 'admin';
            header("Location: admin/dashboard.php");
            exit();
        }
    }

    // --- Employee login check ---
    $empQuery = mysql_query("SELECT * FROM employee WHERE username='" . mysql_real_escape_string($username) . "'");
    if ($empQuery && mysql_num_rows($empQuery) == 1) {
        $emp = mysql_fetch_assoc($empQuery);
        if ($emp) {
            // Verify with crypt (same salt mechanism used at insert time)
            if ($emp['password'] === crypt($password, $emp['password'])) {
                $_SESSION['user_id'] = $emp['id'];
                $_SESSION['user_role'] = 'employee';
                header("Location: employee/dashboard.php");
                exit();
            }
        }
    }

    $error = "Invalid username or password!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Leave Management System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background-color: #f8f9fa;
      margin: 0;
    }
    .login-container {
      display: flex;
      width: 900px;
      max-width: 100%;
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .login-form {
      flex: 1;
      padding: 40px;
    }
    .login-form h3 {
      font-weight: 700;
    }
    .login-form p {
      margin-bottom: 30px;
      color: #6c757d;
    }
    .login-image {
      flex: 1;
      background-color: #2b7a78;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #fff;
      flex-direction: column;
      padding: 20px;
    }
    .login-image i {
      font-size: 80px;
      margin-bottom: 20px;
    }
    .login-image h4 {
      margin-top: 10px;
      font-weight: 700;
    }
  </style>
</head>
<body>

<div class="login-container">
  <!-- Left side form -->
  <div class="login-form">
    <h3 class="text-center">Login</h3>
    <p class="text-center">Leave Management System</p>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger text-center"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" id="username" name="username" class="form-control" required placeholder="Enter username">
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" required placeholder="Enter password">
      </div>
      <div class="d-grid">
        <button type="submit" name="login" class="btn btn-primary">Login</button>
      </div>
      <div class="text-center mt-3">
        <a href="index.php" class="text-decoration-none">&larr; Back to Home</a>
      </div>
    </form>
  </div>

  <!-- Right side image/info -->
  <div class="login-image">
    <i class="bi bi-calendar-check"></i>
    <h4>Leave</h4>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
