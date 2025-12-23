<?php
session_start();
if (!isset($_SESSION['student'])) {
    header("Location: login.php");
    exit;
}
$data = $_SESSION['student'];
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อมูลนักศึกษา</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(135deg, #74ebd5, #9face6);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            width: 420px;
            background: #fff;
            padding: 30px 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
            animation: fadeIn 0.8s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        img {
            width: 160px;
            height: 160px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 20px;
            border: 4px solid #6c63ff;
            box-shadow: 0 0 10px rgba(108, 99, 255, 0.5);
        }
        h2 {
            margin-bottom: 10px;
            color: #333;
        }
        p {
            font-size: 16px;
            color: #555;
            margin: 6px 0;
        }
        a {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 30px;
            background: #6c63ff;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s;
        }
        a:hover {
            background: #574fd6;
        }
    </style>
</head>
<body>

<div class="card">
    <img src="https://scontent.fbkk29-7.fna.fbcdn.net/v/t1.15752-9/576561957_1506293737086388_3677087895395141375_n.jpg?_nc_cat=108&ccb=1-7&_nc_sid=9f807c&_nc_eui2=AeGUvt8gwDydMGLVMKdtfSOARcgxB46Kb4xFyDEHjopvjM0sTCIhlOJggl0Dz_HxSO-HpIenRk2idL4HBq8ffwmv&_nc_ohc=4MvLmNboTy0Q7kNvwEJW7hO&_nc_oc=AdkRnEFOYDr3_rtYPQ9JkC1M3UQxDRQpA6VYw1TX_QyeGbYtjs3_hzMjLDh0AuPUAvA&_nc_zt=23&_nc_ht=scontent.fbkk29-7.fna&oh=03_Q7cD4AHFJj-LGXlWIxbLDv4xQdItistjDY6Ubfre3xQ_0LmYfA&oe=6971A6A8" alt="รูปนักศึกษา">
    <h2><?php echo htmlspecialchars($data['fullname']); ?></h2>
    <p>รหัสนักศึกษา: <?php echo htmlspecialchars($data['student_id']); ?></p>
    <p>สาขา: <?php echo htmlspecialchars($data['major']); ?></p>
    <p>วิทยาลัย: <?php echo htmlspecialchars($data['college']); ?></p>
    <a href="logout.php">ออกจากระบบ</a>
</div>

</body>
</html>
