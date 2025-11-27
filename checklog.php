<?php
include_once 'connect.php';
$username = $_POST['username'];
$password = $_POST['password'];
/*echo "<h3>ข้อมูลที่รับมาจากฟอร์ม</h3>";
echo "username = ".$username. "<br>";
echo "password = ".$password. "<br>";
echo "<hr>";*/
$sql = "SELECT * FROM users where username='$username' and password='$password'    ";
$result = mysqli_query($con, $sql);
$row=mysqli_fetch_assoc($result);    
$num=mysqli_num_rows($result);
if($num == 1){
    echo "<script>alert('✅ login สำเร็จ')</script>";
} else {
    echo "<script>alert('⚠️ username หรือ password ผิดพลาด');window.history.back();</script>";
}
?>