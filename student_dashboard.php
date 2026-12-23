
<?php
session_start();

// Check Student Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard | Quiz Portal</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        .student-dashboard {
            max-width: 1100px;
            margin: 50px auto;
            padding: 20px;
        }

        .student-welcome {
            background: linear-gradient(135deg, #172554, #4f46e5, #7c3aed);
            color: white;
            padding: 40px;
            border-radius: 18px;
            margin-bottom: 30px;
        }

        .student-welcome h1 {
            color: white;
            font-size: 28px;
        }

        .student-welcome p {
            color: #e0e7ff;
            margin-top: 10px;
        }

        .student-menu {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .student-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.06);
            border: 1px solid #e5e7eb;
            transition: 0.3s;
        }

        .student-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(79,70,229,0.12);
        }

        .student-card h2 {
            font-size: 20px;
            margin-bottom: 12px;
        }

        .student-card p {
            color: #64748b;
            margin-bottom: 20px;
        }

        .student-card a {
            display: inline-block;
            background: #4f46e5;
            color: white;
            padding: 11px 20px;
            border-radius: 8px;
        }

        .student-logout {
            display: inline-block;
            margin-top: 30px;
            color: #dc2626;
            font-weight: 600;
        }

        @media(max-width: 600px) {
            .student-menu {
                grid-template-columns: 1fr;
            }

            .student-welcome {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

<div class="student-dashboard">

    <div class="student-welcome">

        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! 👋</h1>

        <p>Welcome to your Student Quiz Portal.</p>
        <p>Ready to test your knowledge and improve your skills?</p>

    </div>

    <h2>Student Dashboard</h2>

    <div class="student-menu">

        <div class="student-card">

            <h2>📝 Available Quizzes</h2>

            <p>Explore available quizzes and test your knowledge.</p>

            <a href="available_quizzes.php">View Quizzes</a>

        </div>

        <div class="student-card">

            <h2>📊 My Results</h2>

            <p>Check your quiz performance and previous results.</p>

            <a href="my_results.php">View Results</a>

        </div>

    </div>

    <a href="logout.php" class="student-logout">Logout →</a>

</div>

</body>
</html>
