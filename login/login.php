<?php
session_start();
require_once __DIR__ . '/../connect/connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $phone    = trim($_POST['phone']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM add_users WHERE phone = ?");
    $stmt->execute([$phone]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // เก็บข้อมูล session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['role'] = $user['role'];

        // ตรวจสอบ role เพื่อเปลี่ยนหน้า
        if ($user['role'] == 1) {
            header("Location: ../index/index.php");
        } elseif ($user['role'] == 2) {
            header("Location: ../index/index_admin.php");
        } elseif ($user['role'] == 3) {
            header("Location: ../index/index_supperadmin.php");
        }
        exit;
    } else {
        $error = "เบอร์โทรศัพท์หรือรหัสผ่านไม่ถูกต้อง";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - ป. คนชายเลน</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../css/login/style.css" />
</head>
<body>
  <div class="d-flex panel">
    <div class="content col-md-6 col-12">
      <h1 class="fw-bold mb-4" style="text-shadow: 2px 2px 4px #00000033;">ป. ฅนชายเลน</h1>
      <div class="login-box">
        <div class="login-title">เข้าสู่ระบบ</div>
        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">เบอร์โทรศัพท์</label>
            <input type="text" class="form-control" name="phone" placeholder="กรอกเบอร์โทรศัพท์" required />
          </div>
          <div class="mb-4">
            <label class="form-label">รหัสผ่าน</label>
            <input type="password" class="form-control" name="password" placeholder="กรอกรหัสผ่าน" required />
          </div>
          <div class="d-grid">
            <button type="submit" class="btn btn-red">เข้าสู่ระบบ</button>
          </div>
          <div class="small-link">
            ไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
