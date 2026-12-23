
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

$sql = "SELECT quizzes.id, quizzes.quiz_title, subjects.subject_name
        FROM quizzes
        INNER JOIN subjects
        ON quizzes.subject_id = subjects.id";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Quizzes</title>
</head>
<body>

    <h1>Available Quizzes</h1>
    <p>
    <a href="my_results.php">My Results</a>
    </p>

    <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>

    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
    ?>

        <hr>

        <h3><?php echo htmlspecialchars($row['quiz_title']); ?></h3>

        <p>
            Subject:
            <?php echo htmlspecialchars($row['subject_name']); ?>
        </p>

        <a href="attempt_quiz.php?id=<?php echo $row['id']; ?>">
            Start Quiz
        </a>

    <?php
        }
    } else {
        echo "<p>No Quizzes Available!</p>";
    }
    ?>

    <br><br>
    <a href="student_dashboard.php">Back to Dashboard</a>

</body>
</html>
