<?php
require_once "db.php";
require_once "auth.php";
require_login();

$course_id = intval($_GET["id"] ?? 0);
$stmt = $mysqli->prepare("SELECT id, title, description FROM courses WHERE id=?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();
if (!$course) { http_response_code(404); echo "Course not found"; exit; }

$q = $mysqli->prepare("SELECT id, title FROM quizzes WHERE course_id=?");
$q->bind_param("i", $course_id);
$q->execute();
$quizzes = $q->get_result();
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
</style><meta charset="utf-8"><title><?php echo htmlspecialchars($course["title"]); ?></title></head>
<body>
<p><a href="courses.php">&larr; Back</a></p>
<h2><?php echo htmlspecialchars($course["title"]); ?></h2>
<p><?php echo htmlspecialchars($course["description"]); ?></p>

<h3>Quizzes</h3>
<ul>
<?php while ($z = $quizzes->fetch_assoc()): ?>
  <li><a href="take_quiz.php?id=<?php echo $z["id"]; ?>"><?php echo htmlspecialchars($z["title"]); ?></a></li>
<?php endwhile; ?>
</ul>
</body></html>
