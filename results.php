<?php
session_start();
include "db.php";

$score = 0;
$totalQuestions = 10;
$category = $_POST["category"] ?? "mixed";

for ($i = 0; $i < $totalQuestions; $i++) {

    $userAnswer = $_POST["answer$i"] ?? "";
    $correctAnswer = $_POST["correct$i"] ?? "";

    if ($userAnswer == $correctAnswer) {
        $score++;
    }
}

// Save score ONLY if logged in
if (isset($_SESSION["user_id"])) {

    $user_id = $_SESSION["user_id"];
    $username = $_SESSION["username"];

    $stmt = $conn->prepare(
        "INSERT INTO scores
        (user_id, username, score, total_questions, category)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "isiis",
        $user_id,
        $username,
        $score,
        $totalQuestions,
        $category
    );

    $stmt->execute();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quiz Results</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Quiz Results</h1>

<h2>
    Your Score:
    <?php echo $score; ?> / <?php echo $totalQuestions; ?>
</h2>

<?php if (isset($_SESSION["user_id"])): ?>

    <p>Your score has been saved.</p>

<?php else: ?>

    <p>
        You are not logged in,
        so this score was not saved.
    </p>

<?php endif; ?>

<br>

<a href="index.php">
    <button>Back Home</button>
</a>

<a href="quiz.php?category=<?php echo $category; ?>">
    <button>Play Again</button>
</a>

</body>
</html>