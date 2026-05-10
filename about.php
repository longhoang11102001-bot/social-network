<?php
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: signin.php"); exit; }
include 'menu.php';
?>
<div class="card p-4 text-center">
    <h3>Thông tin sinh viên</h3>
    <hr>
    <p>Họ tên: <strong>Le Hoang Long</strong></p>
    <p>MSSV: <strong>2021xxxx</strong></p>
    <p>Trường: <strong>Đại học Bách Khoa Hà Nội</strong></p>
</div>