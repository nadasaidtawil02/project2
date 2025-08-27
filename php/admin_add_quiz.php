<?php
require_once "db.php";
require_once "auth.php";
require_role("admin");

$msg=""; $err="";
$courses = $mysqli->query("SELECT id, title FROM courses ORDER BY title ASC");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $course_id = intval($_POST["course_id"] ?? 0);
  $quiz_title = trim($_POST["quiz_title"] ?? "");
  $questions = $_POST["q"] ?? []; // array of question text
  $options = $_POST["opt"] ?? []; // opt[qi][] = options
  $correct = $_POST["correct"] ?? []; // correct[qi] = index

  if (!$course_id || !$quiz_title || empty($questions)) {
    $err = "Select course, quiz title, and add at least one question";
  } else {
    $stmt = $mysqli->prepare("INSERT INTO quizzes(course_id, title) VALUES(?,?)");
    $stmt->bind_param("is", $course_id, $quiz_title);
    if ($stmt->execute()) {
      $quiz_id = $stmt->insert_id;
      for ($i=0; $i<count($questions); $i++) {
        $qt = trim($questions[$i]);
        if (!$qt) continue;
        $sq = $mysqli->prepare("INSERT INTO quiz_questions(quiz_id, question_text) VALUES(?,?)");
        $sq->bind_param("is", $quiz_id, $qt);
        $sq->execute();
        $qid = $sq->insert_id;
        $opts = $options[$i] ?? [];
        $ci = intval($correct[$i] ?? -1);
        for ($j=0; $j<count($opts); $j++) {
          $ot = trim($opts[$j]);
          if (!$ot) continue;
          $is_correct = ($j === $ci) ? 1 : 0;
          $so = $mysqli->prepare("INSERT INTO quiz_options(question_id, option_text, is_correct) VALUES(?,?,?)");
          $so->bind_param("isi", $qid, $ot, $is_correct);
          $so->execute();
        }
      }
      $msg = "Quiz created!";
    } else { $err = "Failed to create quiz"; }
  }
}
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
</style><meta charset="utf-8"><title>Add Quiz</title>
<script>
function addQuestion() {
  const container = document.getElementById('qs');
  const idx = container.children.length;
  const block = document.createElement('div');
  block.innerHTML = `
    <hr><label>Question <input name="q[${idx}]" required></label><br>
    <div>Options:
      <div><input name="opt[${idx}][]" placeholder="Option 1" required> <input type="radio" name="correct[${idx}]" value="0" checked> correct</div>
      <div><input name="opt[${idx}][]" placeholder="Option 2" required> <input type="radio" name="correct[${idx}]" value="1"> correct</div>
      <div><input name="opt[${idx}][]" placeholder="Option 3"> <input type="radio" name="correct[${idx}]" value="2"> correct</div>
      <div><input name="opt[${idx}][]" placeholder="Option 4"> <input type="radio" name="correct[${idx}]" value="3"> correct</div>
    </div>
  `;
  container.appendChild(block);
}
</script>
</head>
<body>
<p><a href="courses.php">&larr; Back</a></p>
<h2>Add Quiz</h2>
<?php if ($msg): ?><div style="color:green"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
<?php if ($err): ?><div style="color:red"><?php echo htmlspecialchars($err); ?></div><?php endif; ?>
<form method="post">
  <label>Course
    <select name="course_id" required>
      <option value="">-- Select --</option>
      <?php while ($c = $courses->fetch_assoc()): ?>
        <option value="<?php echo $c["id"]; ?>"><?php echo htmlspecialchars($c["title"]); ?></option>
      <?php endwhile; ?>
    </select>
  </label><br>
  <label>Quiz Title <input name="quiz_title" required></label><br>
  <div id="qs"></div>
  <button type="button" onclick="addQuestion()">+ Add Question</button><br><br>
  <button type="submit">Save Quiz</button>
</form>
</body></html>
