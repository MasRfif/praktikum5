<?php
require_once 'config/session.php';

if (isset($_SESSION['user_id'])) {
    header("Location: admin_dashboard.php");
    exit;
}

$error   = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar - SmartSociety</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/style.css" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#B45309",
                        "dark-bg": "#1C1917",
                        "dark-text": "#F3F4F6",
                        "card-bg-dark": "#292524",
                    },
                    fontFamily: {
                        title: ["Playfair Display", "serif"],
                        body: ["DM Sans", "sans-serif"],
                    },
                },
            },
        };
    </script>
</head>
<body class="font-body bg-dark-bg text-dark-text min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-card-bg-dark p-8 rounded-xl shadow-2xl" style="border: 1px solid rgba(180,83,9,0.2)">

        <h2 class="font-title text-3xl text-center mb-2" style="color:#B45309">Buat Akun Baru</h2>
        <p class="text-center text-gray-400 text-sm mb-6">
            Daftar sebagai pengguna untuk melihat semua acara desa.
        </p>

        <?php if ($error): ?>
            <div class="alert alert-error" id="flash-alert"><?= htmlspecialchars(urldecode($error)) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success" id="flash-alert"><?= htmlspecialchars(urldecode($success)) ?></div>
        <?php endif; ?>

        <form method="POST" action="auth/register_process.php">
            <div class="mb-4">
                <label for="reg-username" class="block text-sm font-medium mb-1 text-gray-300">Username</label>
                <input
                    type="text"
                    id="reg-username"
                    name="username"
                    class="input-dark"
                    placeholder="Masukkan username"
                    required
                />
            </div>

            <div class="mb-4">
                <label for="reg-email" class="block text-sm font-medium mb-1 text-gray-300">Email</label>
                <input
                    type="email"
                    id="reg-email"
                    name="email"
                    class="input-dark"
                    placeholder="email@contoh.com"
                    required
                />
            </div>

            <div class="mb-4">
                <label for="reg-password" class="block text-sm font-medium mb-1 text-gray-300">Password</label>
                <input
                    type="password"
                    id="reg-password"
                    name="password"
                    class="input-dark"
                    placeholder="Minimal 6 karakter"
                    required
                />
            </div>

            <div class="mb-6">
                <label for="confirm-password" class="block text-sm font-medium mb-1 text-gray-300">Konfirmasi Password</label>
                <input
                    type="password"
                    id="confirm-password"
                    name="confirm_password"
                    class="input-dark"
                    placeholder="Ulangi password"
                    required
                />
            </div>

            <button
                type="submit"
                class="w-full text-white font-semibold py-3 rounded-lg transition duration-300"
                style="background:#B45309"
                onmouseover="this.style.background='#92400E'"
                onmouseout="this.style.background='#B45309'"
            >
                Daftar Akun
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-400">
            Sudah punya akun?
            <a href="login.php" style="color:#B45309" class="font-semibold hover:underline">Masuk</a>
        </p>
    </div>

    <script>
        // Validasi password cocok sebelum submit
        document.querySelector("form").addEventListener("submit", function (e) {
            const pw  = document.getElementById("reg-password").value;
            const cpw = document.getElementById("confirm-password").value;
            if (pw !== cpw) {
                e.preventDefault();
                alert("Password dan konfirmasi password tidak cocok.");
            }
        });

        window.addEventListener("DOMContentLoaded", function () {
            const alert = document.getElementById("flash-alert");
            if (alert) {
                setTimeout(function () {
                    alert.style.transition = "opacity 0.5s";
                    alert.style.opacity = "0";
                    setTimeout(function () { alert.remove(); }, 500);
                }, 4000);
            }
        });
    </script>
</body>
</html>
