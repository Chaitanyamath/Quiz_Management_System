
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

$sql = "SELECT questions.id, questions.question_text,
               quizzes.quiz_title
        FROM questions
        INNER JOIN quizzes
        ON questions.quiz_id = quizzes.id
        ORDER BY questions.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Questions</title>
</head>
<body>

    <h1>All Questions</h1>

    <?php
    if (mysqli_num_rows($result) > 0) {

        while ($row = mysqli_fetch_assoc($result)) {
    ?>

        <hr>

        <h3>Quiz: <?php echo htmlspecialchars($row['quiz_title']); ?></h3>

        <p>
            <b>Question:</b>
            <?php echo htmlspecialchars($row['question_text']); ?>
        </p>

        <?php

        $question_id = $row['id'];

        $option_sql = "SELECT * FROM options WHERE question_id = ?";

        $stmt = mysqli_prepare($conn, $option_sql);
        mysqli_stmt_bind_param($stmt, "i", $question_id);
        mysqli_stmt_execute($stmt);

        $options = mysqli_stmt_get_result($stmt);

        while ($option = mysqli_fetch_assoc($options)) {
        ?>

            <p>
                <?php echo htmlspecialchars($option['option_text']); ?>

                <?php if ($option['is_correct'] == 1) { ?>
                    <b> - Correct Answer</b>
                <?php } ?>
            </p>

        <?php
        }

        mysqli_stmt_close($stmt);
        ?>

    <?php
        }

    } else {
        echo "<p>No Questions Found!</p>";
    }
    ?>

    <br>

    <a href="add_question.php">Add New Question</a>

    <br><br>

    <a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
