
<?php
session_start();
include 'db.php';

// Check Student Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get Quiz ID
if (!isset($_GET['id'])) {
    die("Quiz ID not found!");
}

$quiz_id = intval($_GET['id']);

// Fetch Questions
$sql = "SELECT * FROM questions WHERE quiz_id = $quiz_id";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attempt Quiz</title>
</head>
<body>

<h2>Attempt Quiz</h2>

<form action="submit_quiz.php" method="POST">

<input type="hidden" name="quiz_id"
       value="<?php echo $quiz_id; ?>">

<?php
if (mysqli_num_rows($result) > 0) {

    $count = 1;

    while ($row = mysqli_fetch_assoc($result)) {

        $question_id = $row['id'];

        echo "<h3>" . $count . ". "
             . htmlspecialchars($row['question_text'])
             . "</h3>";

        $option_sql = "SELECT * FROM options
                       WHERE question_id = $question_id";

        $option_result = mysqli_query($conn, $option_sql);

        while ($option = mysqli_fetch_assoc($option_result)) {
?>

    <label>
        <input type="radio"
               name="answers[<?php echo $question_id; ?>]"
               value="<?php echo $option['id']; ?>"
               required>

        <?php echo htmlspecialchars($option['option_text']); ?>
    </label>
    <br>

<?php
        }

        $count++;
    }

} else {
    echo "<p>No questions available.</p>";
}
?>

<br>

<button type="submit">Submit Quiz</button>

</form>

</body>
</html>
