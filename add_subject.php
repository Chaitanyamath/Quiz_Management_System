
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

$message = "";

if (isset($_POST['add_subject'])) {

    $subject = trim($_POST['subject_name']);

    if ($subject != "") {

        $sql = "INSERT INTO subjects (subject_name) VALUES (?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $subject);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Subject Added Successfully!";
        } else {
            $message = "Unable to Add Subject!";
        }

        mysqli_stmt_close($stmt);

    } else {
        $message = "Please Enter Subject Name!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Subject</title>
</head>
<body>

    <h1>Add New Subject</h1>

    <form method="POST">

        <label>Subject Name:</label><br>

        <input type="text"
               name="subject_name"
               placeholder="Enter Subject Name"
               required>

        <br><br>

        <button type="submit" name="add_subject">
            Add Subject
        </button>

    </form>

    <p><?php echo htmlspecialchars($message); ?></p>

    <a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
