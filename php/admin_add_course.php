<?php
require_once "db.php";
require_once "auth.php";
require_role("admin");

$msg = ""; $err = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $title = trim($_POST["title"] ?? "");
  $description = trim($_POST["description"] ?? "");
  if (!$title) $err = "Title is required";
  else {
    $stmt = $mysqli->prepare("INSERT INTO courses(title, description, created_by) VALUES(?,?,?)");
    $admin_id = current_user()["id"];
    $stmt->bind_param("ssi", $title, $description, $admin_id);
    if ($stmt->execute()) { $msg = "Course added!"; }
    else { $err = "Failed to add course"; }
  }
}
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
</style><meta charset="utf-8"><title>Add Course</title></head>
<body>
<p><a href="courses.php">&larr; Back</a></p>
<h2>Add Course</h2>
<?php if ($msg): ?><div style="color:green"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
<?php if ($err): ?><div style="color:red"><?php echo htmlspecialchars($err); ?></div><?php endif; ?>
<form method="post">
  <label>Title <input name="title" required></label><br>
  <label>Description <textarea name="description" rows="3"></textarea></label><br>
  <button type="submit">Save</button>
</form>
</body></html>
