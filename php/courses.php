<?php
require_once "db.php";
require_once "auth.php";
require_login();
$user = current_user();

$res = $mysqli->query("SELECT id, title, description FROM courses ORDER BY id DESC");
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
</style><meta charset="utf-8"><title>Courses</title></head>
<body>
<div style="float:right">
  Logged in as: <?php echo htmlspecialchars($user["name"]); ?> (<?php echo htmlspecialchars($user["role"]); ?>)
  | <a href="progress.php">My Progress</a>
  <?php if ($user["role"] === "admin"): ?> | <a href="admin_add_course.php">Add Course</a> | <a href="admin_add_quiz.php">Add Quiz</a><?php endif; ?>
  | <a href="logout.php">Logout</a>
</div>
<h2>Courses</h2>
<ul>
<?php while ($c = $res->fetch_assoc()): ?>
  <li>
    <strong><a href="course.php?id=<?php echo $c["id"]; ?>"><?php echo htmlspecialchars($c["title"]); ?></a></strong><br>
    <small><?php echo htmlspecialchars($c["description"]); ?></small>
  </li>
<?php endwhile; ?>
</ul>
</body></html>
