<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit;
}

require_once 'functions.php';

// --- FILTER INPUTS ---
$from_date = $_GET['from_date'] ?? null;
$to_date   = $_GET['to_date'] ?? null;
$name      = $_GET['search_name'] ?? null;

// If any filter is used, override today’s auto-filter
if ($from_date || $to_date || $name) {
    // Ensure both dates are provided for date range
    if ($from_date && $to_date) {
        $today_visitors = getVisitors($from_date, $to_date, $name);
    } else {
        // If date range not complete, ignore dates and just search by name
        $today_visitors = getVisitors(null, null, $name);
    }
} else {
    // Default: today only
    $today_visitors = getVisitors();
}

// Get today stats
$stats = getStats();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>

<body>
<div class="container mt-4">

    <div class="d-flex justify-content-between">
        <h3>Welcome, <?= $_SESSION['fullname']; ?>!</h3>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

    <a href="add_visitor.php" class="btn btn-primary mt-3">New Visitor</a>

    <!-- ====================== FILTER FORM ====================== -->
    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            <strong>Search & Filter Visitors</strong>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">

                <!-- Date From -->
                <div class="col-md-3">
                    <label class="form-label">From Date</label>
                    <input type="date" name="from_date"
                           class="form-control"
                           value="<?= htmlspecialchars($from_date); ?>">
                </div>

                <!-- Date To -->
                <div class="col-md-3">
                    <label class="form-label">To Date</label>
                    <input type="date" name="to_date"
                           class="form-control"
                           value="<?= htmlspecialchars($to_date); ?>">
                </div>

                <!-- Name Search -->
               
                <!-- Buttons -->
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-100 me-2">Filter</button>
                    <a href="dashboard.php" class="btn btn-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>
    <!-- ====================== END FILTER FORM ====================== -->

    <h4 class="mt-4">
        Visitor List
        <?php if ($from_date && $to_date): ?>
            <small class="text-muted">(<?= $from_date ?> to <?= $to_date ?>)</small>
        <?php endif; ?>
    </h4>

    <!-- Visitor Table -->
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Date</th>
            <th>Last Name</th>
            <th>First Name</th>
            <th>Contact</th>
            <th>Address</th>
            <th>School/Office</th>
            <th>Purpose</th>
            <th>Time</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php if (empty($today_visitors)): ?>
            <tr><td colspan="9" class="text-center text-muted">No visitors found.</td></tr>
        <?php endif; ?>

        <?php foreach ($today_visitors as $v): ?>
            <tr>
                <td><?= date("d M Y", strtotime($v['visit_date'])); ?></td>
                <td><?= $v['last_name']; ?></td>
                <td><?= $v['first_name']; ?></td>
                <td><?= $v['contact']; ?></td>
                <td><?= $v['address']; ?></td>
                <td><?= $v['school_office']; ?></td>
                <td><?= ucfirst($v['purpose']); ?></td>
                <td><?= date("h:i A", strtotime($v['visit_time'])); ?></td>
                <td>
                    <a href="delete_visitor.php?id=<?= $v['id']; ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Delete this visitor record?');">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- STATISTICS -->
    <div class="row text-center mt-4">
        <div class="col-md-4">
            <div class="p-3 border rounded bg-light">
                <h4>TODAY</h4>
                <span class="fs-1"><?= $stats['total']; ?></span>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-3 border rounded bg-light">
                <h4>EXAM</h4>
                <span class="fs-1"><?= $stats['exam']; ?></span>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-3 border rounded bg-light">
                <h4>OTHERS</h4>
                <span class="fs-1"><?= $stats['others']; ?></span>
            </div>
        </div>
    </div>

</div>
</body>
</html>
