
<?php
session_start();
include 'db.php';

// Check Student Login
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] != 'student'
) {
    header("Location: login.php");
    exit();
}

// Get Quiz ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Quiz ID!");
}

$quiz_id = intval($_GET['id']);

// Fetch Quiz Details
$quiz_sql = "SELECT quiz_title FROM quizzes WHERE id = ?";
$quiz_stmt = mysqli_prepare($conn, $quiz_sql);
mysqli_stmt_bind_param($quiz_stmt, "i", $quiz_id);
mysqli_stmt_execute($quiz_stmt);
$quiz_result = mysqli_stmt_get_result($quiz_stmt);

if (mysqli_num_rows($quiz_result) == 0) {
    die("Quiz not found!");
}

$quiz = mysqli_fetch_assoc($quiz_result);

// Fetch Questions
$sql = "SELECT * FROM questions WHERE quiz_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $quiz_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Attempt Quiz</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px 15px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .quiz-container {
            max-width: 850px;
            margin: auto;
        }

        .quiz-header {
            background: linear-gradient(135deg, #312e81, #6366f1);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .quiz-header h2 {
            margin: 0 0 8px;
        }

        .quiz-header p {
            margin: 0;
            opacity: 0.9;
        }

        .question-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .question-card h3 {
            margin-top: 0;
            font-size: 17px;
            line-height: 1.5;
        }

        .option {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px;
            margin-top: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
        }

        .option:hover {
            background: #eef2ff;
            border-color: #6366f1;
        }

        .option input {
            margin-top: 3px;
            accent-color: #4f46e5;
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #3730a3;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #4f46e5;
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px 10px;
            }

            .quiz-header,
            .question-card {
                padding: 18px;
            }

            .question-card h3 {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>

<div class="quiz-container">

    <a href="available_quizzes.php" class="back-link">
        ← Back to Quizzes
    </a>

    <div class="quiz-header">
        <h2><?php echo htmlspecialchars($quiz['quiz_title']); ?></h2>
        <p>Read each question carefully and select the correct answer.</p>
    </div>

    <form action="submit_quiz.php" method="POST">

        <input type="hidden" name="quiz_id"
               value="<?php echo $quiz_id; ?>">

        <?php
        if (mysqli_num_rows($result) > 0) {

            $count = 1;

            while ($row = mysqli_fetch_assoc($result)) {

                $question_id = $row['id'];
        ?>

            <div class="question-card">

                <h3>
                    <?php echo $count . ". " .
                    htmlspecialchars($row['question_text']); ?>
                </h3>

                <?php
                $option_sql = "SELECT * FROM options WHERE question_id = ?";
                $option_stmt = mysqli_prepare($conn, $option_sql);
                mysqli_stmt_bind_param($option_stmt, "i", $question_id);
                mysqli_stmt_execute($option_stmt);
                $option_result = mysqli_stmt_get_result($option_stmt);

                while ($option = mysqli_fetch_assoc($option_result)) {
                ?>

                    <label class="option">

                        <input type="radio"
                               name="answers[<?php echo $question_id; ?>]"
                               value="<?php echo $option['id']; ?>"
                               required>

                        <span>
                            <?php echo htmlspecialchars($option['option_text']); ?>
                        </span>

                    </label>

                <?php
                }

                mysqli_stmt_close($option_stmt);
                ?>

            </div>

        <?php
                $count++;
            }
        ?>

            <button type="submit" class="submit-btn">
                Submit Quiz
            </button>

        <?php
        } else {
            echo "<div class='question-card'>
                    No questions available for this quiz.
                  </div>";
        }

        mysqli_stmt_close($stmt);
        mysqli_stmt_close($quiz_stmt);
        ?>

    </form>

</div>

</body>
</html>
