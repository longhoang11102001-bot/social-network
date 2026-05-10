<?php
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: signin.php"); exit; }

$owner = $_GET['owner'] ?? $_SESSION['username'];
$stmt = $pdo->prepare("SELECT * FROM account WHERE username = ?");
$stmt->execute([$owner]);
$p = $stmt->fetch();
include 'menu.php';
?>
<div class="row justify-content-center">
    <div class="col-md-8 card p-5 text-center">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($p['fullname']) ?>&size=150" class="rounded-circle mx-auto border mb-3">
        <h2><?= htmlspecialchars($p['fullname']) ?></h2>
        <p class="text-muted">Bio: <?= nl2br(htmlspecialchars($p['description'] ?? 'Chưa có thông tin')) ?></p>
    </div>
</div>