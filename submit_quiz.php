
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
        mysqli_stmt_bind_param($check_stmt, "ii", $option_id, $question_id);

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
mysqli_stmt_bind_param($save_stmt, "iii", $user_id, $quiz_id, $score);

if (!mysqli_stmt_execute($save_stmt)) {
    die("Error saving result: " . mysqli_error($conn));
}

mysqli_stmt_close($save_stmt);

$wrong_answers = $total_questions - $score;
$percentage = ($total_questions > 0)
    ? round(($score / $total_questions) * 100, 2)
    : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quiz Result</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fb;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .result-container {
            background: white;
            width: 100%;
            max-width: 650px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
            text-align: center;
        }

        .success-icon {
            width: 75px;
            height: 75px;
            background: #dcfce7;
            color: #16a34a;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 38px;
            margin: 0 auto 20px;
        }

        h2 {
            color: #172554;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 30px;
        }

        .result-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .card {
            padding: 20px 10px;
            border-radius: 10px;
            background: #f1f5f9;
        }

        .card h3 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .card p {
            color: #64748b;
            font-size: 14px;
        }

        .total h3 {
            color: #2563eb;
        }

        .correct h3 {
            color: #16a34a;
        }

        .wrong h3 {
            color: #dc2626;
        }

        .score-box {
            background: #eff6ff;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .score-box h3 {
            color: #1e40af;
            font-size: 22px;
            margin-bottom: 8px;
        }

        .score-box p {
            color: #475569;
        }

        .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 13px 25px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        @media (max-width: 500px) {
            .result-container {
                padding: 25px 15px;
            }

            .result-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="result-container">

    <div class="success-icon">&#10003;</div>

    <h2>Quiz Submitted Successfully!</h2>

    <p class="subtitle">
        Congratulations! Your quiz has been submitted.
    </p>

    <div class="result-cards">

        <div class="card total">
            <h3><?php echo $total_questions; ?></h3>
            <p>Total Questions</p>
        </div>

        <div class="card correct">
            <h3><?php echo $score; ?></h3>
            <p>Correct Answers</p>
        </div>

        <div class="card wrong">
            <h3><?php echo $wrong_answers; ?></h3>
            <p>Wrong Answers</p>
        </div>

    </div>

    <div class="score-box">
        <h3>
            Your Score: <?php echo $score; ?> / <?php echo $total_questions; ?>
        </h3>

        <p>
            Percentage: <?php echo $percentage; ?>%
        </p>
    </div>

    <a href="available_quizzes.php" class="btn">
        Back to Available Quizzes
    </a>

</div>

</body>
</html>
