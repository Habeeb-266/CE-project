<?php
session_start();
if ($_SESSION['user_role'] !== 'employee') {
    header("Location: ../login.php");
    exit();
}
include '../db.php'; // must define $con = mysql_connect(...);

// Employee ID
$id = (int)$_SESSION['user_id'];
$success = $error = "";

// Handle Delete Request
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    // Delete only if it belongs to this employee
    $check = mysql_query("SELECT id FROM apply_leave WHERE id=$deleteId AND employee_id=$id", $con);
    if (mysql_num_rows($check) > 0) {
        mysql_query("DELETE FROM apply_leave WHERE id=$deleteId", $con);
        $success = "Leave record deleted successfully.";
    } else {
        $error = "Invalid request or record not found.";
    }
}

// Run Query
$sql = "
    SELECT al.*, lt.type_name 
    FROM apply_leave al 
    JOIN leave_type lt ON al.leave_type_id = lt.id 
    WHERE al.employee_id = $id 
    ORDER BY al.applied_on DESC
";
$leaves = mysql_query($sql, $con) or die("Query failed: " . mysql_error());
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Leave Applications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .content-container {
            max-width: 1000px;
            margin: 60px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .badge-status {
            font-size: 0.9rem;
            padding: 0.45em 0.7em;
        }
    </style>
</head>
<body>

<div class="container content-container">
    <div class="header-section">
        <h3 class="mb-0">My Leave Applications</h3>
        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">← Back to Dashboard</a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if (mysql_num_rows($leaves) > 0) { ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>Leave Type</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Timing</th>
                        <th>Days</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($l = mysql_fetch_assoc($leaves)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($l['type_name']); ?></td>
                            <td><?php echo htmlspecialchars($l['from_date']); ?></td>
                            <td><?php echo htmlspecialchars($l['to_date']); ?></td>
                            <td>
                                <?php
                                if ($l['is_half_day']) {
                                    echo ucfirst($l['half_day_slot']) . " (Half Day)";
                                } else {
                                    echo "Full Day";
                                }
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($l['days']); ?></td>
                            <td>
                                <?php
                                    $status = strtolower($l['status']);
                                    if ($status == 'approved') {
                                        $badgeClass = 'success';
                                    } elseif ($status == 'rejected') {
                                        $badgeClass = 'danger';
                                    } else {
                                        $badgeClass = 'warning';
                                    }
                                ?>
                                <span class="badge bg-<?php echo $badgeClass; ?> badge-status">
                                    <?php echo ucfirst($l['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="?delete=<?php echo $l['id']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this leave record?');">
                                   Delete
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <p class="text-muted">No leave applications found.</p>
    <?php } ?>
</div>

</body>
</html>
