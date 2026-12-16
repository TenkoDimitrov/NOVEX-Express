<?php
require_once "includes/auth.php";
require_once "config/database.php";

require_role(['admin', 'employee']);

$error = "";
$success = "";
$tracking_number = "";

function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $sender_name = trim($_POST["sender_name"] ?? "");
    $sender_address = trim($_POST["sender_address"] ?? "");
    $sender_phone = trim($_POST["sender_phone"] ?? "");

    $receiver_name = trim($_POST["receiver_name"] ?? "");
    $receiver_address = trim($_POST["receiver_address"] ?? "");
    $receiver_phone = trim($_POST["receiver_phone"] ?? "");

    $description = trim($_POST["description"] ?? "");
    $weight = trim($_POST["weight"] ?? "");

    if (
        $sender_name === "" ||
        $sender_address === "" ||
        $sender_phone === "" ||
        $receiver_name === "" ||
        $receiver_address === "" ||
        $receiver_phone === "" ||
        $description === "" ||
        $weight === ""
    ) {
        $error = "Please fill in all fields.";
    } elseif (!is_numeric($weight) || (float)$weight <= 0) {
        $error = "Please enter a valid weight greater than zero.";
    } else {

        try {
            // Generate a unique tracking number
            do {
                $tracking_number = "NOVEX" . strtoupper(bin2hex(random_bytes(4)));

                $check = $pdo->prepare(
                    "SELECT id FROM shipments WHERE tracking_number = ?"
                );
                $check->execute([$tracking_number]);

            } while ($check->fetch());

            // Save shipment and first history event together
            $pdo->beginTransaction();

            $sql = "INSERT INTO shipments (
                        tracking_number,
                        sender_name,
                        sender_address,
                        sender_phone,
                        receiver_name,
                        receiver_address,
                        receiver_phone,
                        description,
                        weight,
                        current_status,
                        current_location
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $initial_status = "Accepted at office";
            $initial_location = "NOVEX Express Office";

            $stmt->execute([
                $tracking_number,
                $sender_name,
                $sender_address,
                $sender_phone,
                $receiver_name,
                $receiver_address,
                $receiver_phone,
                $description,
                $weight,
                $initial_status,
                $initial_location
            ]);

            $shipment_id = $pdo->lastInsertId();

            $history = $pdo->prepare(
                "INSERT INTO shipment_status_history
                (shipment_id, status, location, description)
                VALUES (?, ?, ?, ?)"
            );

            $history->execute([
                $shipment_id,
                $initial_status,
                $initial_location,
                "Shipment successfully registered."
            ]);

            $pdo->commit();

            $success = "Shipment registered successfully!";

        } catch (Exception $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = "Something went wrong while registering the shipment. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Shipment - NOVEX Express</title>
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

<main class="add-shipment-container">

    <div class="add-shipment-heading">
        <h1>Register New Shipment</h1>
        <p>Enter the sender, receiver and package information.</p>
    </div>

    <?php if ($error !== ""): ?>
        <div class="form-message form-error">
            <?php echo escape($error); ?>
        </div>
    <?php endif; ?>

    <?php if ($success !== ""): ?>
        <div class="form-message form-success">
            <h3><?php echo escape($success); ?></h3>
            <p>Your tracking number is:</p>
            <strong><?php echo escape($tracking_number); ?></strong>
            <p>Give this number to the customer so they can track the shipment.</p>
            <a href="track.php?tracking_number=<?php echo urlencode($tracking_number); ?>"
               target="_blank">View Shipment Tracking</a>
        </div>
    <?php endif; ?>

    <form method="POST" action="add_shipment.php" class="shipment-form">

        <h2>Sender Information</h2>

        <div class="form-grid">
            <div class="form-group">
                <label for="sender_name">Sender Name</label>
                <input type="text" id="sender_name" name="sender_name"
                    value="<?php echo escape($_POST['sender_name'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="sender_phone">Sender Phone</label>
                <input type="text" id="sender_phone" name="sender_phone"
                    value="<?php echo escape($_POST['sender_phone'] ?? ''); ?>" required>
            </div>

            <div class="form-group full-width">
                <label for="sender_address">Sender Address</label>
                <input type="text" id="sender_address" name="sender_address"
                    value="<?php echo escape($_POST['sender_address'] ?? ''); ?>" required>
            </div>
        </div>

        <h2>Receiver Information</h2>

        <div class="form-grid">
            <div class="form-group">
                <label for="receiver_name">Receiver Name</label>
                <input type="text" id="receiver_name" name="receiver_name"
                    value="<?php echo escape($_POST['receiver_name'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="receiver_phone">Receiver Phone</label>
                <input type="text" id="receiver_phone" name="receiver_phone"
                    value="<?php echo escape($_POST['receiver_phone'] ?? ''); ?>" required>
            </div>

            <div class="form-group full-width">
                <label for="receiver_address">Receiver Address</label>
                <input type="text" id="receiver_address" name="receiver_address"
                    value="<?php echo escape($_POST['receiver_address'] ?? ''); ?>" required>
            </div>
        </div>

        <h2>Package Information</h2>

        <div class="form-grid">
            <div class="form-group full-width">
                <label for="description">Package Description</label>
                <textarea id="description" name="description" rows="4" required><?php
                    echo escape($_POST['description'] ?? '');
                ?></textarea>
            </div>

            <div class="form-group">
                <label for="weight">Weight (kg)</label>
                <input type="number" id="weight" name="weight"
                    min="0.01" step="0.01"
                    value="<?php echo escape($_POST['weight'] ?? ''); ?>" required>
            </div>
        </div>

        <div class="form-actions">
            <a href="dashboard.php" class="cancel-button">Cancel</a>
            <button type="submit" class="submit-shipment-button">
                Register Shipment
            </button>
        </div>

    </form>

</main>

<footer class="footer">
    <p>&copy; 2026 NOVEX Express. All Rights Reserved.</p>
</footer>

</body>
</html>