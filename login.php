<?php
session_start();
require_once '../config/database.php';
require_once '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(); 

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: ../pages/dashboard.php");
        exit;
    } else {
        echo "<div class='msg error'>🔒 Login gagal: Email atau password salah.</div>";
    }
}
?>
<div class="box">
    <h2>🔑 Login</h2>
    <form method="POST">
        <label>Email:</label><input type="email" name="email" required>
        <label>Password:</label><input type="password" name="password" required>
        <button type="submit">Masuk</button>
    </form>
    <p>Belum punya akun? <a href="register.php">Register sekarang</a></p>
</div>
<?php require_once '../includes/footer.php'; ?>