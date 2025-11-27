<?php
session_start();
include 'connect.php';

$username = $_POST['username'];
$password = $_POST['password'];

// SQL แบบ Prepared statement
$stmt = $con->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $row = $result->fetch_assoc();

    // ตรวจสอบรหัสผ่าน
    if (password_verify($password, $row['password'])) {

        // สร้าง Session
        $_SESSION['mem_id']   = $row['id'];
        $_SESSION['fullname'] = $row['full_name'];
        $_SESSION['email']    = $row['email'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['position'] = $row['position'];   // << ต้องมีอันนี้!

        // ส่งตามสิทธิ์ในฐานข้อมูล
        if ($row['position'] === 'admin') {
            echo "<script>window.location='admin/member.php';</script>";
        } else {
            echo "<script>window.location='profile.php';</script>";
        }
        exit();

    } else {
        echo "<script>alert('รหัสผ่านไม่ถูกต้อง'); window.history.back();</script>";
    }

} else {
    echo "<script>alert('ไม่พบบัญชีผู้ใช้นี้'); window.history.back();</script>";
}

$stmt->close();
$con->close();
?>
