
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['employee_id'])) {
    header("Location: login.php");
    exit;
}

// Load database connection
require_once __DIR__ . "/../config/database.php";

// Retrieve the current employee's role
$stmt = $pdo->prepare(
    "SELECT role FROM employees WHERE id = ?"
);

$stmt->execute([$_SESSION['employee_id']]);
$user = $stmt->fetch();

if (!$user) {
    $_SESSION = [];
    session_destroy();

    header("Location: login.php");
    exit;
}

// Store the current role in the session
$_SESSION['employee_role'] = $user['role'];

// Check whether the user has permission
function require_role($allowed_roles) {

    $current_role = $_SESSION['employee_role'] ?? '';

    if (!in_array($current_role, $allowed_roles, true)) {
        http_response_code(403);
        die("Access denied. You do not have permission to access this page.");
    }
}
?>
