<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi User Sederhana</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 900px; margin: 30px auto; padding: 0 15px; color: #333; }
        nav { background: #f4f4f4; padding: 10px; margin-bottom: 20px; border-radius: 5px; }
        nav a { margin-right: 15px; text-decoration: none; color: #0066cc; font-weight: 500; }
        nav a:hover { text-decoration: underline; }
        .box { border: 1px solid #ddd; padding: 20px; border-radius: 5px; margin-bottom: 20px; }
        label { display: block; margin-top: 12px; font-weight: 500; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { margin-top: 15px; padding: 9px 18px; background: #0066cc; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0055aa; }
        .msg { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .error { background: #ffe6e6; color: #cc0000; border: 1px solid #ff9999; }
        .success { background: #e6ffe6; color: #008000; border: 1px solid #99ff99; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #f9f9f9; }
    </style>
</head>
<body>
<nav>
    <a href="../index.php">🏠 Home</a>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="dashboard.php">👥 Daftar User</a>
        <a href="profile.php">👤 Profil Saya</a>
        <a href="../auth/logout.php">🚪 Logout</a>
    <?php else: ?>
        <a href="login.php">🔑 Login</a>
        <a href="register.php">📝 Register</a>
    <?php endif; ?>
</nav>