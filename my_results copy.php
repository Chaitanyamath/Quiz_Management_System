
<?php
session_start();
include 'db.php';

// Check Student Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT results.score, quizzes.quiz_title,
               subjects.subject_name
        FROM results
        INNER JOIN quizzes ON results.quiz_id = quizzes.id
        INNER JOIN subjects ON quizzes.subject_id = subjects.id
        WHERE results.user_id = ?
        ORDER BY results.id DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Results</title>
</head>
<body>

    <h1>My Quiz Results</h1>

    <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>

    <table border="1" cellpadding="10">
        <tr>
            <th>Sr. No.</th>
            <th>Subject</th>
            <th>Quiz Title</th>
            <th>Score</th>
        </tr>

        <?php
        $count = 1;

        if (mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {
        ?>

        <tr>
            <td><?php echo $count++; ?></td>
            <td><?php echo htmlspecialchars($row['subject_name']); ?></td>
            <td><?php echo htmlspecialchars($row['quiz_title']); ?></td>
            <td><?php echo $row['score']; ?></td>
        </tr>

        <?php
            }

        } else {
        ?>

        <tr>
            <td colspan="4">No Results Available Yet!</td>
        </tr>

        <?php } ?>

    </table>

    <br>

    <a href="available_quizzes.php">Back to Available Quizzes</a>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>
