
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>QuizMaster | Quiz Management System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            width: 100%;
            padding: 18px 7%;
            background: #172554;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 15px;
        }

        .nav-links a:hover {
            color: #a5b4fc;
        }

        .hero {
            flex: 1;
            padding: 70px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .hero-content {
            width: 100%;
            max-width: 850px;
        }

        .hero h1 {
            font-size: clamp(30px, 5vw, 50px);
            color: #172554;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero h1 span {
            color: #6366f1;
        }

        .hero p {
            font-size: 17px;
            color: #64748b;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 50px;
        }

        .btn {
            display: inline-block;
            padding: 14px 25px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }

        .student-btn {
            background: #4f46e5;
            color: white;
        }

        .student-btn:hover {
            background: #3730a3;
            transform: translateY(-2px);
        }

        .admin-btn {
            background: #172554;
            color: white;
        }

        .admin-btn:hover {
            background: #0f172a;
            transform: translateY(-2px);
        }

        .register-btn {
            background: white;
            color: #4f46e5;
            border: 1px solid #4f46e5;
        }

        .register-btn:hover {
            background: #eef2ff;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            width: 100%;
        }

        .feature-card {
            background: white;
            padding: 25px 20px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        }

        .feature-card .icon {
            font-size: 35px;
            margin-bottom: 15px;
        }

        .feature-card h3 {
            color: #172554;
            margin-bottom: 10px;
        }

        .feature-card p {
            font-size: 14px;
            margin-bottom: 0;
        }

        footer {
            background: #172554;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 14px;
        }

        @media (max-width: 700px) {
            .navbar {
                justify-content: center;
                text-align: center;
            }

            .nav-links {
                justify-content: center;
            }

            .hero {
                padding: 45px 15px;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .btn {
                width: 100%;
                max-width: 300px;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
        }

        @media (max-width: 350px) {
            .logo {
                font-size: 21px;
            }

            .nav-links {
                gap: 12px;
            }

            .hero p {
                font-size: 15px;
            }

            .feature-card {
                padding: 20px 15px;
            }
        }
    </style>
</head>

<body>

    <header class="navbar">

        <div class="logo">
            🎓 QuizMaster
        </div>

        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="login.php">Student Login</a>
            <a href="admin_login.php">Admin Login</a>
        </nav>

    </header>

    <section class="hero">

        <div class="hero-content">

            <h1>
                Welcome to <span>QuizMaster</span>
            </h1>

            <p>
                Online Quiz Management System
                <br>
                Learn, Practice, Test Your Knowledge and Track Your Performance.
            </p>

            <div class="hero-buttons">

                <a href="login.php" class="btn student-btn">
                    Student Login →
                </a>

                <a href="register.php" class="btn register-btn">
                    Create Student Account
                </a>

                <a href="admin_login.php" class="btn admin-btn">
                    Admin Login →
                </a>

            </div>

            <div class="features">

                <div class="feature-card">
                    <div class="icon">📚</div>
                    <h3>Multiple Quizzes</h3>
                    <p>Access available quizzes and test your knowledge in different subjects.</p>
                </div>

                <div class="feature-card">
                    <div class="icon">⏱️</div>
                    <h3>Practice & Learn</h3>
                    <p>Attempt questions and improve your learning through practice.</p>
                </div>

                <div class="feature-card">
                    <div class="icon">📊</div>
                    <h3>Track Results</h3>
                    <p>View your quiz scores and track your performance history.</p>
                </div>

            </div>

        </div>

    </section>

    <footer>
        © 2021 QuizMaster | Online Quiz Management System
    </footer>

</body>
</html>
