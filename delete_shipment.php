<?php
require_once "includes/auth.php";
require_once "config/database.php";

require_role(['admin', 'employee']);

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: manage_shipments.php");
    exit;
}

$shipment_id = filter_input(INPUT_POST, "shipment_id", FILTER_VALIDATE_INT);

if (!$shipment_id || $shipment_id <= 0) {
    header("Location: manage_shipments.php");
    exit;
}

try {
    $stmt = $pdo->prepare(
        "DELETE FROM shipments WHERE id = ?"
    );

    $stmt->execute([$shipment_id]);

    header("Location: manage_shipments.php?deleted=1");
    exit;

} catch (PDOException $e) {
    header("Location: manage_shipments.php?delete_error=1");
    exit;
}
?>