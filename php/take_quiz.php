<?php
require_once "db.php";
require_once "auth.php";
require_login();

$quiz_id = intval($_GET["id"] ?? 0);
$qz = $mysqli->prepare("SELECT q.id, q.title, c.title AS course_title FROM quizzes q JOIN courses c ON c.id=q.course_id WHERE q.id=?");
$qz->bind_param("i", $quiz_id);
$qz->execute();
$quiz = $qz->get_result()->fetch_assoc();
if (!$quiz) { http_response_code(404); echo "Quiz not found"; exit; }

$qs = $mysqli->prepare("SELECT id, question_text FROM quiz_questions WHERE quiz_id=?");
$qs->bind_param("i", $quiz_id);
$qs->execute();
$questions = $qs->get_result();
?>
<!doctype html><html><head><style>
/* Global Styles */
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
</style><meta charset="utf-8"><title><?php echo htmlspecialchars($quiz["title"]); ?></title></head>
<body>
<p><a href="courses.php">&larr; Back</a></p>
<h2><?php echo htmlspecialchars($quiz["title"]); ?> — <small><?php echo htmlspecialchars($quiz["course_title"]); ?></small></h2>
<form method="post" action="submit_quiz.php">
  <input type="hidden" name="quiz_id" value="<?php echo $quiz_id; ?>">
  <ol>
  <?php while ($q = $questions->fetch_assoc()): 
    $opts = $mysqli->prepare("SELECT id, option_text FROM quiz_options WHERE question_id=?");
    $opts->bind_param("i", $q["id"]);
    $opts->execute();
    $options = $opts->get_result();
  ?>
    <li>
      <p><?php echo htmlspecialchars($q["question_text"]); ?></p>
      <?php while ($o = $options->fetch_assoc()): ?>
        <label><input type="radio" name="answer[<?php echo $q["id"]; ?>]" value="<?php echo $o["id"]; ?>" required> 
          <?php echo htmlspecialchars($o["option_text"]); ?></label><br>
      <?php endwhile; ?>
    </li>
  <?php endwhile; ?>
  </ol>
  <button type="submit">Submit</button>
</form>
</body></html>
