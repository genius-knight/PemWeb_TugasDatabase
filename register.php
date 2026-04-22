<?php
session_start();
require_once '../config/database.php';
require_once '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $bio = trim($_POST['biography']);

    if ($name && $email && $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, biography) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $hash, $bio])) {
            echo "<div class='msg success'>✅ Register berhasil! Silakan login.</div>";
            echo "<p><a href='login.php'>➡️ Ke Halaman Login</a></p>";
            exit;
        }
    }
    echo "<div class='msg error'>❌ Gagal register. Pastikan semua field wajib terisi & email belum digunakan.</div>";
}
?>
<div class="box">
    <h2>📝 Register</h2>
    <form method="POST">
        <label>Nama:</label><input type="text" name="name" required>
        <label>Email:</label><input type="email" name="email" required>
        <label>Password:</label><input type="password" name="password" required>
        <label>Biografi:</label><textarea name="biography" rows="3"></textarea>
        <button type="submit">Daftar</button>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>