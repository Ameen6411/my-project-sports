<?php
session_start();
include '../connect/connect.php'; // เชื่อมต่อฐานข้อมูล

// ถ้าไม่มี session user_id ให้เด้งไป login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ดึงข้อมูลผู้ใช้
$stmt = $pdo->prepare("SELECT fullname, avatar FROM add_users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);


// ถ้าค่า avatar เป็นค่าว่าง
// if (empty($user['avatar'])) {
//     $avatar = '../components/img/Profile00.png';
// } else {
//     // ถ้า avatar ไม่มีเครื่องหมาย / แสดงว่าเป็นแค่ชื่อไฟล์ ให้ต่อ path ให้ครบ
//     if (strpos($user['avatar'], '/') === false) {
//         $avatar = '../components/img' . $user['avatar'];
//     } else {
//         $avatar = $user['avatar']; // ใช้ path เดิม
//     }
// }

// ถ้าไม่มีรูป ให้ใช้ภาพ Profile00.png
$avatar = (!empty($user['avatar'])) ? $user['avatar'] : '../components/img/profile01.jpg';
$fullname = $user['fullname'] ?? 'ไม่ทราบชื่อ';
?>
<link rel="stylesheet" href="../css/page/layout.css" />

<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasMenu">
  <div class="sidebar">
    <div class="sidebar-header">
      <h4 class="mb-0">ป. ฅนชายเลน</h4>
    </div>
    <hr class="bg-light" />
    <ul class="nav flex-column">
      <li class="nav-item">
        <div class="text-category-title">General</div>
      </li>
      <li>
        <a class="nav-link active" href="../index/index.php">
          <i class="fas fa-th-large"></i> Dashboard
        </a>
      </li>
      <li>
        <div class="text-category-title">Manegemant</div>
      </li>
      <li>
        <a class="nav-link" href="../boxing/boxing.php">
          <i class="fas fa-users"></i> นักกีฬา
        </a>
      </li>
      <li>
        <div class="text-category-title">Settings</div>
      </li>
      <li>
        <a class="nav-link" href="../user/permissions.php">
          <i class="fas fa-bell"></i> สิทธิ์การเข้าถึง
        </a>
      </li>
      <li>
        <a class="nav-link" href="../account/account.php">
          <i class="fas fa-user-circle"></i> Account
        </a>
      </li>
      <li>
        <a class="nav-link" href="../user/user.php">
          <i class="fas fa-users"></i> Users
        </a>
      </li>
    </ul>
    <div class="mt-auto">
      <ul class="nav">
        <li class="nav-item">
          <a class="nav-link" href="../login/logout.php">
            <i class="fas fa-sign-out-alt"></i> Log Out
          </a>
        </li>
      </ul>
    </div>
  </div>
</div>

<nav class="navbar-top">
  <button
    class="navbar-toggler d-flex d-md-none"
    type="button"
    data-bs-toggle="offcanvas"
    data-bs-target="#offcanvasMenu"
    aria-controls="offcanvasMenu"
  >
    <i class="fas fa-bars"></i>
  </button>
  <div class="user-profile">
    <span><?php echo htmlspecialchars($fullname); ?><br /><small>Silver Member</small></span>
    <img src="<?php echo $avatar; ?>" alt="User Avatar" />
  </div>
</nav>
