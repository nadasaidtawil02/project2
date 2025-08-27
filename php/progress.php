<?php
require_once "db.php";
require_once "auth.php";
require_login();
$user = current_user();

$stmt = $mysqli->prepare("
  SELECT qa.id, q.title AS quiz_title, c.title AS course_title, qa.score, qa.total, qa.created_at
  FROM quiz_attempts qa
  JOIN quizzes q ON q.id=qa.quiz_id
  JOIN courses c ON c.id=q.course_id
  WHERE qa.user_id=?
  ORDER BY qa.created_at DESC
");
$stmt->bind_param("i", $user["id"]);
$stmt->execute();
$res = $stmt->get_result();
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
</style><meta charset="utf-8"><title>My Progress</title></head>
<body>
<p><a href="courses.php">&larr; Back</a></p>
<h2>My Progress</h2>
<table border="1" cellpadding="6">
  <tr><th>Date</th><th>Course</th><th>Quiz</th><th>Score</th></tr>
  <?php while ($row = $res->fetch_assoc()): ?>
    <tr>
      <td><?php echo htmlspecialchars($row["created_at"]); ?></td>
      <td><?php echo htmlspecialchars($row["course_title"]); ?></td>
      <td><?php echo htmlspecialchars($row["quiz_title"]); ?></td>
      <td><?php echo intval($row["score"]); ?> / <?php echo intval($row["total"]); ?></td>
    </tr>
  <?php endwhile; ?>
</table>
</body></html>
