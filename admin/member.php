<?php
session_start();
if ($_SESSION['position'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
include '../connect.php';
?>

<?php include 'navbar.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<body class="bg-light">

<div class="container mt-4">

    <div class="d-flex justify-content-between">
        <h3>👥 จัดการสมาชิกทั้งหมด</h3>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">➕ เพิ่มสมาชิก</button>
    </div>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>ชื่อเต็ม</th>
                <th>Email</th>
                <th>Username</th>
                <th>ตำแหน่ง</th>
                <th>จัดการ</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($con, "SELECT * FROM users");
            while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['full_name']; ?></td>
                    <td><?= $row['email']; ?></td>
                    <td><?= $row['username']; ?></td>
                    <td><?= $row['position']; ?></td>
                    <td>

                        <!-- ปุ่มแก้ไข -->
                        <button class="btn btn-warning btn-sm editBtn"
                            data-id="<?= $row['id']; ?>"
                            data-fullname="<?= $row['full_name']; ?>"
                            data-email="<?= $row['email']; ?>"
                            data-username="<?= $row['username']; ?>"
                            data-position="<?= $row['position']; ?>"
                            data-bs-toggle="modal"
                            data-bs-target="#editModal">
                            ✏️ แก้ไข
                        </button>

                        <!-- ปุ่มลบ -->
                        <button class="btn btn-danger btn-sm deleteBtn"
                            data-id="<?= $row['id']; ?>">
                            🗑 ลบ
                        </button>

                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- ----------------------------------------------------------- -->
<!-- 🔵 Modal เพิ่มสมาชิก -->
<!-- ----------------------------------------------------------- -->

<div class="modal fade" id="addModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST" action="members.php">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">➕ เพิ่มสมาชิกใหม่</h5>
        </div>

        <div class="modal-body">

          <input type="hidden" name="action" value="add">

          <div class="mb-3">
            <label>ชื่อเต็ม</label>
            <input type="text" name="full_name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>ตำแหน่ง</label>
            <select name="position" class="form-select">
              <option value="user">User</option>
              <option value="admin">Admin</option>
            </select>
          </div>

        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
          <button class="btn btn-success">บันทึก</button>
        </div>

      </form>
    </div>
  </div>
</div>


<!-- ----------------------------------------------------------- -->
<!-- 🟠 Modal แก้ไขสมาชิก -->
<!-- ----------------------------------------------------------- -->

<div class="modal fade" id="editModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST" action="members.php">
        <div class="modal-header bg-warning">
          <h5 class="modal-title">✏️ แก้ไขข้อมูลสมาชิก</h5>
        </div>

        <div class="modal-body">

          <input type="hidden" name="action" value="edit">
          <input type="hidden" id="edit_id" name="id">

          <div class="mb-3">
            <label>ชื่อเต็ม</label>
            <input type="text" id="edit_fullname" name="full_name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Email</label>
            <input type="email" id="edit_email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Username</label>
            <input type="text" id="edit_username" name="username" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>ตำแหน่ง</label>
            <select id="edit_position" name="position" class="form-select">
              <option value="user">User</option>
              <option value="a
