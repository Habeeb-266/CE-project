<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: index.php"); // redirect to login if not logged in
    exit();
}
?>
<!DOCTYPE HTML>
<html>
<head>
    <meta charset="utf-8">
    <title>Leave Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="project.php">Leave Management</a>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
    </ul>
  </div>
</nav>

<!-- Hero Section -->
<header class="bg-light text-center p-5">
  <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>
  <p>This is your Leave Management Dashboard.</p>
</header>

<!-- Content Area -->
<div class="container py-5">
  <div class="row">
    <div class="col-md-4 mb-3">
      <div class="card shadow-sm p-3 text-center">
        <h4>Apply Leave</h4>
        <a href="employee/apply_leave.php" class="btn btn-primary mt-2">Apply Now</a>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="card shadow-sm p-3 text-center">
        <h4>Leave Status</h4>
        <a href="employee/view_leave_status.php" class="btn btn-success mt-2">View Status</a>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="card shadow-sm p-3 text-center">
        <h4>Profile</h4>
        <a href="employee/profile.php" class="btn btn-info mt-2">View Profile</a>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center p-3 mt-5">
  © <?php echo date("Y"); ?> Leave Management System. All rights reserved.
</footer>

<!-- Bootstrap JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
