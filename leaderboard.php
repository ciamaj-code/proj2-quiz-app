<?php
session_start();
include "db.php";

$sql = "
SELECT username, MAX(score) AS best_score, total_questions, category
FROM scores
GROUP BY username, total_questions, category
ORDER BY best_score DESC
LIMIT 10
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Leaderboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Leaderboard</h1>

<table border="1" style="margin: auto;">
    <tr>
        <th>Rank</th>
        <th>User</th>
        <th>Best Score</th>
        <th>Total</th>
        <th>Category</th>
    </tr>

    <?php
    $rank = 1;

    if ($result && $result->num_rows > 0):
        while ($row = $result->fetch_assoc()):
    ?>
        <tr>
            <td><?php echo $rank; ?></td>
            <td><?php echo $row["username"]; ?></td>
            <td><?php echo $row["best_score"]; ?></td>
            <td><?php echo $row["total_questions"]; ?></td>
            <td><?php echo $row["category"]; ?></td>
        </tr>
    <?php
        $rank++;
        endwhile;
    else:
    ?>
        <tr>
            <td colspan="5">No scores yet.</td>
        </tr>
    <?php endif; ?>
</table>

<br>

<a href="index.php">
    <button>Back Home</button>
</a>

</body>
</html>