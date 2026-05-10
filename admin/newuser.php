<?php 
require_once '../db.php'; 
$msg = ""; $status = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = trim($_POST['username']);
    
    $check = $pdo->prepare("SELECT COUNT(*) FROM account WHERE username = ?");
    $check->execute([$user]);
    
    if ($check->fetchColumn() > 0) {
        $msg = "Error: Username '$user' already exists!"; $status = "danger";
    } else {
        $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO account (username, fullname, password) VALUES (?, ?, ?)");
        $stmt->execute([$user, $_POST['fullname'], $hash]);
        $msg = "Success: User created successfully!"; $status = "success";
    }
}
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5 card p-4">
            <h4 class="text-center mb-4">Admin: Create User</h4>
            <?php if($msg): ?>
                <div class="alert alert-<?= $status ?>"><?= $msg ?></div>
            <?php endif; ?>
            <form method="post">
                <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
                <input type="text" name="fullname" class="form-control mb-3" placeholder="Full Name" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                <button type="submit" class="btn btn-primary w-100">Save User</button>
            </form>
            <a href="../index.php" class="d-block text-center mt-3 text-decoration-none small text-muted">Return Home</a>
        </div>
    </div>
</div>