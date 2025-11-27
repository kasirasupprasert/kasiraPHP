<?php
session_start();
if (!isset($_SESSION['mem_id'])) {
    header("Location: login.php");
    exit();
}
include 'connect.php';
$full_name = $_SESSION['fullname'];
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>โปรไฟล์ของฉัน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">🌟 MyProfile</a>
    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav">
        <li class="nav-item">
          <span class="navbar-text text-white me-3">
            👤 <?php echo htmlspecialchars($full_name); ?>
          </span>
        </li>
        <li class="nav-item">
          <a href="logout.php" class="btn btn-outline-light btn-sm">ออกจากระบบ</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Content -->
<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h3 class="text-center mb-4">ข้อมูลโปรไฟล์</h3>
        <p><strong>ชื่อผู้ใช้:</strong> <?php echo htmlspecialchars($username); ?></p>
        <p><strong>ชื่อเต็ม:</strong> <?php echo htmlspecialchars($full_name); ?></p>
        <p class="text-muted">ยินดีต้อนรับเข้าสู่ระบบ 🎉</p>
    </div>
</div>

</body>
</html>
