
<?php
require_once "includes/auth.php";
require_once "config/database.php";

$error = "";
$success = "";

function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Available shipment statuses
$statuses = [
    "Accepted at Office",
    "In Transit",
    "Arrived at Distribution Center",
    "Out for Delivery",
    "Delivered"
];

// Process a shipment update
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $shipment_id = (int)($_POST["shipment_id"] ?? 0);
    $status = trim($_POST["status"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if (
        $shipment_id <= 0 ||
        !in_array($status, $statuses, true) ||
        $location === "" ||
        $description === ""
    ) {
        $error = "Please complete all fields and select a valid status.";
    } else {
        try {
            $check = $pdo->prepare(
                "SELECT id FROM shipments WHERE id = ?"
            );
            $check->execute([$shipment_id]);

            if (!$check->fetch()) {
                $error = "Shipment not found.";
            } else {

                $pdo->beginTransaction();

                $is_completed = ($status === "Delivered") ? 1 : 0;

                $update = $pdo->prepare(
                    "UPDATE shipments
                     SET current_status = ?,
                         current_location = ?,
                         is_completed = ?
                     WHERE id = ?"
                );

                $update->execute([
                    $status,
                    $location,
                    $is_completed,
                    $shipment_id
                ]);

                $history = $pdo->prepare(
                    "INSERT INTO shipment_status_history
                    (shipment_id, status, location, description)
                    VALUES (?, ?, ?, ?)"
                );

                $history->execute([
                    $shipment_id,
                    $status,
                    $location,
                    $description
                ]);

                $pdo->commit();

                $success = "Shipment status updated successfully!";
            }

        } catch (Exception $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = "An error occurred while updating the shipment. Please try again.";
        }
    }
}

// Search and filter shipments
$search = trim($_GET["search"] ?? "");
$filter_status = trim($_GET["status"] ?? "");

$sql = "SELECT * FROM shipments WHERE 1=1";
$params = [];

if ($search !== "") {
    $sql .= " AND (
        tracking_number LIKE ?
        OR sender_name LIKE ?
        OR receiver_name LIKE ?
    )";

    $search_term = "%" . $search . "%";

    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
}

if ($filter_status !== "") {
    $sql .= " AND current_status = ?";
    $params[] = $filter_status;
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$shipments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Shipments - NOVEX Express</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav class="navbar">
    <div class="logo">📦 NOVEX Express</div>

    <div>
        <a href="dashboard.php">Dashboard</a>

        <?php if ($_SESSION['employee_role'] !== 'courier'): ?>
            <a href="add_shipment.php">Add Shipment</a>
        <?php endif; ?>

        <a href="manage_shipments.php">Manage Shipments</a>
        <a href="profile.php">My Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<main class="manage-container">

    <div class="manage-heading">
        <h1>Manage Shipments</h1>
        <p>Search for shipments and update their delivery information.</p>
    </div>

    <?php if ($error !== ""): ?>
        <div class="form-message form-error">
            <?php echo escape($error); ?>
        </div>
    <?php endif; ?>

    <?php if ($success !== ""): ?>
        <div class="form-message form-success">
            <?php echo escape($success); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET["edited"]) && $_GET["edited"] == "1"): ?>
        <div class="form-message form-success">
            Shipment details updated successfully!
        </div>
    <?php endif; ?>

    <?php if (isset($_GET["deleted"]) && $_GET["deleted"] == "1"): ?>
        <div class="form-message form-success">
            Shipment deleted successfully!
        </div>
    <?php endif; ?>

    <?php if (isset($_GET["delete_error"])): ?>
        <div class="form-message form-error">
            Could not delete the shipment. Please try again.
        </div>
    <?php endif; ?>

    <section class="shipment-search">
    <form method="GET" action="manage_shipments.php">

        <input
            type="text"
            name="search"
            placeholder="Tracking number, sender or receiver..."
            value="<?php echo escape($search); ?>"
        >

        <select name="status">
            <option value="">All Statuses</option>

            <?php foreach ($statuses as $option): ?>
                <option
                    value="<?php echo escape($option); ?>"
                    <?php echo $filter_status === $option ? "selected" : ""; ?>
                >
                    <?php echo escape($option); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Search</button>

        <a href="manage_shipments.php">Clear Filters</a>

    </form>
