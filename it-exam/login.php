<?php
session_start();
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM user WHERE username='$username' AND password='$password'";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['username'] = $username;
        header("Location: showDev.php");
        exit();
    } else {
        $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง!";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>เข้าสู่ระบบ</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <style>
    @font-face {
      font-family: 'MN Taohuai';
      src: url('เต้าฮวย/MN Taohuai Italic.ttf') format('truetype');
    }

    body {
    font-family: 'MN Taohuai', sans-serif;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-card {
    background-color: #fff;
    padding: 40px 50px;
    border-radius: 20px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    width: 100%;
    max-width: 500px;
    text-align: center;
}

.login-card h2 {
    margin-bottom: 30px;
    font-size: 28px;
    color: #333;
}

.input-group {
    text-align: left;
    margin-bottom: 20px;
}

.input-group label {
    font-weight: bold;
    font-size: 15px;
    color: #444;
    margin-bottom: 6px;
    display: block;
}

.input-group i {
    margin-right: 6px;
    color: #4facfe;
}

input.form-control {
    width: 100%;
    padding: 14px;
    font-size: 16px;
    border-radius: 12px;
    border: 1px solid #ccc;
    transition: all 0.3s;
}

input.form-control:focus {
    border-color: #4facfe;
    box-shadow: 0 0 10px rgba(79,172,254,0.4);
    outline: none;
}

.btn-primary {
    width: 100%;
    padding: 16px;
    font-size: 18px;
    border-radius: 12px;
    background: linear-gradient(135deg, #4facfe, #00c6ff);
    border: none;
    font-weight: bold;
    transition: 0.3s;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #00c6ff, #4facfe);
    transform: scale(1.03);
}
</style>
</head>
<body>
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="login-card text-center mb-12">
        <i class="bi bi-person-circle"></i>
        <h2 class="mb-6">เข้าสู่ระบบ</h2>

        <?php if (!empty($error)) echo "<p class='text-danger'>$error</p>"; ?>

        <form method="post" class="login-form">
            <div class="mb-6 text-start">
                <label class="form-label"><i class="fas fa-user"></i> ชื่อผู้ใช้</label>
                <input type="text" name="username" class="form-control" placeholder="กรอกชื่อผู้ใช้" required>
            </div>

            <div class="mb-6 text-start">
                <label class="form-label"><i class="fas fa-lock"></i> รหัสผ่าน</label>
                <input type="password" name="password" class="form-control" placeholder="กรอกรหัสผ่าน" required>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100">🚀 เข้าสู่ระบบ</button>
        </form>
    </div>
</div>
</body>

</html>
