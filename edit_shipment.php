<?php
require_once "includes/auth.php";
require_once "config/database.php";

require_role(['admin', 'employee']);

$error = "";

function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Get shipment ID from URL
$shipment_id = (int)($_GET["id"] ?? $_POST["shipment_id"] ?? 0);

if ($shipment_id <= 0) {
    die("Invalid shipment ID.");
}

// Find shipment
$stmt = $pdo->prepare("SELECT * FROM shipments WHERE id = ?");
$stmt->execute([$shipment_id]);
$shipment = $stmt->fetch();

if (!$shipment) {
    die("Shipment not found.");
}

// Process submitted form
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
            $update = $pdo->prepare(
                "UPDATE shipments SET
                    sender_name = ?,
                    sender_address = ?,
                    sender_phone = ?,
                    receiver_name = ?,
                    receiver_address = ?,
                    receiver_phone = ?,
                    description = ?,
                    weight = ?
                 WHERE id = ?"
            );

            $update->execute([
                $sender_name,
                $sender_address,
                $sender_phone,
                $receiver_name,
                $receiver_address,
                $receiver_phone,
                $description,
                $weight,
                $shipment_id
            ]);

            header("Location: manage_shipments.php?edited=1");
            exit;

        } catch (PDOException $e) {
            $error = "Unable to update the shipment. Please try again.";
        }
    }

    // Keep submitted values in the form if validation fails
    $shipment["sender_name"] = $sender_name;
    $shipment["sender_address"] = $sender_address;
    $shipment["sender_phone"] = $sender_phone;

    $shipment["receiver_name"] = $receiver_name;
    $shipment["receiver_address"] = $receiver_address;
    $shipment["receiver_phone"] = $receiver_phone;

    $shipment["description"] = $description;
    $shipment["weight"] = $weight;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Shipment - NOVEX Express</title>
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
        <h1>Edit Shipment</h1>
        <p>Correct the sender, receiver or package information.</p>
    </div>

    <div class="edit-tracking-number">
        Tracking Number:
        <strong><?php echo escape($shipment["tracking_number"]); ?></strong>
        <p>The tracking number cannot be changed.</p>
    </div>

    <?php if ($error !== ""): ?>
        <div class="form-message form-error">
            <?php echo escape($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="edit_shipment.php?id=<?php echo $shipment_id; ?>"
          class="shipment-form">

        <input type="hidden" name="shipment_id"
               value="<?php echo $shipment_id; ?>">

        <h2>Sender Information</h2>

        <div class="form-grid">

            <div class="form-group">
                <label for="sender_name">Sender Name</label>
                <input type="text" id="sender_name" name="sender_name"
                    value="<?php echo escape($shipment["sender_name"]); ?>" required>
            </div>

            <div class="form-group">
                <label for="sender_phone">Sender Phone</label>
                <input type="text" id="sender_phone" name="sender_phone"
                    value="<?php echo escape($shipment["sender_phone"]); ?>" required>
            </div>

            <div class="form-group full-width">
                <label for="sender_address">Sender Address</label>
                <input type="text" id="sender_address" name="sender_address"
                    value="<?php echo escape($shipment["sender_address"]); ?>" required>
            </div>

        </div>

        <h2>Receiver Information</h2>

        <div class="form-grid">

            <div class="form-group">
                <label for="receiver_name">Receiver Name</label>
                <input type="text" id="receiver_name" name="receiver_name"
                    value="<?php echo escape($shipment["receiver_name"]); ?>" required>
            </div>

            <div class="form-group">
                <label for="receiver_phone">Receiver Phone</label>
                <input type="text" id="receiver_phone" name="receiver_phone"
                    value="<?php echo escape($shipment["receiver_phone"]); ?>" required>
            </div>

            <div class="form-group full-width">
                <label for="receiver_address">Receiver Address</label>
                <input type="text" id="receiver_address" name="receiver_address"
                    value="<?php echo escape($shipment["receiver_address"]); ?>" required>
            </div>

        </div>

        <h2>Package Information</h2>

        <div class="form-grid">

            <div class="form-group full-width">
                <label for="description">Package Description</label>
                <textarea id="description" name="description"
                          rows="4" required><?php echo escape($shipment["description"]); ?></textarea>
            </div>

            <div class="form-group">
                <label for="weight">Weight (kg)</label>
                <input type="number" id="weight" name="weight"
                    min="0.01" step="0.01"
                    value="<?php echo escape($shipment["weight"]); ?>" required>
            </div>

        </div>

        <div class="form-actions">
            <a href="manage_shipments.php" class="cancel-button">Cancel</a>
            <button type="submit" class="submit-shipment-button">
                Save Changes
            </button>
        </div>

    </form>

</main>

<footer class="footer">
    <p>&copy; 2026 NOVEX Express. All Rights Reserved.</p>
</footer>

</body>
</html>