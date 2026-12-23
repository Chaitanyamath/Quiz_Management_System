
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
            padding: 40px 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            color: #172554;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .header p {
            color: #64748b;
            font-size: 15px;
        }

        .results-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
            overflow-x: auto;
        }

        .results-card h2 {
            color: #1e293b;
            margin-bottom: 20px;
            font-size: 22px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th {
            background: #2563eb;
            color: white;
            padding: 15px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
            font-size: 14px;
        }

        tr:hover td {
            background: #f8fafc;
        }

        .score {
            display: inline-block;
            background: #dcfce7;
            color: #15803d;
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: bold;
        }

        .no-results {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            background: #2563eb;
            color: white;
            padding: 12px 22px;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #1d4ed8;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            .results-card {
                padding: 20px 12px;
            }

            .header h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>My Quiz Results</h1>

        <p>
            Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
        </p>

        <p>Here you can check your previous quiz performance.</p>
    </div>

    <div class="results-card">

        <h2>Result History</h2>

        <table>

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

                <td>
                    <?php echo htmlspecialchars($row['subject_name']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['quiz_title']); ?>
                </td>

                <td>
                    <span class="score">
                        <?php echo $row['score']; ?>
                    </span>
                </td>
            </tr>

            <?php
                }

            } else {
            ?>

            <tr>
                <td colspan="4" class="no-results">
                    No Results Available Yet!
                </td>
            </tr>

            <?php } ?>

        </table>

    </div>

    <a href="available_quizzes.php" class="back-btn">
        Back to Available Quizzes
    </a>

</div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>
