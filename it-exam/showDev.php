<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include "connect.php";
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ข้อมูลอุปกรณ์</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    min-height: 100vh;
    padding: 40px 20px;
}

.container {
    background: #fff;
    padding: 30px 25px;
    border-radius: 20px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    max-width: 1000px;
    margin: auto;
}

h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
}

p {
    font-size: 16px;
    margin-bottom: 20px;
}

.btn {
    padding: 8px 14px;
    border-radius: 12px;
    text-decoration: none;
    color: white;
    font-weight: bold;
    transition: 0.3s;
    margin-right: 5px;
}

.btn.add {
    background: linear-gradient(135deg, #4facfe, #00c6ff);
}

.btn.add:hover {
    transform: scale(1.05);
}

.btn.edit {
    background: linear-gradient(135deg, #ffb347, #ffcc33);
}

.btn.edit:hover {
    transform: scale(1.05);
}

.btn.delete {
    background: linear-gradient(135deg, #ff5f6d, #ffc371);
}

.btn.delete:hover {
    transform: scale(1.05);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

table th, table td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

table th {
    background: #4facfe;
    color: white;
    border-radius: 10px;
}

table tr:hover {
    background-color: rgba(79,172,254,0.1);
}
</style>
</head>
<body>
<div class="container">
  <h2>ข้อมูลอุปกรณ์</h2>
  <p>ยินดีต้อนรับ, <?php echo $_SESSION['username']; ?> 
     | <a class="btn delete" href="logout.php">ออกจากระบบ</a></p>
  <a class="btn add" href="formDev.php">➕ เพิ่มข้อมูลใหม่</a>
  <table>
    <tr>
      <th>ลำดับที่</th>
      <th>ชื่ออุปกรณ์</th>
      <th>ราคาอุปกรณ์</th>
      <th>จำนวน</th>
      <th>สถานที่เก็บอุปกรณ์</th>
      <th>การจัดการ</th>
    </tr>
    <?php
    $sql = "SELECT * FROM device";
    $result = mysqli_query($con, $sql);
    $i=1;
    while($row = mysqli_fetch_array($result)) {
    ?>
    <tr>
      <td><?php echo $i; ?></td>
      <td><?php echo $row['dev_name']; ?></td>
      <td><?php echo $row['price']; ?></td>
      <td><?php echo $row['amount']; ?></td>
      <td><?php echo $row['location']; ?></td>
      <td>
        <a class="btn edit" href="editDev.php?dev_id=<?php echo $row['dev_id']; ?>">แก้ไข</a>
        <a class="btn delete" href="delDev.php?dev_id=<?php echo $row['dev_id']; ?>">ลบ</a>
      </td>
    </tr>
    <?php $i++; } ?>
  </table>
</div>
</body>
</html>
