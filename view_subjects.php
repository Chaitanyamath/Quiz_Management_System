
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    $stmt = mysqli_prepare($conn, "DELETE FROM subjects WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: view_subjects.php");
        exit();
    } else {
        echo "Unable to Delete Subject!";
    }

    mysqli_stmt_close($stmt);
}

$sql = "SELECT * FROM subjects ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Subjects</title>
</head>
<body>

    <h1>All Subjects</h1>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Subject Name</th>
            <th>Action</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {
        ?>

        <tr>
            <td><?php echo $row['id']; ?></td>

            <td>
                <?php echo htmlspecialchars($row['subject_name']); ?>
            </td>
             <td>
        <a href="view_subjects.php?delete=<?php echo $row['id']; ?>"
           onclick="return confirm('Are you sure you want to delete this subject?');">
           Delete
        </a>
            </td>
        </tr>

        <?php
            }

        } else {
        ?>

        <tr>
            <td colspan="2">No Subjects Found!</td>
        </tr>

        <?php
        }
        ?>

    </table>

    <br>

    <a href="add_subject.php">Add New Subject</a>

    <br><br>

    <a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
