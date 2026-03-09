<?php 
session_start();

if ($_SESSION['user_role'] !== 'employee') {
    header("Location: ../login.php");
    exit();
}

include '../db.php'; // must define $con with mysql_connect + mysql_select_db

$id = (int)$_SESSION['user_id'];

// Fetch leave types
$leaveTypes = mysql_query("SELECT id, type_name, max_days FROM leave_type", $con) or die(mysql_error());

$leaveData = array();
$total = 0;

while ($lt = mysql_fetch_assoc($leaveTypes)) {
    $leaveTypeId = $lt['id'];
    $typeName   = $lt['type_name'];
    $maxDays    = $lt['max_days'];

    // Calculate total approved leave days (using 'days' column to handle half-day too)
    $approved = mysql_query("
        SELECT SUM(days) AS days_taken
        FROM apply_leave
        WHERE employee_id = $id 
          AND leave_type_id = $leaveTypeId 
          AND status = 'approved'
    ", $con) or die(mysql_error());

    $takenRow = mysql_fetch_assoc($approved);
    $daysTaken = $takenRow && $takenRow['days_taken'] ? (float)$takenRow['days_taken'] : 0;

    $balance = $maxDays - $daysTaken;
    $total  += $balance;

    $leaveData[] = array(
        'type_name' => $typeName,
        'max_days'  => $maxDays,
        'taken'     => $daysTaken,
        'balance'   => max(0, $balance)
    );
}

// Update into leave_balance
$leavebal = mysql_query("SELECT employee_id FROM leave_balance WHERE employee_id = $id", $con) or die(mysql_error());

if (mysql_num_rows($leavebal) == 0) {
    mysql_query("INSERT INTO leave_balance (employee_id, balance) VALUES ($id, $total)", $con) or die(mysql_error());
} else {
    mysql_query("UPDATE leave_balance SET balance = $total WHERE employee_id = $id", $con) or die(mysql_error());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Leave Balances</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .content-container {
            max-width: 750px;
            margin: 60px auto;
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .table thead { background-color: #0d6efd; color: #fff; }
        .header-section {
            display: flex; justify-content: space-between;
            align-items: center; margin-bottom: 25px;
        }
        .summary-box {
            background: #e9f5ff; border-left: 5px solid #0d6efd;
            padding: 12px 20px; border-radius: 6px; margin-bottom: 20px;
        }
        .summary-box strong { color: #0d6efd; font-size: 1.2rem; }
    </style>
</head>
<body>

<div class="container content-container">
    <div class="header-section">
        <h3 class="mb-0">Leave Balances</h3>
        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">← Back to Dashboard</a>
    </div>

    <?php if (count($leaveData) > 0) { ?>
        <div class="summary-box">
            <span>Total Leave Balance: <strong><?php echo $total; ?> Days</strong></span>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Leave Type</th>
                        <th>Allowed (Days)</th>
                        <th>Taken (Days)</th>
                        <th>Remaining (Days)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($leaveData as $b) { ?>
                        <tr class="<?php echo ($b['balance'] < 3 ? 'table-warning' : ''); ?>">
                            <td><?php echo htmlspecialchars($b['type_name']); ?></td>
                            <td><?php echo $b['max_days']; ?></td>
                            <td><?php echo $b['taken']; ?></td>
                            <td><strong><?php echo $b['balance']; ?></strong></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <p class="text-muted">No leave balances found.</p>
    <?php } ?>
</div>

</body>
</html>
