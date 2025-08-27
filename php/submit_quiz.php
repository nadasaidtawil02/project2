<?php
require_once "db.php";
require_once "auth.php";
require_login();

$user = current_user();
$quiz_id = intval($_POST["quiz_id"] ?? 0);
$answers = $_POST["answer"] ?? [];

if (!$quiz_id || empty($answers)) { echo "Missing answers"; exit; }

$tq = $mysqli->prepare("SELECT COUNT(*) as cnt FROM quiz_questions WHERE quiz_id=?");
$tq->bind_param("i", $quiz_id);
$tq->execute();
$total = $tq->get_result()->fetch_assoc()["cnt"] ?? 0;

$score = 0;
foreach ($answers as $question_id => $option_id) {
  $stmt = $mysqli->prepare("SELECT is_correct FROM quiz_options WHERE id=? AND question_id=?");
  $stmt->bind_param("ii", $option_id, $question_id);
  $stmt->execute();
  $row = $stmt->get_result()->fetch_assoc();
  if ($row && intval($row["is_correct"]) === 1) $score++;
}

$ins = $mysqli->prepare("INSERT INTO quiz_attempts(user_id, quiz_id, score, total) VALUES(?,?,?,?)");
$ins->bind_param("iiii", $user["id"], $quiz_id, $score, $total);
$ins->execute();

$percent = $total ? round($score * 100 / $total) : 0;

?>
<!doctype html><html><head><style>
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
    color: #333;
}

h1, h2 {
    color: #444;
}

.container {
    width: 80%;
    margin: 0 auto;
}

form {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

input[type="email"], input[type="password"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 4px;
    border: 1px solid #ccc;
}

input[type="submit"] {
    background-color: #4CAF50;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 4px;
    cursor: pointer;
}

input[type="submit"]:hover {
    background-color: #45a049;
}

.error {
    color: red;
    font-size: 14px;
}
</style><meta charset="utf-8"><title>Quiz Feedback</title></head>
<body>
<p><a href="courses.php">&larr; Back</a></p>
<h2>Result</h2>
<p>Score: <strong><?php echo $score; ?> / <?php echo $total; ?></strong> (<?php echo $percent; ?>%)</p>
<?php if ($percent >= 60): ?>
  <p style="color:green">Good job! You passed.</p>
<?php else: ?>
  <p style="color:orange">Keep practicing. Review the material and try again.</p>
<?php endif; ?>
</body></html>
