<?php
/**
 * Admin Login
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers.php';

// Already logged in
if (is_admin_logged_in()) {
    redirect(ADMIN_URL . '/index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? OR email = ? LIMIT 1");
        $stmt->execute([$username, $username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            audit_log($pdo, 'LOGIN', 'Admin login: ' . $admin['username']);
            redirect(ADMIN_URL . '/index.php');
        } else {
            $error = 'Username atau password salah.';
        }
    } else {
        $error = 'Semua field wajib diisi.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SADEWA TOUR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { 500: '#f97316', 600: '#ea580c' },
                        ocean: { 500: '#0ea5e9', 600: '#0284c7' },
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        display: ['Outfit', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700&display=swap"
        rel="stylesheet">
</head>

<body
    class="font-sans min-h-screen bg-gradient-to-br from-ocean-500 via-primary-500 to-primary-600 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div
                class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-xl">
                <span class="text-white font-display font-bold text-3xl">S</span>
            </div>
            <h1 class="font-display font-bold text-2xl text-white">SADEWA TOUR</h1>
            <p class="text-white/70 text-sm mt-1">Admin Dashboard</p>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <h2 class="font-display font-bold text-xl text-gray-900 text-center mb-6">Login Admin</h2>

            <?php if ($error): ?>
                <div class="bg-red-50 border border-red-200 text-red-600 text-sm px-4 py-3 rounded-xl mb-5">
                    <?= sanitize($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Username atau Email</label>
                    <input type="text" name="username" value="<?= sanitize($_POST['username'] ?? '') ?>" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all outline-none"
                        placeholder="Masukkan username">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all outline-none"
                        placeholder="Masukkan password">
                </div>
                <button type="submit"
                    class="w-full py-3 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-xl font-semibold text-sm shadow-lg shadow-primary-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all">
                    Masuk
                </button>
            </form>
        </div>

        <p class="text-center text-white/50 text-xs mt-6">&copy;
            <?= date('Y') ?> Sadewa Tour
        </p>
    </div>
</body>

</html>