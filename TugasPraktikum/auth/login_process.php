<?php
require_once '../config/session.php';
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../login.php");
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

if (empty($email) || empty($password)) {
    header("Location: ../login.php?error=Isi+semua+field");
    exit;
}

$stmt = $conn->prepare("SELECT id, username, email, password, role FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user   = $result->fetch_assoc();

if (!$user || !password_verify($password, $user['password'])) {
    header("Location: ../login.php?error=Email+atau+password+salah");
    exit;
}

$_SESSION['user_id']   = $user['id'];
$_SESSION['username']  = $user['username'];
$_SESSION['email']     = $user['email'];
$_SESSION['role']      = $user['role'];

if ($remember) {
    setcookie("remember_email", $email, time() + (86400 * 30), "/", "", false, true);
} else {
    setcookie("remember_email", "", time() - 3600, "/");
}

header("Location: ../admin_dashboard.php");
exit;
