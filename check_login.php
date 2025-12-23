<?php
session_start();
include 'db.php';

$student_id = $_POST['student_id'];

$sql = "SELECT * FROM students WHERE student_id='$student_id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
    $_SESSION['student'] = $row;
    header("Location: profile.php");
} else {
    echo "ไม่พบรหัสนักศึกษา <a href='login.php'>กลับ</a>";
}
?>
