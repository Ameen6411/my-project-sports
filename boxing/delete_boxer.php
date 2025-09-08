<?php
// Include the database connection file
require_once __DIR__ . '/../connect/connect.php';

// ตรวจสอบว่ามีค่าเลขบัตรประชาชนถูกส่งมาหรือไม่
if (isset($_GET['id_card']) && is_numeric($_GET['id_card'])) {
    $idCard = $_GET['id_card'];

    try {
        // เริ่มต้น transaction เพื่อให้การลบข้อมูลทั้งหมดเสร็จสมบูรณ์หรือล้มเหลวไปพร้อมกัน
        $pdo->beginTransaction();

        // ลบข้อมูลจากตาราง `inbodys`
        $stmt_inbodys = $pdo->prepare("DELETE FROM inbodys WHERE identification_card_number = ?");
        $stmt_inbodys->execute([$idCard]);

        // ลบข้อมูลจากตาราง `family`
        $stmt_family = $pdo->prepare("DELETE FROM family WHERE identification_card_number_to_family = ?");
        $stmt_family->execute([$idCard]);

        // ลบข้อมูลจากตาราง `sports_boxing`
        $stmt_boxing = $pdo->prepare("DELETE FROM sports_boxing WHERE identification_card_number = ?");
        $stmt_boxing->execute([$idCard]);

        // หากทุกอย่างสำเร็จ ให้ commit transaction
        $pdo->commit();

        // แสดงข้อความสำเร็จและเปลี่ยนเส้นทางกลับไปที่หน้าหลัก
        echo "<script>alert('ลบข้อมูลสำเร็จแล้ว'); window.location.href = 'boxing.php';</script>";

    } catch (Exception $e) {
        // หากมีข้อผิดพลาด ให้ rollback เพื่อยกเลิกการเปลี่ยนแปลงทั้งหมด
        $pdo->rollBack();
        echo "<script>alert('เกิดข้อผิดพลาดในการลบข้อมูล: " . $e->getMessage() . "'); window.location.href = 'boxing.php';</script>";
    }
} else {
    // ถ้าไม่มี ID ให้แสดงข้อความแจ้งเตือน
    echo "<script>alert('ไม่พบเลขบัตรประชาชนที่ต้องการลบ'); window.location.href = 'boxing.php';</script>";
}
?>