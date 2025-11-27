<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "kasira";
$con = mysqli_connect(hostname: $host, username: $user,password: $pass, database: $db);

if (mysqli_connect_errno()) {
    echo "Fail to connect to Mysql: " . mysqli_connect_error();
exit();
}
?>