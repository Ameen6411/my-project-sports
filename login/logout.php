<?php
session_start();

// ลบตัวแปร session ทั้งหมด
$_SESSION = [];

// ทำลาย session
session_destroy();

// ป้องกันการแคชหน้าเดิม
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// ส่งกลับไปหน้า login
header("Location: ../login/login.php");
exit();
