<?php
session_start();
if ($_SESSION['user_role'] != 'employee') {
    header("Location: ../login.php");
    exit();
}
include '../db.php'; // must define $con with mysql_connect

$id = (int)$_SESSION['user_id'];

// Fetch total leave balance
$balanceRes = mysql_query("SELECT balance FROM leave_balance WHERE employee_id=$id", $con) or die(mysql_error());
$balanceRow = mysql_fetch_assoc($balanceRes);
$balance = $balanceRow ? $balanceRow['balance'] : 0;

// Count pending leave applications
$pendingRes = mysql_query("SELECT COUNT(*) as count FROM apply_leave WHERE employee_id=$id AND status='Pending'", $con) or die(mysql_error());
$pendingRow = mysql_fetch_assoc($pendingRes);
$pending = $pendingRow ? $pendingRow['count'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Employee Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background: #f8f9fa; font-family: 'Nunito', sans-serif; }
    header { background: #0d6efd; color: #fff; padding: 20px; text-align: center; }
    .stat-card {
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      text-align: center;
      transition: transform 0.2s ease;
    }
    .stat-card:hover { transform: translateY(-5px); }
    .stat-card i { font-size: 2rem; margin-bottom: 10px; color: #0d6efd; }
    .quick-card {
      border: none;
      border-radius: 10px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.05);
      transition: transform 0.2s ease;
    }
    .quick-card:hover { transform: scale(1.03); }
    footer {
      background: #0d6efd;
      color: #fff;
      text-align: center;
      padding: 15px 0;
      margin-top: 50px;
    }
  </style>
</head>
<body>

<!-- Header -->
<header>
  <h2>Welcome to Employee Dashboard</h2>
  <p class="mb-0">Track your leaves and stay updated</p>
</header>

<main class="container my-5">

  <!-- Stat Cards -->
  <div class="row g-4 text-center mb-5">
    <div class="col-md-6">
      <div class="stat-card">
        <i class="bi bi-calendar-check"></i>
        <h5>Total Leave Balance</h5>
        <p class="display-6"><?php echo $balance; ?></p>
      </div>
    </div>
    <div class="col-md-6">
      <div class="stat-card">
        <i class="bi bi-hourglass-split"></i>
        <h5>Pending Applications</h5>
        <p class="display-6"><?php echo $pending; ?></p>
      </div>
    </div>
  </div>

  <!-- Quick Access -->
  <h4 class="mb-4">Quick Access</h4>
  <div class="row g-4 text-center">
    <div class="col-md-4">
      <a href="applyleavemod.php" class="text-decoration-none">
        <div class="card quick-card p-4">
          <i class="bi bi-pencil-square"></i>
          <h6 class="mt-2">Apply for Leave</h6>
        </div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="leave_balance.php" class="text-decoration-none">
        <div class="card quick-card p-4">
          <i class="bi bi-wallet2"></i>
          <h6 class="mt-2">View Balance</h6>
        </div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="status.php" class="text-decoration-none">
        <div class="card quick-card p-4">
          <i class="bi bi-list-check"></i>
          <h6 class="mt-2">Leave Status</h6>
        </div>
      </a>
    </div>
  </div>

  <!-- Logout -->
  <div class="text-end mt-5">
    <a href="../logout.php" class="btn btn-outline-danger">Logout</a>
  </div>

</main>

<footer>
  <p>© 2025 Employee Leave Management | Employee Panel</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
