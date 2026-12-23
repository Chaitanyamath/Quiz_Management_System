<?php
include 'db.php';

$message = "";
$message_type = "";

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($name == "" || $email == "" || $password == "") {
        $message = "Please fill all fields.";
        $message_type = "error";
    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, password)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt, "sss", $name, $email, $hashed_password
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = "Registration Successful!";
            $message_type = "success";
        } else {
            $message = "Registration Failed. Email may already exist.";
            $message_type = "error";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration | Quiz Portal</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="login-page">

    <div class="login-container">

        <div class="login-card">

            <div class="login-logo">
                <div class="login-icon">🎓</div>
                <h1>Create Account</h1>
                <p>Join our Student Quiz Portal</p>
            </div>

            <form method="POST">

                <div class="login-input-group">
                    <label>Full Name</label>
                    <input
                        type="text"
                        name="name"
                        placeholder="Enter your full name"
                        required
                    >
                </div>

                <div class="login-input-group">
                    <label>Email Address</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your email"
                        required
                    >
                </div>

                <div class="login-input-group">
                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Create a password"
                        required
                    >
                </div>

                <button type="submit" name="register" class="login-submit">
                    Create Account
                </button>

            </form>

            <?php if ($message != "") { ?>
                <div class="login-message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php } ?>

            <div class="register-prompt">
                Already have an account?
                <a href="login.php">Login Here</a>
            </div>

        </div>

    </div>

</body>
</html>