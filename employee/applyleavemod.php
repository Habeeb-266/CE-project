<?php
session_start();
if ($_SESSION['user_role'] !== 'employee') {
    header("Location: ../login.php");
    exit();
}
include '../db.php'; // mysql_connect + mysql_select_db ($con)

$id = (int)$_SESSION['user_id'];
$success = $error = "";

// Fetch balance leave
$tobalRes = mysql_query("SELECT balance FROM leave_balance WHERE employee_id=$id", $con) or die(mysql_error());
$tobalRow = mysql_fetch_assoc($tobalRes);
$tobal = $tobalRow ? $tobalRow['balance'] : 0;

// Handle leave application
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['apply'])) {
    $type   = (int)$_POST['leave_type'];
    $from   = mysql_real_escape_string($_POST['from_date']);
    $to     = mysql_real_escape_string($_POST['to_date']);
    $timing = mysql_real_escape_string($_POST['timing']); // full/morning/afternoon
    $reason = mysql_real_escape_string($_POST['reason']);

    $is_half_day   = 0;
    $half_day_slot = "NULL";
    $days = 0;

    $diffDays = (strtotime($to) - strtotime($from)) / (60*60*24) + 1;

    if ($timing === 'full') {
        // Full-day leave
        $days = $diffDays;

    } elseif ($timing === 'morning' || $timing === 'afternoon') {
        $is_half_day   = 1;
        $half_day_slot = "'$timing'";

        if ($from === $to) {
            // Single day half leave
            $days = 0.5;
        } else {
            // Multi-day with half leave
            $days = ($diffDays - 1) + 0.5; 
            // Example: 3 days with half-day → (3-1) + 0.5 = 2.5
        }
    }

    // --- Check for overlapping leave dates ---
    $checkOverlap = mysql_query("
        SELECT * FROM apply_leave 
        WHERE employee_id = $id 
          AND (
              (from_date <= '$to' AND to_date >= '$from')
          )
    ", $con);

    if (mysql_num_rows($checkOverlap) > 0) {
        $error = "You have already applied for leave during the selected dates.";
    } else {
        // ✅ --- Fetch leave type name ---
        $leaveTypeQuery = mysql_query("SELECT type_name FROM leave_type WHERE id = $type", $con);
        $leaveTypeData = mysql_fetch_assoc($leaveTypeQuery);
        $leaveTypeName = strtolower(trim($leaveTypeData['type_name']));

        // ✅ --- Apply rule for minimum 3 days if Medical Leave ---
        if ($leaveTypeName === 'medical leave' && $days < 3) {
            $error = "Medical Leave must be for at least 3 days.";
        } else {
            // Proceed with insertion if no overlap and rules satisfied
            $sql = "INSERT INTO apply_leave 
                    (employee_id, leave_type_id, from_date, to_date, reason, is_half_day, half_day_slot, days) 
                    VALUES ($id, $type, '$from', '$to', '$reason', $is_half_day, $half_day_slot, $days)";

            if (mysql_query($sql, $con)) {
                $success = "Leave application submitted successfully.";
            } else {
                $error = "Failed to apply for leave. Please try again. " . mysql_error();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Apply for Leave</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f8; }
        .form-container {
            max-width: 600px;
            margin: 60px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
        .form-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>

<div class="container form-container">
    <div class="form-header">
        <h3>Apply for Leave</h3>
        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">← Back to Dashboard</a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="leave_type" class="form-label">Leave Type</label>
            <select class="form-select" id="leave_type" name="leave_type" required>
                <option value="">-- Select Type --</option>
                <?php
                $types = mysql_query("SELECT * FROM leave_type", $con) or die(mysql_error());
                while ($t = mysql_fetch_assoc($types)) {
                    echo "<option value='{$t['id']}'>{$t['type_name']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="from_date" class="form-label">From Date</label>
            <input type="date" class="form-control" id="from_date" name="from_date" required>
        </div>

        <div class="mb-3">
            <label for="to_date" class="form-label">To Date</label>
            <input type="date" class="form-control" id="to_date" name="to_date" required>
        </div>

        <div class="mb-3">
            <label for="timing" class="form-label">Leave Timing</label>
            <select class="form-select" id="timing" name="timing" required>
                <option value="full">Full Day</option>
                <option value="morning">Half Day - Morning</option>
                <option value="afternoon">Half Day - Afternoon</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="reason" class="form-label">Reason</label>
            <textarea class="form-control" id="reason" name="reason" rows="4" required></textarea>
        </div>

        <div class="d-grid">
            <button type="submit" name="apply" class="btn btn-primary">Submit Leave Request</button>
        </div>
    </form>
</div>

</body>
</html>
