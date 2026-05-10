<?php
require_once 'db.php';
if (isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM account WHERE username = ?");
    $stmt->execute([$_POST['username']]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: index.php"); exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background: #f0f2f5; display: flex; align-items: center; min-height: 100vh; }</style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4 text-center mb-4">
            <h1 class="text-primary fw-bold display-5">SocialNet</h1>
            <p class="text-muted">Connect with the HUST community.</p>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-4 card p-4 border-0 shadow">
            <?php if(isset($error)) echo "<div class='alert alert-danger py-2 small'>$error</div>"; ?>
            <form method="post">
                <input type="text" name="username" class="form-control mb-3 p-3" placeholder="Username" required>
                <input type="password" name="password" class="form-control mb-3 p-3" placeholder="Password" required>
                <button type="submit" class="btn btn-primary w-100 p-2 fw-bold fs-5">Log In</button>
            </form>
            <hr>
            <div class="text-center small text-muted">Authorized access only.</div>
        </div>
    </div>
</div>
</body>
</html>