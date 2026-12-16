
<?php

require_once "config/database.php";

// Get tracking number from the URL
$tracking_number = trim($_GET['tracking_number'] ?? '');

$shipment = null;
$history = [];

if ($tracking_number !== '') {

    // Search for shipment
    $sql = "SELECT * FROM shipments WHERE tracking_number = :tracking_number";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'tracking_number' => $tracking_number
    ]);

    $shipment = $stmt->fetch();

    // If shipment exists, retrieve its history
    if ($shipment) {

        $history_sql = "
            SELECT *
            FROM shipment_status_history
            WHERE shipment_id = :shipment_id
            ORDER BY event_time DESC, id DESC
        ";

        $history_stmt = $pdo->prepare($history_sql);

        $history_stmt->execute([
            'shipment_id' => $shipment['id']
        ]);

        $history = $history_stmt->fetchAll();
    }
}

// Helper function to safely display database content
function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Track Shipment - NOVEX Express</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <!-- NAVIGATION -->
    <nav class="navbar">

        <div class="logo">
            📦 NOVEX Express
        </div>

        <div>
            <a href="index.php">Home</a>
            <a href="index.php#features">Services</a>
            <a href="login.php">Employee Login</a>
        </div>

    </nav>


    <section class="tracking-page">

        <h1>Shipment Tracking</h1>

        <p>Enter your tracking number to find your package.</p>

        <!-- SEARCH FORM -->
        <div class="tracking-box">

            <form action="track.php" method="GET" class="tracking-form">

                <input
                    type="text"
                    name="tracking_number"
                    placeholder="Enter tracking number"
                    value="<?php echo escape($tracking_number); ?>"
                    required
                >

                <button type="submit">
                    Track
                </button>

            </form>

        </div>


        <?php if ($tracking_number === ''): ?>

            <div class="result-card">

                <p>Please enter a tracking number above.</p>

            </div>


        <?php elseif (!$shipment): ?>

            <div class="result-card error-message">

                <h2>Shipment Not Found</h2>

                <p>
                    We couldn't find a shipment with tracking number:
                    <strong><?php echo escape($tracking_number); ?></strong>
                </p>

                <p>Please check your tracking number and try again.</p>

            </div>


        <?php else: ?>

            <!-- SHIPMENT INFORMATION -->
            <div class="result-card">

                <h2>Shipment Information</h2>

                <p>
                    <strong>Tracking Number:</strong>
                    <?php echo escape($shipment['tracking_number']); ?>
                </p>

                <p>
                    <strong>Sender:</strong>
                    <?php echo escape($shipment['sender_name']); ?>
                </p>

                <p>
                    <strong>Recipient:</strong>
                    <?php echo escape($shipment['receiver_name']); ?>
                </p>

                <p>
                    <strong>Delivery Address:</strong>
                    <?php echo escape($shipment['receiver_address']); ?>
                </p>

                <p>
                    <strong>Shipment Description:</strong>
                    <?php echo escape($shipment['description']); ?>
                </p>

                <p>
                    <strong>Weight:</strong>
                    <?php echo escape($shipment['weight']); ?> kg
                </p>

                <p>
                    <strong>Shipping Date:</strong>
                    <?php echo escape($shipment['created_at']); ?>
                </p>

                <div class="current-status">

                    <h3>Current Status</h3>

                    <span class="status-badge">
                        <?php echo escape($shipment['current_status']); ?>
                    </span>

                    <p>
                        <strong>Current Location:</strong>
                        <?php echo escape($shipment['current_location']); ?>
                    </p>

                </div>

            </div>


            <!-- SHIPMENT HISTORY -->
            <div class="result-card">

                <h2>Shipment History</h2>

                <?php if (count($history) > 0): ?>

                    <div class="timeline">

                        <?php foreach ($history as $event): ?>

                            <div class="timeline-item">

                                <h3>
                                    <?php echo escape($event['status']); ?>
                                </h3>

                                <p>
                                    📍 <?php echo escape($event['location']); ?>
                                </p>

                                <p>
                                    <?php echo escape($event['description']); ?>
                                </p>

                                <small>
                                    <?php echo escape($event['event_time']); ?>
                                </small>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <p>No shipment history is available yet.</p>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </section>


    <!-- FOOTER -->
    <footer class="footer">

        <p>&copy; 2026 NOVEX Express. All Rights Reserved.</p>

        <p>Reliable Delivery. Every Step of the Way.</p>

    </footer>

</body>
</html>
