<?php
// เชื่อมต่อฐานข้อมูล
include 'connect.php';

// รับค่าจากฟอร์ม
$username         = $_POST['username'];
$email            = $_POST['email'];
$full_name        = $_POST['full_name'];
$password         = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// ตรวจสอบว่ากรอกครบหรือไม่
if (empty($username) || empty($email) || empty($full_name) || empty($password) || empty($confirm_password)) {
    echo "<h3 style='color:red;'>❌ กรุณากรอกข้อมูลให้ครบทุกช่อง</h3>";
}
// ตรวจสอบว่ารหัสผ่านตรงกันหรือไม่
else if ($password != $confirm_password) {
    echo "<h3 style='color:red;'>❌ รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน</h3>";
}
// ถ้าข้อมูลถูกต้องทั้งหมด
else {
    // เข้ารหัสรหัสผ่าน (เพื่อความปลอดภัย)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // คำสั่ง SQL เพิ่มข้อมูลลงฐานข้อมูล
    $sql = "INSERT INTO users (username, email, full_name, password)
            VALUES ('$username', '$email', '$full_name', '$hashed_password')";

    // ตรวจสอบการเพิ่มข้อมูล
    if (mysqli_query($con, $sql)) {
        echo "<h3 style='color:green;'>✅ สมัครสมาชิกสำเร็จ!</h3>";
        echo "<p>ชื่อผู้ใช้: $username</p>";
        echo "<p>อีเมล: $email</p>";
        echo "<p>ชื่อเต็ม: $full_name</p>";
    } else {
        echo "<h3 style='color:red;'>❌ เกิดข้อผิดพลาด: " . mysqli_error($con) . "</h3>";
    }
}

// ปิดการเชื่อมต่อฐานข้อมูล
mysqli_close($con);
?>

<!-- ปุ่มย้อนกลับไปหน้าเข้าสู่ระบบ -->
<div style="margin-top: 20px;">
    <a href="login.php">
        <button style="padding:10px 20px; background-color:#007bff; color:white; border:none; border-radius:5px; cursor:pointer;">
            🔙 กลับไปหน้าเข้าสู่ระบบ
        </button>
    </a>
</div>
