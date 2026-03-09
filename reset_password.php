<?php
// -------------------- SESSION --------------------
session_start();

// -------------------- DATABASE --------------------
include 'db.php'; // make sure $con is available

// -------------------- SANITIZE --------------------
function sanitize($str) {
    return mysql_real_escape_string(trim($str));
}

// -------------------- RESET PASSWORD --------------------
if (isset($_POST['reset'])) {
    $token    = sanitize($_POST['token']);
    $password = sanitize($_POST['password']);

    if ($token && $password) {
        // Hash password
        $hashed = crypt($password, '$2a$12$' . substr(md5(rand()), 0, 22));

        // Update employee password
        $q = mysql_query("UPDATE employee SET password='$hashed', reset_token='' WHERE reset_token='$token'", $con);

        if (mysql_affected_rows($con) > 0) {
            echo "<div style='color:green; text-align:center; margin-top:20px;'>Password updated successfully! You can now <a href='login.php'>login</a>.</div>";
        } else {
            echo "<div style='color:red; text-align:center; margin-top:20px;'>Invalid or expired token.</div>";
        }
    }
}

// -------------------- SHOW RESET FORM --------------------
if (isset($_GET['token'])) {
    $token = sanitize($_GET['token']);
    $check = mysql_query("SELECT id FROM employee WHERE reset_token='$token' LIMIT 1", $con);

    if (mysql_num_rows($check) > 0) {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Reset Password</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
        </head>
        <body class="bg-light">
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="card p-4 shadow-sm">
                        <h3 class="mb-3">Reset Password</h3>
                        <form method="POST">
                            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                            <div class="mb-3">
                                <label>New Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" name="reset" class="btn btn-primary w-100">Update Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        </body>
        </html>
        <?php
    } else {
        echo "<div style='color:red; text-align:center; margin-top:20px;'>Invalid or expired link.</div>";
    }
}
?>
