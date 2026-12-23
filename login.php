
<?php
session_start();
include 'db.php';

$message = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ? AND role = 'student'";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            header("Location: student_dashboard.php");
            exit();

        } else {
            $message = "Incorrect Password!";
        }

    } else {
        $message = "Student Account Not Found!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Login | QuizMaster</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        /* Responsive Login Page */

        * {
            box-sizing: border-box;
        }

        html {
            width: 100%;
            min-height: 100%;
        }

        body.login-page {
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            min-height: 100dvh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            margin: auto;
            padding: 15px 0;
        }

        .login-card {
            width: 100%;
            padding: clamp(22px, 5vw, 40px);
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.10);
        }

        .login-logo {
            width: 65px;
            height: 65px;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            border-radius: 50%;
            background: #eef2ff;
        }

        .login-card h1 {
            text-align: center;
            font-size: clamp(25px, 5vw, 32px);
            margin: 10px 0;
            overflow-wrap: anywhere;
        }

        .login-subtitle,
        .login-welcome,
        .register-prompt,
        .login-footer,
        .login-bottom-text {
            text-align: center;
        }

        .login-subtitle {
            margin-bottom: 25px;
        }

        .login-welcome h2 {
            font-size: clamp(19px, 4vw, 23px);
        }

        .login-welcome p {
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .login-error {
            padding: 12px;
            margin: 15px 0;
            border-radius: 8px;
            background: #fee2e2;
            color: #b91c1c;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        form {
            width: 100%;
        }

        form label {
            display: block;
            margin: 16px 0 8px;
            font-weight: 600;
        }

        .login-input-group {
            display: flex;
            align-items: center;
            width: 100%;
            min-width: 0;
            border: 1px solid #d1d5db;
            border-radius: 9px;
            overflow: hidden;
            background: #fff;
        }

        .login-input-group span {
            padding: 0 10px;
            flex-shrink: 0;
        }

        .login-input-group input {
            width: 100%;
            min-width: 0;
            height: 48px;
            padding: 10px;
            border: none;
            outline: none;
            font-size: 15px;
        }

        .password-toggle {
            padding: 10px;
            border: none;
            background: transparent;
            cursor: pointer;
            font-weight: 600;
            flex-shrink: 0;
        }

        .login-submit {
            display: block;
            width: 100%;
            min-height: 48px;
            margin-top: 25px;
            padding: 12px;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
        }

        .register-prompt {
            margin-top: 22px;
            line-height: 1.6;
        }

        .register-prompt a {
            overflow-wrap: anywhere;
        }

        .login-footer {
            margin-top: 25px;
            font-size: 12px;
            line-height: 1.5;
        }

        .login-bottom-text {
            margin: 18px 0 0;
            font-size: 14px;
        }

        /* Tablet */
        @media (max-width: 768px) {
            body.login-page {
                padding: 18px;
            }

            .login-container {
                max-width: 430px;
            }
        }

        /* Mobile */
        @media (max-width: 480px) {
            body.login-page {
                padding: 12px;
                align-items: center;
            }

            .login-container {
                max-width: 100%;
            }

            .login-card {
                padding: 22px 17px;
                border-radius: 14px;
            }

            .login-logo {
                width: 55px;
                height: 55px;
                font-size: 27px;
            }

            .login-input-group input {
                font-size: 14px;
            }

            .login-submit {
                font-size: 15px;
            }
        }

        /* Very small mobile screens */
        @media (max-width: 350px) {
            body.login-page {
                padding: 8px;
            }

            .login-card {
                padding: 18px 12px;
            }

            .login-input-group span {
                padding: 0 6px;
            }

            .password-toggle {
                padding: 8px;
            }
        }
    </style>
</head>

<body class="login-page">

    <div class="login-container">

        <div class="login-card">

            <div class="login-logo">
                🎓
            </div>

            <h1>QuizMaster</h1>

            <p class="login-subtitle">
                Student Learning Portal
            </p>

            <div class="login-welcome">
                <h2>Welcome Back, Student!</h2>
                <p>Login to explore quizzes and track your performance.</p>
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
                        id="studentPassword"
                        placeholder="Enter your password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="toggleStudentPassword()"
                    >
                        Show
                    </button>
                </div>

                <button type="submit" name="login" class="login-submit">
                    Login to Dashboard →
                </button>

            </form>

            <div class="register-prompt">
                <p>Don't have an account?</p>
                <a href="register.php">Create Student Account →</a>
            </div>

            <div class="login-footer">
                © 2026 QuizMaster. All Rights Reserved.
            </div>

        </div>

        <p class="login-bottom-text">
            Learn • Practice • Improve
        </p>

    </div>

    <script>
        function toggleStudentPassword() {

            var password = document.getElementById("studentPassword");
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
