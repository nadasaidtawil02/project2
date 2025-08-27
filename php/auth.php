<?php
session_start();

function current_user() {
  return $_SESSION["user"] ?? null;
}
function is_logged_in() {
  return !!current_user();
}
function require_login() {
  if (!is_logged_in()) {
    header("Location: login.php"); exit;
  }
}
function require_role($role) {
  require_login();
  if (!isset($_SESSION["user"]["role"]) || $_SESSION["user"]["role"] !== $role) {
    http_response_code(403);
    echo "Forbidden: requires role {$role}"; exit;
  }
}
?>
