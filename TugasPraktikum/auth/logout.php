<?php
require_once '../config/session.php';

session_unset();
session_destroy();

setcookie("remember_email", "", time() - 3600, "/");

header("Location: ../login.php?success=Anda+berhasil+keluar");
exit;
