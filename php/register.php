<?php
require_once "db.php";
require_once "auth.php";
if (is_logged_in()) { header("Location: courses.php"); exit; }

$error = ""; $ok = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = trim($_POST["name"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $password = $_POST["password"] ?? "";
  if (!$name || !$email || !$password) { $error = "All fields required"; }
  else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $role = "student";
    $stmt = $mysqli->prepare("INSERT INTO users(name, email, role, password_hash) VALUES(?,?,?,?)");
    $stmt->bind_param("ssss", $name, $email, $role, $hash);
    if ($stmt->execute()) { $ok = "Registered! You can now login."; }
    else { $error = "Email may already exist."; }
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
</style><meta charset="utf-8"><title>Register</title></head>
<body>
<h2>Register</h2>
<?php if ($error): ?><div style="color:red"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<?php if ($ok): ?><div style="color:green"><?php echo htmlspecialchars($ok); ?></div><?php endif; ?>
<form method="post">
  <label>Name <input name="name" required></label><br>
  <label>Email <input name="email" type="email" required></label><br>
  <label>Password <input name="password" type="password" required></label><br>
  <button type="submit">Create account</button>
</form>
<p><a href="login.php">Back to login</a></p>
</body></html>
