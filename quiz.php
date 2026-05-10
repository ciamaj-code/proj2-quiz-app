<?php
session_start();

$data = json_decode(file_get_contents("mediaworldquestions.json"), true);

$category = $_GET["category"] ?? "mixed";

if ($category == "media") {
    $questions = $data["Media"];
}
elseif ($category == "world") {
    $questions = $data["World"];
}
else {
    $questions = array_merge($data["Media"], $data["World"]);
}

shuffle($questions);

$selectedQuestions = array_slice($questions, 0, 10);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quiz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1><?php echo ucfirst($category); ?> Quiz</h1>

<h2 id="timer">Time Left: 300</h2>

<form id="quizForm" action="results.php" method="POST">

<input type="hidden" name="category" value="<?php echo $category; ?>">

<?php foreach ($selectedQuestions as $index => $q): ?>

    <div>
        <h3>
            <?php echo ($index + 1) . ". " . $q["question"]; ?>
        </h3>

        <input type="radio" name="answer<?php echo $index; ?>" value="A" required>
        <?php echo $q["A"]; ?>
        <br>

        <input type="radio" name="answer<?php echo $index; ?>" value="B">
        <?php echo $q["B"]; ?>
        <br>

        <input type="radio" name="answer<?php echo $index; ?>" value="C">
        <?php echo $q["C"]; ?>
        <br>

        <input type="radio" name="answer<?php echo $index; ?>" value="D">
        <?php echo $q["D"]; ?>
        <br><br>

        <input type="hidden"
               name="correct<?php echo $index; ?>"
               value="<?php echo $q["answer"]; ?>">

    </div>

    <hr>

<?php endforeach; ?>

<button type="submit">Submit Quiz</button>

</form>

<script>
let timeLeft = 300;

const timer = document.getElementById("timer");
const form = document.getElementById("quizForm");

const countdown = setInterval(() => {

    timeLeft--;

    timer.innerHTML = "Time Left: " + timeLeft + " seconds";

    if (timeLeft <= 0) {

        clearInterval(countdown);

        alert("Time is up!");

        form.submit();
    }

}, 1000);
</script>

</body>
</html>