
<?php
session_start();
include 'db.php';

// Student Login Security
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] != 'student'
) {
    header("Location: login.php");
    exit();
}

// Fetch Available Quizzes
$sql = "SELECT quizzes.id, quizzes.quiz_title, subjects.subject_name
        FROM quizzes
        INNER JOIN subjects
        ON quizzes.subject_id = subjects.id
        ORDER BY quizzes.id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Unable to load quizzes. Please try again later.");
}

$total_quizzes = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Available Quizzes | Student Portal</title>

    <link rel="stylesheet" href="css/style.css">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            background: #f4f6fb;
        }

        .quiz-page {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 35px 20px;
        }

        /* HEADER */

        .quiz-header {
            background: linear-gradient(135deg, #172554, #4f46e5, #7c3aed);
            color: white;
            padding: clamp(22px, 5vw, 40px);
            border-radius: 18px;
            margin-bottom: 30px;
        }

        .quiz-header h1 {
            color: white;
            font-size: clamp(23px, 4vw, 32px);
            margin-bottom: 10px;
        }

        .quiz-header p {
            color: #e0e7ff;
            line-height: 1.7;
        }

        /* TOP NAVIGATION */

        .quiz-navigation {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 25px;
        }

        .quiz-navigation a {
            display: inline-block;
            padding: 10px 17px;
            background: white;
            color: #4f46e5;
            border: 1px solid #e0e7ff;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
        }

        .quiz-navigation a:hover {
            background: #4f46e5;
            color: white;
        }

        /* QUIZ INFORMATION */

        .quiz-info {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .quiz-info h2 {
            font-size: 21px;
            margin: 0;
        }

        .quiz-count {
            background: #eef2ff;
            color: #4338ca;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        /* QUIZ GRID */

        .quiz-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .quiz-card {
            background: white;
            padding: 25px;
            border: 1px solid #e5e7eb;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(15,23,42,0.04);
            transition: 0.3s ease;
            min-width: 0;
        }

        .quiz-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(79,70,229,0.12);
        }

        .quiz-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eef2ff;
            border-radius: 12px;
            font-size: 24px;
            margin-bottom: 18px;
        }

        .quiz-card h3 {
            font-size: 19px;
            overflow-wrap: anywhere;
            margin-bottom: 12px;
        }

        .quiz-subject {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .quiz-subject strong {
            color: #334155;
        }

        .quiz-status {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .start-quiz {
            display: block;
            width: 100%;
            text-align: center;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            padding: 13px;
            border-radius: 9px;
            font-weight: 600;
            transition: 0.3s;
        }

        .start-quiz:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(79,70,229,0.25);
        }

        /* EMPTY STATE */

        .empty-state {
            background: white;
            padding: 45px 20px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid #e5e7eb;
        }

        .empty-state h3 {
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #64748b;
            line-height: 1.7;
        }

        /* RESPONSIVE */

        @media (max-width: 650px) {

            .quiz-page {
                padding: 22px 15px;
            }

            .quiz-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .quiz-card {
                padding: 22px;
            }

            .quiz-info h2 {
                font-size: 19px;
            }

        }

    </style>

</head>

<body>

<div class="quiz-page">

    <!-- HEADER -->

    <div class="quiz-header">

        <h1>Available Quizzes 📝</h1>

        <p>
            Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
        </p>

        <p>
            Choose a quiz and test your knowledge.
        </p>

    </div>

    <!-- NAVIGATION -->

    <div class="quiz-navigation">

        <a href="student_dashboard.php">
            ← Dashboard
        </a>

        <a href="my_results.php">
            My Results
        </a>

    </div>

    <!-- QUIZ INFORMATION -->

    <div class="quiz-info">

        <h2>Explore Quizzes</h2>

        <span class="quiz-count">
            <?php echo $total_quizzes; ?> Quizzes Available
        </span>

    </div>

    <!-- QUIZ LIST -->

    <?php if ($total_quizzes > 0) { ?>

        <div class="quiz-grid">

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <div class="quiz-card">

                    <div class="quiz-icon">📚</div>

                    <h3>
                        <?php echo htmlspecialchars($row['quiz_title']); ?>
                    </h3>

                    <p class="quiz-subject">
                        Subject:
                        <strong>
                            <?php echo htmlspecialchars($row['subject_name']); ?>
                        </strong>
                    </p>

                    <span class="quiz-status">
                        Available
                    </span>

                    <a
                        href="attempt_quiz.php?id=<?php echo (int)$row['id']; ?>"
                        class="start-quiz"
                    >
                        Start Quiz →
                    </a>

                </div>

            <?php } ?>

        </div>

    <?php } else { ?>

        <div class="empty-state">

            <h3>📭 No Quizzes Available</h3>

            <p>
                There are currently no quizzes available.
                Please check again later.
            </p>

        </div>

    <?php } ?>

</div>

</body>
</html>

<?php
mysqli_free_result($result);
?>
