<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php"); exit;
}
require_once '../config/database.php';
require_once '../includes/header.php';

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT name, email, biography FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $bio = trim($_POST['biography']);

    $update = $pdo->prepare("UPDATE users SET name = ?, biography = ? WHERE id = ?");
    if ($update->execute([$name, $bio, $userId])) {
        echo "<div class='msg success'>✅ Profil berhasil diperbarui.</div>";
        $stmt->execute([$userId]); $user = $stmt->fetch(); // Refresh data tampilan
    } else {
        echo "<div class='msg error'>❌ Gagal memperbarui profil.</div>";
    }
}
?>
<div class="box">
    <h2>👤 Profil Saya</h2>
    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?> <small>(tidak bisa diubah)</small></p>
    <form method="POST">
        <label>Nama:</label><input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
        <label>Biografi:</label><textarea name="biography" rows="4"><?= htmlspecialchars($user['biography']) ?></textarea>
        <button type="submit">💾 Simpan Perubahan</button>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>