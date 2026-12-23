
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

$sql = "SELECT quizzes.id, quizzes.quiz_title, subjects.subject_name
        FROM quizzes
        INNER JOIN subjects
        ON quizzes.subject_id = subjects.id
        ORDER BY quizzes.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Quizzes</title>
</head>
<body>

    <h1>All Quizzes</h1>

    <table border="1" cellpadding="10">

        <tr>
            <th>Quiz ID</th>
            <th>Subject Name</th>
            <th>Quiz Name</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {
        ?>

        <tr>

            <td><?php echo $row['id']; ?></td>

            <td>
                <?php echo htmlspecialchars($row['subject_name']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['quiz_title']); ?>
            </td>

        </tr>

        <?php
            }

        } else {
        ?>

        <tr>
            <td colspan="3">No Quizzes Found!</td>
        </tr>

        <?php
        }
        ?>

    </table>

    <br>

    <a href="add_quiz.php">Create New Quiz</a>

    <br><br>

    <a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