</section>

    <section class="manage-list">

        <?php if (count($shipments) > 0): ?>

            <?php foreach ($shipments as $shipment): ?>

                <div class="manage-card">

                    <div class="manage-card-heading">
                        <div>
                            <h2><?php echo escape($shipment["tracking_number"]); ?></h2>
                            <p>
                                <?php echo escape($shipment["sender_name"]); ?>
                                →
                                <?php echo escape($shipment["receiver_name"]); ?>
                            </p>
                        </div>

                        <?php if ((int)$shipment["is_completed"] === 1): ?>
                            <span class="manage-status delivered">Delivered</span>
                        <?php else: ?>
                            <span class="manage-status active">Active</span>
                        <?php endif; ?>
                    </div>

                    <div class="manage-details">
                        <p>
                            <strong>Current Status:</strong>
                            <?php echo escape($shipment["current_status"]); ?>
                        </p>

                        <p>
                            <strong>Current Location:</strong>
                            <?php echo escape($shipment["current_location"]); ?>
                        </p>

                        <p>
                            <strong>Weight:</strong>
                            <?php echo escape($shipment["weight"]); ?> kg
                        </p>
                    </div>

                <form method="POST" action="manage_shipments.php?search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($filter_status); ?>">
                        <input
                            type="hidden"
                            name="shipment_id"
                            value="<?php echo (int)$shipment["id"]; ?>"
                        >

                        <h3>Update Shipment</h3>

                        <div class="update-grid">

                            <div class="form-group">
                                <label>Status</label>

                                <select name="status" required>
                                    <?php
                                    $shipment_statuses = $statuses;

                                    if (
                                        !in_array($shipment["current_status"], $shipment_statuses, true)
                                    ) {
                                        array_unshift(
                                            $shipment_statuses,
                                            $shipment["current_status"]
                                        );
                                    }
                                    ?>

                                    <?php foreach ($shipment_statuses as $option): ?>
                                        <option
                                            value="<?php echo escape($option); ?>"
                                            <?php echo $shipment["current_status"] === $option ? "selected" : ""; ?>
                                        >
                                            <?php echo escape($option); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Current Location</label>
                                <input
                                    type="text"
                                    name="location"
                                    value="<?php echo escape($shipment["current_location"]); ?>"
                                    required
                                >
                            </div>

                            <div class="form-group full-width">
                                <label>Update Description</label>
                                <textarea
                                    name="description"
                                    rows="3"
                                    placeholder="Describe the latest shipment event..."
                                    required
                                ></textarea>
                            </div>

                        </div>

                        <button type="submit" class="update-shipment-button">
                            Save Status Update
                        </button>

                    </form>

                   <div class="manage-actions">

                        <?php if ($_SESSION['employee_role'] !== 'courier'): ?>

                            <a
                                class="edit-shipment-link"
                                href="edit_shipment.php?id=<?php echo (int)$shipment["id"]; ?>"
                            >
                                Edit Shipment
                            </a>

                            <form
                                method="POST"
                                action="delete_shipment.php"
                                onsubmit="return confirm('Are you sure you want to permanently delete this shipment?');"
                            >
                                <input
                                    type="hidden"
                                    name="shipment_id"
                                    value="<?php echo (int)$shipment["id"]; ?>"
                                >

                                <button
                                    type="submit"
                                    class="delete-shipment-button"
                                >
                                    Delete Shipment
                                </button>
                            </form>

                        <?php endif; ?>

                        <a
                            class="tracking-link"
                            href="track.php?tracking_number=<?php echo urlencode($shipment["tracking_number"]); ?>"
                            target="_blank"
                        >
                            View Customer Tracking →
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="empty-state">
                <h3>No shipments found</h3>
                <p>Try searching with a different tracking number.</p>
            </div>

        <?php endif; ?>

    </section>

</main>

<footer class="footer">
    <p>&copy; 2026 NOVEX Express. All Rights Reserved.</p>
</footer>

</body>
</html>
