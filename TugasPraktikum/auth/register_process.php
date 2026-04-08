<?php
require_once '../config/session.php';
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../register.php");
    exit;
}

$username        = trim($_POST['username'] ?? '');
$email           = trim($_POST['email'] ?? '');
$password        = $_POST['password'] ?? '';
$confirm         = $_POST['confirm_password'] ?? '';

if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
    header("Location: ../register.php?error=Isi+semua+field");
    exit;
}

if ($password !== $confirm) {
    header("Location: ../register.php?error=Password+tidak+cocok");
    exit;
}

if (strlen($password) < 6) {
    header("Location: ../register.php?error=Password+minimal+6+karakter");
    exit;
}

$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    header("Location: ../register.php?error=Email+sudah+terdaftar");
    exit;
}

$hashed = password_hash($password, PASSWORD_DEFAULT);
$role   = 'user';

$stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $username, $email, $hashed, $role);

if ($stmt->execute()) {
    header("Location: ../login.php?success=Akun+berhasil+dibuat%2C+silakan+masuk");
} else {
    header("Location: ../register.php?error=Gagal+mendaftar%2C+coba+lagi");
}
exit;
