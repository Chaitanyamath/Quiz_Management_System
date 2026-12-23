
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

$message = "";

if (isset($_POST['add_quiz'])) {

    $subject_id = intval($_POST['subject_id']);
    $quiz_title = trim($_POST['quiz_title']);

    if ($subject_id > 0 && $quiz_title != "") {

        $sql = "INSERT INTO quizzes (subject_id, quiz_title)
                VALUES (?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "is", $subject_id, $quiz_title);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Quiz Created Successfully!";
        } else {
            $message = "Unable to Create Quiz!";
        }

        mysqli_stmt_close($stmt);

    } else {
        $message = "Please Select Subject and Enter Quiz Name!";
    }
}

$subjects = mysqli_query($conn, "SELECT * FROM subjects");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Quiz</title>
</head>
<body>

    <h1>Create New Quiz</h1>

    <form method="POST">

        <label>Select Subject:</label><br>

        <select name="subject_id" required>
            <option value="">Select Subject</option>

            <?php while ($row = mysqli_fetch_assoc($subjects)) { ?>

                <option value="<?php echo $row['id']; ?>">
                    <?php echo htmlspecialchars($row['subject_name']); ?>
                </option>

            <?php } ?>

        </select>

        <br><br>

        <label>Quiz Name:</label><br>

        <input type="text"
               name="quiz_title"
               placeholder="Enter Quiz Name"
               required>

        <br><br>

        <button type="submit" name="add_quiz">
            Create Quiz
        </button>

    </form>

    <p><?php echo htmlspecialchars($message); ?></p>

    <br>

    <a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
