<?php
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: signin.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("UPDATE account SET description = ? WHERE id = ?");
    $stmt->execute([$_POST['description'], $_SESSION['user_id']]);
}

$stmt = $pdo->prepare("SELECT description FROM account WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$desc = $stmt->fetchColumn();
include 'menu.php';
?>
<div class="row justify-content-center">
    <div class="col-md-6 card p-4">
        <h4>Chỉnh sửa giới thiệu</h4>
        <form method="post">
            <textarea name="description" class="form-control mb-3" rows="5"><?= htmlspecialchars($desc) ?></textarea>
            <button type="submit" class="btn btn-success">Lưu thay đổi</button>
        </form>
    </div>
</div>