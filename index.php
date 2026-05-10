<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Media World Quiz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div style="text-align: right;">
        <?php if (isset($_SESSION["user_id"])): ?>
            <span>Logged in as <?php echo $_SESSION["username"]; ?></span>
            <a href="logout.php"><button>Sign Out</button></a>
        <?php else: ?>
            <a href="login.php"><button>Log In / Sign Up</button></a>
        <?php endif; ?>
    </div>

    <h1>Media World Quiz</h1>

    <form action="quiz.php" method="GET">
        <label for="category">Choose a quiz:</label>

        <select name="category" id="category">
            <option value="media">Media Questions</option>
            <option value="world">World Questions</option>
            <option value="mixed">Both / Mixed</option>
        </select>

        <br><br>

        <button type="submit">Start Quiz</button>
    </form>

    <br>

    <a href="profile.php"><button>Previous Attempts</button></a>
    <a href="leaderboard.php"><button>Leaderboard</button></a>

</body>
</html>