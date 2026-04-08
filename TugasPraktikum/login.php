<?php
require_once 'config/session.php';

// Redirect kalau sudah login
if (isset($_SESSION['user_id'])) {
    header("Location: admin_dashboard.php");
    exit;
}

$error   = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';

// Isi email dari cookie remember me
$rememberedEmail = $_COOKIE['remember_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masuk - SmartSociety</title>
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

    <div class="w-full max-w-sm sm:max-w-md bg-card-bg-dark p-6 sm:p-8 rounded-xl shadow-2xl" style="border: 1px solid rgba(180,83,9,0.2)">

        <h2 class="font-title text-3xl text-center mb-2" style="color:#B45309">Selamat Datang</h2>
        <p class="text-center text-xs text-gray-500 mb-6">
            Testing: admin@desa.com | penyelenggara@desa.com | user@desa.com<br>
            Password semua: <span class="text-gray-400">123456</span>
        </p>

        <?php if ($error): ?>
            <div class="alert alert-error" id="flash-alert"><?= htmlspecialchars(urldecode($error)) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success" id="flash-alert"><?= htmlspecialchars(urldecode($success)) ?></div>
        <?php endif; ?>

        <form method="POST" action="auth/login_process.php">
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium mb-1 text-gray-300">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($rememberedEmail) ?>"
                    class="input-dark"
                    placeholder="email@contoh.com"
                    required
                />
            </div>

            <div class="mb-5">
                <label for="password" class="block text-sm font-medium mb-1 text-gray-300">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="input-dark"
                    placeholder="Masukkan password"
                    required
                />
            </div>

            <div class="flex items-center mb-5">
                <input
                    type="checkbox"
                    id="remember"
                    name="remember"
                    class="mr-2 accent-amber-600"
                    <?= $rememberedEmail ? 'checked' : '' ?>
                />
                <label for="remember" class="text-sm text-gray-400">Ingat Saya</label>
            </div>

            <button
                type="submit"
                class="w-full text-white font-semibold py-3 rounded-lg transition duration-300"
                style="background:#B45309"
                onmouseover="this.style.background='#92400E'"
                onmouseout="this.style.background='#B45309'"
            >
                Masuk
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-400">
            Lupa password?
            <a href="#" style="color:#B45309" class="hover:underline">Reset</a>
        </p>
        <p class="mt-2 text-center text-sm text-gray-400">
            Belum punya akun?
            <a href="register.php" style="color:#B45309" class="hover:underline font-semibold">Daftar</a>
        </p>
    </div>

    <script>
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
