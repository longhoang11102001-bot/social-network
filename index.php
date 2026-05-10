<?php
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: signin.php"); exit; }

$search = $_GET['search'] ?? '';
if ($search) {
    $stmt = $pdo->prepare("SELECT username, fullname FROM account WHERE username LIKE ? OR fullname LIKE ?");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT username, fullname FROM account");
}
$users = $stmt->fetchAll();

$meStmt = $pdo->prepare("SELECT * FROM account WHERE id = ?");
$meStmt->execute([$_SESSION['user_id']]);
$me = $meStmt->fetch();

include 'menu.php';
?>
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card p-4 text-center">
            <img src="https://ui-avatars.com/api/?name=<?=urlencode($me['fullname'])?>&background=E7F3FF&color=1877f2&size=120" class="rounded-circle mx-auto mb-3 border">
            <h4 class="mb-1"><?= htmlspecialchars($me['fullname']) ?></h4>
            <p class="text-muted mb-3">@<?= htmlspecialchars($me['username']) ?></p>
            <div class="badge bg-primary-subtle text-primary p-2 border border-primary-subtle">Member #<?= $me['id'] ?></div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card p-3 mb-3 border-0 shadow-sm">
            <form class="d-flex" method="GET">
                <input class="form-control me-2" type="search" name="search" placeholder="Search for users..." value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-primary px-4" type="submit">Search</button>
            </form>
        </div>
        <div class="card p-3">
            <h6 class="text-secondary fw-bold mb-3">Global Directory (<?= count($users) ?> members)</h6>
            <div class="list-group list-group-flush">
                <?php foreach($users as $user): ?>
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <div class="d-flex align-items-center">
                        <img src="https://ui-avatars.com/api/?name=<?=urlencode($user['username'])?>&size=40" class="rounded-circle me-3">
                        <div>
                            <div class="fw-bold"><?= htmlspecialchars($user['fullname']) ?></div>
                            <div class="small text-muted">@<?= htmlspecialchars($user['username']) ?></div>
                        </div>
                    </div>
                    <a href="profile.php?owner=<?= urlencode($user['username']) ?>" class="btn btn-sm btn-outline-primary px-3 rounded-pill">Profile</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>