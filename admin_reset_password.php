
<?php
session_start();
include 'db.php';

// Check Admin Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

$message = "";
$message_type = "";

if (isset($_POST['reset_password'])) {

    $email = trim($_POST['email']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($email == "" || $new_password == "" || $confirm_password == "") {

        $message = "Please fill all fields.";
        $message_type = "error";

    } elseif (strlen($new_password) < 8) {

        $message = "Password must contain at least 8 characters.";
        $message_type = "error";

    } elseif ($new_password !== $confirm_password) {

        $message = "New password and confirm password do not match.";
        $message_type = "error";

    } else {

        // Check Student Account
        $sql = "SELECT id FROM users WHERE email = ? AND role = 'student'";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {

            $user = mysqli_fetch_assoc($result);

            // Hash New Password
            $hashed_password = password_hash(
                $new_password,
                PASSWORD_DEFAULT
            );

            // Update Password
            $update_sql = "UPDATE users SET password = ? WHERE id = ?";

            $update_stmt = mysqli_prepare($conn, $update_sql);

            mysqli_stmt_bind_param(
                $update_stmt,
                "si",
                $hashed_password,
                $user['id']
            );

            if (mysqli_stmt_execute($update_stmt)) {

                $message = "Student password reset successfully!";
                $message_type = "success";

            } else {

                $message = "Unable to reset password. Please try again.";
                $message_type = "error";
            }

            mysqli_stmt_close($update_stmt);

        } else {

            $message = "Student account not found!";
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

    <title>Reset Student Password | QuizMaster</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .reset-card {
            width: 100%;
            max-width: 450px;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            color: #172554;
            margin-top: 0;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            line-height: 1.5;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
        }

        .reset-btn {
            width: 100%;
            padding: 14px;
            margin-top: 22px;
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .reset-btn:hover {
            background: #3730a3;
        }

        .message {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            text-align: center;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
        }

        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #4f46e5;
            text-decoration: none;
        }

        @media (max-width: 480px) {
            body {
                padding: 12px;
            }

            .reset-card {
                padding: 22px 17px;
            }
        }
    </style>
</head>

<body>

    <div class="reset-card">

        <h2>🔐 Reset Student Password</h2>

        <p class="subtitle">
            Admin can reset a student's password using their registered email.
        </p>

        <?php if (!empty($message)) { ?>

            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>

        <form method="POST">

            <label>Student Email</label>

            <input
                type="email"
                name="email"
                placeholder="Enter registered student email"
                required
                value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
            >

            <label>New Password</label>

            <input
                type="password"
                name="new_password"
                placeholder="Enter new password"
                minlength="8"
                required
                autocomplete="new-password"
            >

            <label>Confirm New Password</label>

            <input
                type="password"
                name="confirm_password"
                placeholder="Confirm new password"
                minlength="8"
                required
                autocomplete="new-password"
            >

            <button
                type="submit"
                name="reset_password"
                class="reset-btn"
            >
                Reset Password
            </button>

        </form>

        <a href="admin_dashboard.php" class="back-link">
            ← Back to Admin Dashboard
        </a>

    </div>

</body>
</html>
