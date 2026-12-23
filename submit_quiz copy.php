
<?php
session_start();
include 'db.php';

// Check Student Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: available_quizzes.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$quiz_id = intval($_POST['quiz_id']);
$answers = $_POST['answers'] ?? [];

$score = 0;
$total_questions = 0;

// Fetch all questions of this quiz
$sql = "SELECT id FROM questions WHERE quiz_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $quiz_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

while ($question = mysqli_fetch_assoc($result)) {

    $total_questions++;
    $question_id = $question['id'];

    if (isset($answers[$question_id])) {

        $option_id = intval($answers[$question_id]);

        // Check correct answer
        $check_sql = "SELECT id FROM options
                      WHERE id = ?
                      AND question_id = ?
                      AND is_correct = 1";

        $check_stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param(
            $check_stmt, "ii", $option_id, $question_id
        );

        mysqli_stmt_execute($check_stmt);
        $check_result = mysqli_stmt_get_result($check_stmt);

        if (mysqli_num_rows($check_result) > 0) {
            $score++;
        }

        mysqli_stmt_close($check_stmt);
    }
}

mysqli_stmt_close($stmt);

// Save result in database
$save_sql = "INSERT INTO results (user_id, quiz_id, score)
             VALUES (?, ?, ?)";

$save_stmt = mysqli_prepare($conn, $save_sql);
mysqli_stmt_bind_param(
    $save_stmt, "iii", $user_id, $quiz_id, $score
);

if (!mysqli_stmt_execute($save_stmt)) {
    die("Error saving result: " . mysqli_error($conn));
}

mysqli_stmt_close($save_stmt);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Quiz Result</title>
</head>
<body>

<h2>Quiz Submitted Successfully!</h2>

<h3>Your Quiz Result</h3>

<p>Total Questions: <?php echo $total_questions; ?></p>

<p>Correct Answers: <?php echo $score; ?></p>

<p>Wrong Answers: <?php echo $total_questions - $score; ?></p>

<h2>
    Your Score: <?php echo $score; ?>
    / <?php echo $total_questions; ?>
</h2>

<a href="available_quizzes.php">
    Back to Available Quizzes
</a>

</body>
</html>
