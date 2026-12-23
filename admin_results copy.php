
<?php
session_start();
include 'db.php';

// Check Admin Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

$sql = "SELECT results.id, users.name, users.email,
               quizzes.quiz_title, subjects.subject_name,
               results.score
        FROM results
        INNER JOIN users ON results.user_id = users.id
        INNER JOIN quizzes ON results.quiz_id = quizzes.id
        INNER JOIN subjects ON quizzes.subject_id = subjects.id
        ORDER BY results.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Students Results</title>
</head>
<body>

    <h1>All Students Results</h1>

    <table border="1" cellpadding="10">

        <tr>
            <th>Sr. No.</th>
            <th>Student Name</th>
            <th>Email</th>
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
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['subject_name']); ?></td>
            <td><?php echo htmlspecialchars($row['quiz_title']); ?></td>
            <td><?php echo $row['score']; ?></td>
        </tr>

        <?php
            }

        } else {
        ?>

        <tr>
            <td colspan="6">No Results Available!</td>
        </tr>

        <?php } ?>

    </table>

    <br>

    <a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
