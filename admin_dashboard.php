
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

$admin_name = htmlspecialchars($_SESSION['user_name']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard | QuizMaster</title>
    <link rel="stylesheet" href="css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<div class="admin-layout">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="logo">
            🎓 QuizMaster
        </div>

        <p class="menu-label">MAIN MENU</p>

        <a href="admin_dashboard.php" class="active">
            🏠 Dashboard
        </a>

        <p class="menu-label">SUBJECT MANAGEMENT</p>

        <a href="add_subject.php">➕ Add Subject</a>
        <a href="view_subjects.php">📚 Manage Subjects</a>

        <p class="menu-label">QUIZ MANAGEMENT</p>

        <a href="add_quiz.php">➕ Add Quiz</a>
        <a href="view_quizzes.php">📝 Manage Quizzes</a>

        <p class="menu-label">QUESTION MANAGEMENT</p>

        <a href="add_question.php">➕ Add Questions</a>
        <a href="view_questions.php">📋 Manage Questions</a>

        <p class="menu-label">RESULTS</p>

        <a href="admin_results.php">📊 Student Results</a>

        <div class="sidebar-bottom">
            <a href="logout.php">🚪 Logout</a>
        </div>

    </aside>


    <!-- MAIN CONTENT -->

    <main class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <div>
                <h2>Admin Dashboard</h2>
                <p class="topbar-subtitle">Quiz Management System</p>
            </div>

            <div class="admin-profile">
                <div class="profile-icon">A</div>

                <div>
                    <strong><?php echo $admin_name; ?></strong>
                    <small>Administrator</small>
                </div>
            </div>

        </div>


        <!-- WELCOME SECTION -->

        <section class="welcome-banner">

            <div>
                <span class="welcome-tag">ADMIN PANEL</span>

                <h1>Welcome Back, <?php echo $admin_name; ?>! 👋</h1>

                <p>
                    Manage your subjects, quizzes, questions
                    and student performance from one place.
                </p>
            </div>

            <div class="welcome-icon">🎓</div>

        </section>


        <!-- DASHBOARD HEADING -->

        <div class="section-heading">
            <div>
                <h2>Management Overview</h2>
                <p>Quick access to your management activities.</p>
            </div>
        </div>


        <!-- MANAGEMENT CARDS -->

        <div class="dashboard-cards">

            <a href="view_subjects.php" class="management-card">
                <div class="card-icon purple-icon">📚</div>
                <h3>Subjects</h3>
                <p>Add, view and manage all subjects.</p>
                <span>Manage Subjects →</span>
            </a>


            <a href="view_quizzes.php" class="management-card">
                <div class="card-icon blue-icon">📝</div>
                <h3>Quizzes</h3>
                <p>Create and manage quizzes.</p>
                <span>Manage Quizzes →</span>
            </a>


            <a href="view_questions.php" class="management-card">
                <div class="card-icon orange-icon">❓</div>
                <h3>Questions</h3>
                <p>Add and manage quiz questions.</p>
                <span>Manage Questions →</span>
            </a>


            <a href="admin_results.php" class="management-card">
                <div class="card-icon green-icon">📊</div>
                <h3>Student Results</h3>
                <p>View student quiz performance.</p>
                <span>View Results →</span>
            </a>

        </div>


        <!-- QUICK ACTIONS -->

        <div class="section-heading">
            <div>
                <h2>Quick Actions</h2>
                <p>Start a new management activity.</p>
            </div>
        </div>


        <div class="quick-actions">

            <a href="add_subject.php" class="quick-btn">
                + Add New Subject
            </a>

            <a href="add_quiz.php" class="quick-btn">
                + Create New Quiz
            </a>

            <a href="add_question.php" class="quick-btn">
                + Add New Question
            </a>

        <!-- RESET STUDENT PASSWORD -->
            <a href="admin_reset_password.php" class="quick-btn">
                Reset Student Password
             </a>
        </div>


        <!-- FOOTER -->

        <footer class="dashboard-footer">
            © 2021 QuizMaster | Admin Dashboard
        </footer>

    </main>

</div>

</body>
</html>
