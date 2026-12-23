
<?php
session_start();
include 'db.php';

$message = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ? AND role = 'admin'";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $admin = mysqli_fetch_assoc($result);

        if (password_verify($password, $admin['password'])) {

            $_SESSION['user_id'] = $admin['id'];
            $_SESSION['user_name'] = $admin['name'];
            $_SESSION['role'] = 'admin';

            header("Location: admin_dashboard.php");
            exit();

        } else {
            $message = "Incorrect Password!";
        }

    } else {
        $message = "Admin Account Not Found!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | QuizMaster</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="login-page">

    <div class="login-container">

        <div class="login-card">

            <div class="login-logo">
                🎓
            </div>

            <h1>QuizMaster</h1>

            <p class="login-subtitle">
                Admin Login Portal
            </p>

            <div class="login-welcome">
                <h2>Welcome Back!</h2>
                <p>Please login to access your admin dashboard.</p>
            </div>

            <?php if (!empty($message)) { ?>
                <div class="login-error">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php } ?>

            <form method="POST">

                <label>Email Address</label>

                <div class="login-input-group">
                    <span>✉</span>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your email"
                        required
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                    >
                </div>


                <label>Password</label>

                <div class="login-input-group">
                    <span>🔒</span>

                    <input
                        type="password"
                        name="password"
                        id="adminPassword"
                        placeholder="Enter your password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword()"
                    >
                        Show
                    </button>
                </div>


                <button type="submit" name="login" class="login-submit">
                    Login to Dashboard →
                </button>

            </form>

            <div class="login-footer">
                © 2026 QuizMaster. All Rights Reserved.
            </div>

        </div>

        <p class="login-bottom-text">
            Secure Admin Access | Quiz Management System
        </p>

    </div>


    <script>

        function togglePassword() {

            var password = document.getElementById("adminPassword");
            var button = document.querySelector(".password-toggle");

            if (password.type === "password") {

                password.type = "text";
                button.innerHTML = "Hide";

            } else {

                password.type = "password";
                button.innerHTML = "Show";

            }

        }

    </script>

</body>
</html>
