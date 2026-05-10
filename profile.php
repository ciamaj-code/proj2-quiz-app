<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("SELECT * FROM scores WHERE user_id = ? ORDER BY taken_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Previous Attempts</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Previous Attempts</h1>

<table border="1" style="margin: auto;">
    <tr>
        <th>Score</th>
        <th>Total</th>
        <th>Category</th>
        <th>Date</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row["score"]; ?></td>
            <td><?php echo $row["total_questions"]; ?></td>
            <td><?php echo $row["category"]; ?></td>
            <td><?php echo $row["taken_at"]; ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<br>

<a href="index.php"><button>Back Home</button></a>

</body>
</html>