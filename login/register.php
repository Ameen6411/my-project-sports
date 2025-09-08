<?php
require_once __DIR__ . '/../connect/connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = ($_POST['role'] === 'useradmin') ? 2 : 1;
    
    // ตรวจสอบว่ามีข้อมูลซ้ำกันหรือไม่
    $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM add_users WHERE email = ? OR phone = ?");
    $stmt_check->execute([$email, $phone]);
    $count = $stmt_check->fetchColumn();

    if ($count > 0) {
        echo "<script>alert('อีเมลหรือเบอร์โทรศัพท์นี้ถูกใช้แล้ว กรุณาใช้ข้อมูลอื่น');</script>";
    } else {
        // หากไม่มีข้อมูลซ้ำ ให้เพิ่มข้อมูลลงในฐานข้อมูล
        $stmt_insert = $pdo->prepare("INSERT INTO add_users (fullname, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
        try {
            $stmt_insert->execute([$fullname, $email, $phone, $password, $role]);
            echo "<script>alert('สมัครสมาชิกสำเร็จ'); window.location='login.php';</script>";
        } catch (PDOException $e) {
            echo "<script>alert('เกิดข้อผิดพลาด: {$e->getMessage()}');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>สมัครสมาชิก - ป. คนชายเลน</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../css/login/style.css">
" />
</head>
<body>
  <div class="d-flex panel">
    <div class="content col-md-6 col-12">
      <h1 class="fw-bold mb-4" style="text-shadow: 2px 2px 4px #00000033;">ป. ฅนชายเลน</h1>
      <div class="login-box">
        <div class="login-title">สมัครสมาชิก</div>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">คำนำหน้าชื่อ-สกุล</label>
            <input type="text" class="form-control" name="fullname" placeholder="กรอกคำนำหน้าชื่อ-สกุล" required />
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" placeholder="กรอก email" required />
          </div>
          <div class="mb-3">
            <label class="form-label">เบอร์โทรศัพท์</label>
            <input type="text" class="form-control" name="phone" placeholder="กรอกเบอร์โทรศัพท์" required />
          </div>
          <div class="mb-3">
            <label class="form-label">รหัสผ่าน</label>
            <input type="password" class="form-control" name="password" placeholder="กรอกรหัสผ่าน" required />
          </div>
          <div class="mb-3">
            <label class="form-label">ประเภทผู้ใช้</label>
            <select name="role" class="form-select">
              <option value="users">Users</option>
              <option value="useradmin">User Admin</option>
            </select>
          </div>
          <div class="mb-4">
            <input type="checkbox" id="terms" name="terms" required />
            <label for="terms">ยอมรับข้อกำหนดและเงื่อนไข</label>
          </div>
          <div class="d-grid">
            <button type="submit" class="btn btn-red">สมัครสมาชิก</button>
          </div>
          <div class="small-link">
            มีบัญชีแล้วหรือยัง? <a href="login.php">เข้าสู่ระบบ</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
