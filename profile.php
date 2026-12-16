
<?php
require_once "includes/auth.php";
require_once "config/database.php";

$error = "";
$success = "";

// Get current employee information
$stmt = $pdo->prepare(
    "SELECT id, username, full_name, created_at, password
     FROM employees
     WHERE id = ?"
);

$stmt->execute([$_SESSION["employee_id"]]);
$employee = $stmt->fetch();

if (!$employee) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Process password change
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $current_password = $_POST["current_password"] ?? "";
    $new_password = $_POST["new_password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if (
        $current_password === "" ||
        $new_password === "" ||
        $confirm_password === ""
    ) {
        $error = "Please complete all password fields.";

    } elseif (!password_verify($current_password, $employee["password"])) {
        $error = "Your current password is incorrect.";

    } elseif (strlen($new_password) < 8) {
        $error = "Your new password must contain at least 8 characters.";

    } elseif ($new_password !== $confirm_password) {
        $error = "The new passwords do not match.";

    } else {

        $hashed_password = password_hash(
            $new_password,
            PASSWORD_DEFAULT
        );

        $update = $pdo->prepare(
            "UPDATE employees SET password = ? WHERE id = ?"
        );

        if ($update->execute([
            $hashed_password,
            $_SESSION["employee_id"]
        ])) {
            $success = "Your password has been changed successfully.";

            // Refresh employee information
            $stmt->execute([$_SESSION["employee_id"]]);
            $employee = $stmt->fetch();
        } else {
            $error = "Could not update your password. Please try again.";
        }
    }
}

function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Profile - NOVEX Express</title>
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

<main class="profile-container">

    <div class="profile-heading">
        <h1>Employee Profile</h1>
        <p>View your account information and manage your password.</p>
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

    <section class="profile-card">

        <h2>Account Information</h2>

        <div class="profile-information">

            <p>
                <strong>Full Name:</strong>
                <?php echo escape($employee["full_name"]); ?>
            </p>

            <p>
                <strong>Username:</strong>
                <?php echo escape($employee["username"]); ?>
            </p>

            <p>
                <strong>Account Created:</strong>
                <?php echo escape($employee["created_at"]); ?>
            </p>

        </div>

    </section>

    <section class="profile-card">

        <h2>Change Password</h2>

        <form method="POST" action="profile.php" class="profile-form">

            <div class="form-group">
                <label for="current_password">Current Password</label>
                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    required
                >
            </div>

            <div class="form-group">
                <label for="new_password">New Password</label>
                <input
                    type="password"
                    id="new_password"
                    name="new_password"
                    minlength="8"
                    required
                >
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm New Password</label>
                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    minlength="8"
                    required
                >
            </div>

            <button type="submit" class="update-shipment-button">
                Change Password
            </button>

        </form>

    </section>

</main>

<footer class="footer">
    <p>&copy; 2026 NOVEX Express. All Rights Reserved.</p>
</footer>

</body>
</html>
