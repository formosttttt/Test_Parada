<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Login นักศึกษา</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #74ebd5, #9face6);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .box {
            width: 320px;
            background: #fff;
            padding: 30px 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo {
            width: 100px;
            margin-bottom: 15px;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 12px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
            box-sizing: border-box; 
        }

        input:focus {
            outline: none;
            border-color: #6c63ff;
            box-shadow: 0 0 5px rgba(108,99,255,0.4);
        }

        button {
            width: 100%;
            padding: 12px;
            background: #6c63ff;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #574fd6;
        }

        .footer {
            margin-top: 15px;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>

<div class="box">

    <!-- 🔽 โลโก้ (ลิงก์รูป) -->
    <img src="https://cmsfu17.himsanam.com/wp-content/uploads/2025/06/payaptechno.png" class="logo" alt="Logo">

    <h2>เข้าสู่ระบบนักศึกษา</h2>

    <form action="check_login.php" method="post">
        <input type="text" name="student_id" placeholder="รหัสนักศึกษา" required>
        <button type="submit">เข้าสู่ระบบ</button>
    </form>

    <div class="footer">
        ระบบข้อมูลนักศึกษา
    </div>

</div>

</body>
</html>
