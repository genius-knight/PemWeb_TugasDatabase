<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php"); exit;
}
require_once '../config/database.php';
require_once '../includes/header.php';

$stmt = $pdo->query("SELECT id, name, email, biography, created_at FROM users ORDER BY id DESC");
$users = $stmt->fetchAll();
?>
<div class="box">
    <h2>👥 Daftar Seluruh User</h2>
    <?php if (empty($users)): ?>
        <p>Belum ada user yang terdaftar.</p>
    <?php else: ?>
        <table>
            <tr><th>ID</th><th>Nama</th><th>Email</th><th>Biografi</th><th>Tanggal</th></tr>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><?= htmlspecialchars($u['name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= htmlspecialchars($u['biography']) ?: '<em>Kosong</em>' ?></td>
                    <td><?= date('d M Y H:i', strtotime($u['created_at'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>
<?php require_once '../includes/footer.php'; ?>