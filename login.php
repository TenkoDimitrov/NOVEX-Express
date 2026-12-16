
<?php

session_start();

require_once "config/database.php";

// If employee is already logged in, go to dashboard
if (isset($_SESSION['employee_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {

        $error = "Please enter your username and password.";

    } else {

        // Find employee by username
        $sql = "SELECT * FROM employees WHERE username = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username]);

        $employee = $stmt->fetch();

        // Verify password
        if ($employee && password_verify($password, $employee['password'])) {

            // Prevent session fixation
            session_regenerate_id(true);

            $_SESSION['employee_id'] = $employee['id'];
            $_SESSION['employee_name'] = $employee['full_name'];

            header("Location: dashboard.php");
            exit;

        } else {

            $error = "Incorrect username or password.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employee Login - NOVEX Express</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <nav class="navbar">

        <div class="logo">📦 NOVEX Express</div>

        <div>
            <a href="index.php">Home</a>
        </div>

    </nav>


    <div class="login-container">

        <div class="login-box">

            <div class="login-icon">🔐</div>

            <h1>Employee Login</h1>

            <p>Sign in to access the administration panel.</p>


            <?php if ($error !== ''): ?>

                <div class="login-error">
                    <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                </div>

            <?php endif; ?>


            <form method="POST" action="login.php">

                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter your username"
                    value="<?php echo htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >


                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >


                <button type="submit">
                    Login
                </button>

            </form>


            <a href="index.php" class="back-home">
                ← Back to Homepage
            </a>

        </div>

    </div>


    <footer class="footer">
        <p>&copy; 2026 NOVEX Express. All Rights Reserved.</p>
    </footer>

</body>
</html>
