<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>ลงทะเบียนสมาชิก</title>
  <!-- ลิงก์ Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-lg rounded-4">
          <div class="card-body p-4">
            <h3 class="text-center mb-4">📝 ลงทะเบียนสมาชิก</h3>

            <form action="register_save.php" method="POST">
              
              <!-- Username -->
              <div class="mb-3">
                <label for="username" class="form-label">ชื่อผู้ใช้ (Username)</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="กรอกชื่อผู้ใช้" required>
              </div>

              <!-- Email -->
              <div class="mb-3">
                <label for="email" class="form-label">อีเมล (Email)</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="example@mail.com" required>
              </div>

              <!-- Full Name -->
              <div class="mb-3">
                <label for="fullname" class="form-label">ชื่อ-นามสกุล (Full Name)</label>
                <input type="text" class="form-control" id="fullname" name="full_name" placeholder="กรอกชื่อ-นามสกุล" required>
              </div>

              <!-- Password -->
              <div class="mb-3">
                <label for="password" class="form-label">รหัสผ่าน (Password)</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="กรอกรหัสผ่าน" required>
              </div>

              <!-- Confirm Password -->
              <div class="mb-3">
                <label for="confirm_password" class="form-label">ยืนยันรหัสผ่าน (Confirm Password)</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="กรอกยืนยันรหัสผ่าน" required>
              </div>

              <div class="d-grid">
                <button type="submit" class="btn btn-success btn-lg">สมัครสมาชิก</button>
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ลิงก์ Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
