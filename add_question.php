
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

$message = "";

if (isset($_POST['add_question'])) {

    $quiz_id = intval($_POST['quiz_id']);
    $question = trim($_POST['question_text']);
    $options = $_POST['options'];
    $correct = isset($_POST['correct_option']) ? intval($_POST['correct_option']) : 0;

    if ($quiz_id <= 0 || $question == "" || $correct < 1 || $correct > 4) {
        $message = "Please enter all details correctly!";
    } elseif (count($options) != 4 || count(array_filter($options, function($o) {
        return trim($o) !== "";
    })) != 4) {
        $message = "Please enter all four options!";
    } else {

        mysqli_begin_transaction($conn);

        try {

            $sql = "INSERT INTO questions (quiz_id, question_text)
                    VALUES (?, ?)";

            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "is", $quiz_id, $question);
            mysqli_stmt_execute($stmt);

            $question_id = mysqli_insert_id($conn);
            mysqli_stmt_close($stmt);

            $sql = "INSERT INTO options
                    (question_id, option_text, is_correct)
                    VALUES (?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            foreach ($options as $index => $option) {

                $option = trim($option);
                $is_correct = (($index + 1) == $correct) ? 1 : 0;

                mysqli_stmt_bind_param(
                    $stmt, "isi", $question_id, $option, $is_correct
                );

                mysqli_stmt_execute($stmt);
            }

            mysqli_stmt_close($stmt);

            mysqli_commit($conn);

            $message = "Question Added Successfully!";

        } catch (Exception $e) {

            mysqli_rollback($conn);
            $message = "Unable to Add Question!";
        }
    }
}

$quizzes = mysqli_query($conn, "SELECT * FROM quizzes");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Question</title>
</head>
<body>

    <h1>Add New Question</h1>

    <form method="POST">

        <label>Select Quiz:</label><br>

        <select name="quiz_id" required>
            <option value="">Select Quiz</option>

            <?php while ($row = mysqli_fetch_assoc($quizzes)) { ?>

                <option value="<?php echo $row['id']; ?>">
                    <?php echo htmlspecialchars($row['quiz_title']); ?>
                </option>

            <?php } ?>

        </select>

        <br><br>

        <label>Enter Question:</label><br>

        <textarea name="question_text"
                  placeholder="Enter your question"
                  required></textarea>

        <br><br>

        <label>Option 1:</label><br>
        <input type="text" name="options[]" required>

        <br><br>

        <label>Option 2:</label><br>
        <input type="text" name="options[]" required>

        <br><br>

        <label>Option 3:</label><br>
        <input type="text" name="options[]" required>

        <br><br>

        <label>Option 4:</label><br>
        <input type="text" name="options[]" required>

        <br><br>

        <label>Select Correct Option:</label><br>

        <select name="correct_option" required>
            <option value="">Select Correct Answer</option>
            <option value="1">Option 1</option>
            <option value="2">Option 2</option>
            <option value="3">Option 3</option>
            <option value="4">Option 4</option>
        </select>

        <br><br>

        <button type="submit" name="add_question">
            Add Question
        </button>

    </form>

    <p><?php echo htmlspecialchars($message); ?></p>

    <br>

    <a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
