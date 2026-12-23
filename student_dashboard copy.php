
<?php
session_start();

// Check Student Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
</head>
<body>

    <h1>Student Dashboard</h1>

    <h3>
        Welcome, 
        <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
    </h3>

    <hr>

    <h2>Student Menu</h2>

    <p>
        <a href="available_quizzes.php">Available Quizzes</a>
    </p>

    <p>
        <a href="my_results.php">My Results</a>
    </p>

    <p>
        <a href="logout.php">Logout</a>
    </p>

</body>
</html>
