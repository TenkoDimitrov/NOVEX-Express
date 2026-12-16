
<?php
require_once "includes/auth.php";
require_once "config/database.php";

// Shipment statistics
$total_shipments = $pdo->query(
    "SELECT COUNT(*) FROM shipments"
)->fetchColumn();

$in_transit = $pdo->query(
    "SELECT COUNT(*) FROM shipments
     WHERE current_status IN (
        'In Transit',
        'Arrived at Distribution Center',
        'Out for Delivery'
     )"
)->fetchColumn();

$delivered = $pdo->query(
    "SELECT COUNT(*) FROM shipments
     WHERE is_completed = 1"
)->fetchColumn();

$pending = $pdo->query(
    "SELECT COUNT(*) FROM shipments
     WHERE is_completed = 0
     AND current_status = 'Accepted at Office'"
)->fetchColumn();

$today_shipments = $pdo->query(
    "SELECT COUNT(*) FROM shipments
     WHERE DATE(created_at) = CURDATE()"
)->fetchColumn();

// Calculate delivery success rate
$delivery_rate = $total_shipments > 0
    ? round(($delivered / $total_shipments) * 100, 1)
    : 0;

// Count shipments by status
$status_query = $pdo->query(
    "SELECT current_status, COUNT(*) AS total
     FROM shipments
     GROUP BY current_status
     ORDER BY total DESC"
);

$status_statistics = $status_query->fetchAll();

// Latest shipments
$latest_shipments = $pdo->query(
    "SELECT * FROM shipments
     ORDER BY created_at DESC
     LIMIT 10"
)->fetchAll();

function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard - NOVEX Express</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav class="navbar">
    <div class="logo">📦 NOVEX Express</div>

    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="add_shipment.php">Add Shipment</a>
        <a href="manage_shipments.php">Manage Shipments</a>
        <a href="profile.php">My Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<main class="dashboard-container">

    <div class="dashboard-heading">
        <h1>Employee Dashboard</h1>
        <p>Welcome, <?php echo escape($_SESSION["employee_name"]); ?>!</p>
    </div>

    <!-- Statistics Cards -->
    <section class="stats-grid">

        <div class="stat-card">
            <h3>Total Shipments</h3>
            <p><?php echo (int)$total_shipments; ?></p>
        </div>

        <div class="stat-card">
            <h3>In Transit</h3>
            <p><?php echo (int)$in_transit; ?></p>
        </div>

        <div class="stat-card">
            <h3>Delivered</h3>
            <p><?php echo (int)$delivered; ?></p>
        </div>

        <div class="stat-card">
            <h3>Pending</h3>
            <p><?php echo (int)$pending; ?></p>
        </div>

        <div class="stat-card">
            <h3>Accepted Today</h3>
            <p><?php echo (int)$today_shipments; ?></p>
        </div>

        <div class="stat-card">
            <h3>Delivery Rate</h3>
            <p><?php echo $delivery_rate; ?>%</p>
        </div>

    </section>

    <!-- Shipment Status Report -->
    <section class="shipments-section">

        <h2>Shipment Status Report</h2>

        <?php if (count($status_statistics) > 0): ?>

            <div class="status-report">

                <?php foreach ($status_statistics as $stat): ?>

                    <div class="status-report-row">

                        <span>
                            <?php echo escape($stat["current_status"]); ?>
                        </span>

                        <strong>
                            <?php echo (int)$stat["total"]; ?>
                        </strong>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p>No shipment statistics available yet.</p>

        <?php endif; ?>

    </section>

    <!-- Latest Shipments -->
    <section class="shipments-section">

        <h2>Latest Shipments</h2>

        <?php if (count($latest_shipments) > 0): ?>

            <div class="table-wrapper">

                <table class="shipments-table">

                    <thead>
                        <tr>
                            <th>Tracking Number</th>
                            <th>Sender</th>
                            <th>Receiver</th>
                            <th>Status</th>
                            <th>Location</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($latest_shipments as $shipment): ?>

                            <tr>
                                <td>
                                    <?php echo escape($shipment["tracking_number"]); ?>
                                </td>

                                <td>
                                    <?php echo escape($shipment["sender_name"]); ?>
                                </td>

                                <td>
                                    <?php echo escape($shipment["receiver_name"]); ?>
                                </td>

                                <td>
                                    <span class="dashboard-status">
                                        <?php echo escape($shipment["current_status"]); ?>
                                    </span>
                                </td>

                                <td>
                                    <?php echo escape($shipment["current_location"]); ?>
                                </td>

                                <td>
                                    <?php echo escape($shipment["created_at"]); ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <p>No shipments have been registered yet.</p>

        <?php endif; ?>

    </section>

</main>

<footer class="footer">
    <p>&copy; 2026 NOVEX Express. All Rights Reserved.</p>
</footer>

</body>
</html>
