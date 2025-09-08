<?php
require_once __DIR__ . '/../connect/connect.php';
include '../bodybar/navbar.php';

// Initialize variables
$message_boxing = '';
$data_boxing = [];
$message_family = '';
$data_family = [];
$siblings_data = [];
$id_to_edit = ''; // Added to handle the main ID for the sidebar links
$identification_card_number = ''; // เพิ่มตัวแปรนี้
$profile_image = ''; // เพิ่มตัวแปรสำหรับชื่อไฟล์รูปภาพ

// --- Handle sports_boxing form submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'sports_boxing') {
    try {
        $fields = [
            'image',
            'nickname',
            'nickname_th',
            'status',
            'prefix_th',
            'prefix_en',
            'fname_th',
            'lname_th',
            'fname_en',
            'lname_en',
            'nickname_en',
            'phone',
            'identification_card_number',
            'nationality',
            'ethnicity',
            'religion',
            'birthday_th',
            'birth_hospital',
            'birth_group',
            'birth_district',
            'birth_province',
            'blood_group',
            'congenital_disease',
            'lnjury_history',
            'drug_allergy',
            'home_number',
            'group',
            'province',
            'district',
            'subdistrict',
            'alley',
            'road',
            'zipcode',
            'current_home_number',
            'current_group',
            'current_province',
            'current_district',
            'current_subdistrict',
            'current_alley',
            'current_road',
            'current_zipcode',
            'education_status',
            'current_educational_level',
            'current_educational_institution',
            'current_elementary_school',
            'current_elementary_gpa',
            'current_middle_school',
            'current_middle_school_gpa',
            'current_high_school',
            'current_study_high_school_plan',
            'current_high_school_gpa',
            'graduated_level',
            'end_educational',
            'graduated_year',
            'graduated_gpa',
            'elementary_school',
            'elementary_gpa',
            'middle_school',
            'middle_school_gpa',
            'high_school',
            'study_high_school_plan',
            'high_school_gpa',
            'bachelor_gpa',
            'talent'
        ];
        $form_data = [];
        foreach ($fields as $field) {
            $form_data[$field] = $_POST[$field] ?? null;
        }
        $id = $_POST['id'] ?? null;
        if ($id) {
            $set_clause = implode(', ', array_map(fn($field) => "`$field` = :$field", $fields));
            $sql = "UPDATE sports_boxing SET $set_clause, `updated_at` = NOW() WHERE `id` = :id";
            $stmt = $pdo->prepare($sql);
            $form_data['id'] = $id;
            $stmt->execute($form_data);
            $message_boxing = "ข้อมูลนักมวยอัปเดตเรียบร้อยแล้ว!";
        } else {
            $columns = implode(', ', array_map(fn($field) => "`$field`", $fields));
            $placeholders = implode(', ', array_map(fn($field) => ":$field", $fields));
            $sql = "INSERT INTO sports_boxing ($columns, `created_at`, `updated_at`) VALUES ($placeholders, NOW(), NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($form_data);
            $message_boxing = "ข้อมูลนักมวยถูกบันทึกเรียบร้อยแล้ว!";
            $id = $pdo->lastInsertId();
        }
        echo $id;
        header("Location: " . $_SERVER['PHP_SELF'] . "?id=" . $id);
        exit();
    } catch (Exception $e) {
        $message_boxing = "เกิดข้อผิดพลาดในการบันทึกข้อมูลนักมวย: " . $e->getMessage();
    }
}

// --- Handle family form submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'family') {
    try {
        $fields = [
            'identification_card_number_to_family',
            'prefix_to_family',
            'fname_to_family',
            'lname_to_family'
        ];
        $form_data = [];
        foreach ($fields as $field) {
            $form_data[$field] = $_POST[$field] ?? null;
        }

        $siblings = [];
        if (isset($_POST['siblings']) && is_array($_POST['siblings'])) {
            $siblings = $_POST['siblings'];
        }
        $form_data['siblings_data'] = json_encode($siblings);

        $id = $_POST['id'] ?? null;
        if ($id) {
            $set_clause = implode(', ', array_map(fn($field) => "`$field` = :$field", $fields));
            $sql = "UPDATE sports_boxing SET $set_clause, `updated_at` = NOW() WHERE `id` = :id";
            $stmt = $pdo->prepare($sql);
            $form_data['id'] = $id;
            $stmt->execute($form_data);
            $message_boxing = "ข้อมูลนักมวยอัปเดตเรียบร้อยแล้ว!";
            $identification_card_number = $form_data['identification_card_number']; // เพิ่มบรรทัดนี้
        } else {
            $columns = implode(', ', array_map(fn($field) => "`$field`", $fields));
            $placeholders = implode(', ', array_map(fn($field) => ":$field", $fields));
            $sql = "INSERT INTO sports_boxing ($columns, `created_at`, `updated_at`) VALUES ($placeholders, NOW(), NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($form_data);
            $message_boxing = "ข้อมูลนักมวยถูกบันทึกเรียบร้อยแล้ว!";
            $id = $pdo->lastInsertId();
            $identification_card_number = $form_data['identification_card_number']; // เพิ่มบรรทัดนี้
        }
        header("Location: edit_profile.php?id_card=" . urlencode($identification_card_number)); // แก้ไขการ redirect
        exit();
    } catch (Exception $e) {
        $message_family = "เกิดข้อผิดพลาดในการบันทึกข้อมูลครอบครัว: " . $e->getMessage();
    }
}

// --- Fetch data for the forms ---
$id_boxing_to_edit = $_GET['id'] ?? null;
$identification_card_number = ''; // Initialize the variable here

if ($id_boxing_to_edit) {
    try {
        $sql = "SELECT * FROM sports_boxing WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id_boxing_to_edit]);
        $data_boxing = $stmt->fetch();
        if ($data_boxing) {
            $id_to_edit = $id_boxing_to_edit;
            // Capture the ID card number here
            $identification_card_number = $data_boxing['identification_card_number'];
        } else {
            $message_boxing = "ไม่พบข้อมูลนักมวยสำหรับ ID นี้";
        }
    } catch (Exception $e) {
        $message_boxing = "เกิดข้อผิดพลาดในการดึงข้อมูลนักมวย: " . $e->getMessage();
    }
}

$id_family_to_edit = $_GET['id_family'] ?? null;
if ($id_family_to_edit) {
    try {
        $sql = "SELECT * FROM family WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id_family_to_edit]);
        $data_family = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$data_family) {
            $message_family = "ไม่พบข้อมูลครอบครัวสำหรับ ID นี้";
        }
        $id_to_edit = $id_family_to_edit;
    } catch (Exception $e) {
        $message_family = "เกิดข้อผิดพลาดในการดึงข้อมูลครอบครัว: " . $e->getMessage();
    }
} else {
    try {
        $sql = "SELECT * FROM family ORDER BY id DESC LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $data_family = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        // Handle error if needed
    }
}


// --- Fetch data for the forms ---
// Check for id_card parameter first
$identification_card_number = $_GET['id_card'] ?? null; // เพิ่มบรรทัดนี้

if ($identification_card_number) { // เพิ่มเงื่อนไขนี้
    try {
        $sql = "SELECT * FROM sports_boxing WHERE identification_card_number = :id_card";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id_card' => $identification_card_number]);
        $data_boxing = $stmt->fetch();
        if (!$data_boxing) {
            $message_boxing = "ไม่พบข้อมูลนักมวยสำหรับเลขบัตรประชาชนนี้";
        }
    } catch (Exception $e) {
        $message_boxing = "เกิดข้อผิดพลาดในการดึงข้อมูลนักมวย: " . $e->getMessage();
    }
} else { // เพิ่มเงื่อนไขนี้เพื่อรองรับกรณีที่ไม่มี id_card
    $id_boxing_to_edit = $_GET['id'] ?? null;
    if ($id_boxing_to_edit) {
        try {
            $sql = "SELECT * FROM sports_boxing WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['id' => $id_boxing_to_edit]);
            $data_boxing = $stmt->fetch();
            if ($data_boxing) {
                $id_to_edit = $id_boxing_to_edit;
                $identification_card_number = $data_boxing['identification_card_number']; // เพิ่มบรรทัดนี้
            } else {
                $message_boxing = "ไม่พบข้อมูลนักมวยสำหรับ ID นี้";
            }
        } catch (Exception $e) {
            $message_boxing = "เกิดข้อผิดพลาดในการดึงข้อมูลนักมวย: " . $e->getMessage();
        }
    }
}

// Ensure $data_boxing is an array to prevent errors later
if (!is_array($data_boxing)) {
    $data_boxing = [];
}

// Decode sibling data from JSON for display
if (isset($data_family['siblings_data']) && !empty($data_family['siblings_data'])) {
    $siblings_data = json_decode($data_family['siblings_data'], true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'image_upload') {
    try {
        $id = $_POST['id'] ?? null;
        if (!$id) {
            throw new Exception("ไม่พบ ID ของนักมวย");
        }

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $file_tmp_path = $_FILES['image']['tmp_name'];
            $file_name = $_FILES['image']['name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($file_ext, $allowed_ext)) {
                throw new Exception("ประเภทไฟล์ไม่ถูกต้อง อนุญาตเฉพาะ JPG, JPEG, PNG, GIF");
            }

            // สร้างชื่อไฟล์ที่ไม่ซ้ำกัน
            $new_file_name = uniqid('profile_') . '.' . $file_ext;
            $upload_dir = __DIR__ . '/../components/img/';
            $dest_path = $upload_dir . $new_file_name;

            if (move_uploaded_file($file_tmp_path, $dest_path)) {
                // อัปเดตชื่อไฟล์รูปภาพในฐานข้อมูล
                $sql_update_image = "UPDATE sports_boxing SET `image` = :image_name, `updated_at` = NOW() WHERE `id` = :id";
                $stmt_update_image = $pdo->prepare($sql_update_image);
                $stmt_update_image->execute(['image_name' => $new_file_name, 'id' => $id]);
                
                // Redirect เพื่อแสดงผลลัพธ์ใหม่
                header("Location: " . $_SERVER['PHP_SELF'] . "?id=" . $id);
                exit();
            } else {
                throw new Exception("เกิดข้อผิดพลาดในการย้ายไฟล์");
            }
        } else {
            throw new Exception("เกิดข้อผิดพลาดในการอัปโหลดไฟล์: " . $_FILES['image']['error']);
        }
    } catch (Exception $e) {
        $message_boxing = "เกิดข้อผิดพลาดในการอัปโหลดรูปภาพ: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../css/page/layout.css" />
    <link rel="stylesheet" href="../css/page/profile.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="../jquery.thailand.js/thailand.js"></script>
    <script src="../jquery.thailand.js/check-address.js"></script>
</head>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const currentPageUrl = window.location.href;
        const navLinks = document.querySelectorAll('.sidebar .nav-link');

        navLinks.forEach(link => {
            // ตรวจสอบว่า URL ปัจจุบันมีส่วนหนึ่งของ href ของลิงก์เมนูหรือไม่
            if (currentPageUrl.includes(link.href)) {
                // ถ้าตรงกัน ก็เพิ่ม active class
                navLinks.forEach(item => item.classList.remove('active'));
                link.classList.add('active');
            }
        });

        // เงื่อนไขเพิ่มเติมสำหรับหน้า Profile ที่ไม่มีเมนูของตัวเอง
        if (currentPageUrl.includes('profile.php')) {
            // ลบ active class ออกจากทุกเมนู
            navLinks.forEach(item => item.classList.remove('active'));

            // เลือกเมนู "นักมวย" แล้วเพิ่ม active class ให้
            const boxingMenu = document.querySelector('a[href="../boxing/boxing.php"]');
            if (boxingMenu) {
                boxingMenu.classList.add('active');
            }
        }
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // ดึง URL ปัจจุบัน
        const currentPageUrl = window.location.href;

        // เลือกเมนูย่อยทั้งหมดในหน้าโปรไฟล์
        const profileNavLinks = document.querySelectorAll('.my-nav-link');

        // วนลูปเพื่อลบคลาส active ทั้งหมดออกก่อน
        profileNavLinks.forEach(link => {
            link.classList.remove('active');
        });

        // วนลูปเพื่อตรวจสอบ URL และเพิ่มคลาส active
        profileNavLinks.forEach(link => {
            // ใช้ .split('?')[0] เพื่อตัดส่วน query string ออก
            const linkPath = link.href.split('?')[0];
            const currentPath = currentPageUrl.split('?')[0];

            if (currentPath === linkPath) {
                link.classList.add('active');
            }
        });
    });
</script>

<body>
<div class="modal fade" id="uploadImageModal" tabindex="-1" aria-labelledby="uploadImageModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadImageModalLabel">อัปโหลดรูปโปรไฟล์</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="imageUploadForm" action="" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="form_type" value="image_upload" />
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($data_boxing['id'] ?? ''); ?>" />
                    <div class="mb-3">
                        <label for="imageFile" class="form-label">เลือกไฟล์รูปภาพ</label>
                        <input class="form-control" type="file" id="imageFile" name="image" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-primary">บันทึกรูปภาพ</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <div class="content">
        <div class="card-list-wrapper">
            <div class="row g-3">
                <div class="col-md-3 menu-content text-center mt-6 d-none d-md-block">
                    <div class="d-flex justify-content-center align-items-center">
                        <button type="button" class="btn p-0 d-flex justify-content-center align-items-center" data-bs-toggle="modal" data-bs-target="#uploadImageModal">
    <div class="position-relative profile-container">
        <?php
            $profile_image = !empty($data_boxing['image']) ? '../components/img/' . htmlspecialchars($data_boxing['image']) : '../components/img/boxing1.jpg';
        ?>
        <img id="profile-image-display" src="<?php echo $profile_image; ?>" alt="Profile"
            class="img-fluid rounded-circle w-100 h-100 object-fit-cover" />
        <span class="camera-icon">
            <i class="fa fa-camera fs-5 text-secondary"></i>
        </span>
    </div>
</button>


                    </div>
                    <div id="nickname-display" class="mt-4 fs-3" contenteditable="true">
                        <?php echo htmlspecialchars($data_boxing['nickname'] ?? 'ฉายา'); ?>
                    </div>
                    <div class="d-flex justify-content-center mt-2">
                        <select id="status-select" class="form-select form-select-sm text-secondary w-auto"
                            aria-label="เลือกสถานะ">
                            <option selected>สถานะ</option>
                            <option value="out" <?php echo (isset($data_boxing['status']) && $data_boxing['status'] == 'out') ? 'selected' : ''; ?>>ออกจากค่าย</option>
                            <option value="in" <?php echo (isset($data_boxing['status']) && $data_boxing['status'] == 'in') ? 'selected' : ''; ?>>อยู่ในค่าย</option>
                        </select>
                    </div>
                    <hr />
                    <ul class="nav flex-column text-start ">
                        <li class="nav-item mb-4 mt-3">
                            <a class="my-nav-link d-flex align-items-center gap-2 text-white rounded-2 active"
                                href="edit_profile.php?id_card=<?php echo htmlspecialchars($identification_card_number); ?>">
                                <i class="fas fa-user"></i>
                                <span>Profile</span>
                            </a>
                        </li>
                        <li class="nav-item mb-4">
                            <a class="my-nav-link d-flex align-items-center gap-2 text-white rounded-2"
                                href="edit_family.php?id_card=<?php echo htmlspecialchars($identification_card_number); ?>">
                                <i class="fas fa-users"></i>
                                <span>Family</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="my-nav-link d-flex align-items-center gap-2 text-white rounded-2"
                                href="inbody.php?id_card=<?php echo htmlspecialchars($identification_card_number); ?>">
                                <i class="fas fa-child"></i>
                                <span>InBody</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="d-block d-md-none px-4 mb-3">
                    <select class="form-select bg-secondary text-white" id="tabSelector"
                        onchange="switchTab(this.value)">
                        <option value="#" selected>Profile</option>
                        <option value="#">Family</option>
                        <option value="#">InBody</option>
                    </select>
                </div>

                <script>
                    function switchTab(tabId) {
                        var tabTrigger = new bootstrap.Tab(
                            document.querySelector(`a[href="${tabId}"]`)
                        );
                        tabTrigger.show();
                    }
                </script>

                <div class="col-12 col-md-9">
                    <div class="border border-secondary rounded-4 p-3">
                        <div class="d-flex justify-content-end mt-3">
                            <button class="btn btn-secondary me-2">Edit</button>
                            <button type="submit" form="profileForm" class="btn btn-primary"
                                id="saveButton">Save</button>
                        </div>

                        <?php if (isset($message)): ?>
                            <div class="alert alert-info mt-3" role="alert">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>

                        <div class="form-section">
                            <form id="profileForm" method="POST" action="">
                                <input type="hidden" name="form_type" value="sports_boxing" />
                                <input type="hidden" name="id"
                                    value="<?php echo htmlspecialchars($data_boxing['id'] ?? ''); ?>" />
                                <input type="hidden" name="nickname" id="nickname-input"
                                    value="<?php echo htmlspecialchars($data_boxing['nickname'] ?? ''); ?>" />
                                <input type="hidden" name="status" id="status-input"
                                    value="<?php echo htmlspecialchars($data_boxing['status'] ?? ''); ?>" />


                                <h5 class="section-header" onclick="toggleSection('personal-info')">
                                    <i class="fas fa-id-card"></i> ข้อมูลส่วนตัว
                                </h5>
                                <div id="personal-info" class="section-content">
                                    <hr>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label class="form-label">คำนำหน้าชื่อ(ไทย)</label>
                                            <select type="text" class="form-select" name="prefix_th">
                                                <option value="" disabled selected>เลือก</option>
                                                <option value="ด.ช." <?php echo ($data_boxing['prefix_th'] ?? '') == 'ด.ช.' ? 'selected' : ''; ?>>ด.ช.</option>
                                                <option value="ด.ญ." <?php echo ($data_boxing['prefix_th'] ?? '') == 'ด.ญ.' ? 'selected' : ''; ?>>ด.ญ.</option>
                                                <option value="นาย" <?php echo ($data_boxing['prefix_th'] ?? '') == 'นาย' ? 'selected' : ''; ?>>นาย</option>
                                                <option value="นาง" <?php echo ($data_boxing['prefix_th'] ?? '') == 'นาง' ? 'selected' : ''; ?>>นาง</option>
                                                <option value="นางสาว" <?php echo ($data_boxing['prefix_th'] ?? '') == 'นางสาว' ? 'selected' : ''; ?>>นางสาว</option>
                                                <option value="ว่าที่ร้อยตรี" <?php echo ($data_boxing['prefix_th'] ?? '') == 'ว่าที่ร้อยตรี' ? 'selected' : ''; ?>>ว่าที่ร้อยตรี</option>
                                                <option value="ว่าที่ร้อยตรีหญิง" <?php echo ($data_boxing['prefix_th'] ?? '') == 'ว่าที่ร้อยตรีหญิง' ? 'selected' : ''; ?>>ว่าที่ร้อยตรีหญิง
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">ชื่อ(ไทย)</label>
                                            <input type="text" class="form-control" name="fname_th"
                                                value="<?php echo htmlspecialchars($data_boxing['fname_th'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">นามสกุล(ไทย)</label>
                                            <input type="text" class="form-control" name="lname_th"
                                                value="<?php echo htmlspecialchars($data_boxing['lname_th'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">ชื่อเล่น(ไทย)</label>
                                            <input type="text" class="form-control" name="nickname_th"
                                                value="<?php echo htmlspecialchars($data_boxing['nickname_th'] ?? ''); ?>" />
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label class="form-label">คำนำหน้าชื่อ(อังกฤษ)</label>
                                            <select type="text" class="form-select" name="prefix_en"
                                                value="<?php echo htmlspecialchars($data_boxing['prefix_en'] ?? ''); ?>">
                                                <option value="" disabled selected>เลือก</option>
                                                <option value="Master" <?php echo ($data_boxing['prefix_en'] ?? '') == 'Master' ? 'selected' : ''; ?>>Master</option>
                                                <option value="Miss" <?php echo ($data_boxing['prefix_en'] ?? '') == 'Miss' ? 'selected' : ''; ?>>Miss</option>
                                                <option value="Mr." <?php echo ($data_boxing['prefix_en'] ?? '') == 'Mr.' ? 'selected' : ''; ?>>Mr.</option>
                                                <option value="Mrs." <?php echo ($data_boxing['prefix_en'] ?? '') == 'Mrs.' ? 'selected' : ''; ?>>Mrs.</option>
                                                <option value="Ms." <?php echo ($data_boxing['prefix_en'] ?? '') == 'Ms.' ? 'selected' : ''; ?>>Ms.</option>
                                                <option value="Second Lieutenant" <?php echo ($data_boxing['prefix_en'] ?? '') == 'Second Lieutenant' ? 'selected' : ''; ?>>Second Lieutenant
                                                </option>
                                                <option value="Second Lieutenant (Female)" <?php echo ($data_boxing['prefix_en'] ?? '') == 'Second Lieutenant (Female)' ? 'selected' : ''; ?>>Second
                                                    Lieutenant (Female)</option>
                                            </select>

                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">ชื่อ(อังกฤษ)</label>
                                            <input type="text" class="form-control" name="fname_en"
                                                value="<?php echo htmlspecialchars($data_boxing['fname_en'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">นามสกุล(อังกฤษ)</label>
                                            <input type="text" class="form-control" name="lname_en"
                                                value="<?php echo htmlspecialchars($data_boxing['lname_en'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">ชื่อเล่น(อังกฤษ)</label>
                                            <input type="text" class="form-control" name="nickname_en"
                                                value="<?php echo htmlspecialchars($data_boxing['nickname_en'] ?? ''); ?>" />
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label class="form-label">เบอร์โทรศัพท์</label>
                                            <input type="text" class="form-control" name="phone"
                                                value="<?php echo htmlspecialchars($data_boxing['phone'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">เลขบัตรประชาชน</label>
                                            <input type="text" class="form-control" name="identification_card_number"
                                                value="<?php echo htmlspecialchars($data_boxing['identification_card_number'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">วันเกิด</label>
                                            <input type="date" class="form-control" name="birthday_th"
                                                value="<?php echo htmlspecialchars($data_boxing['birthday_th'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">ศาสนา</label>
                                            <select class="form-select" name="religion"
                                                onchange="toggleOtherReligion(this.value)">
                                                <option value="" disabled selected>เลือกศาสนา</option>
                                                <option value="พุทธ" <?php echo ($data_boxing['religion'] ?? '') == 'พุทธ' ? 'selected' : ''; ?>>พุทธ</option>
                                                <option value="คริสต์" <?php echo ($data_boxing['religion'] ?? '') == 'คริสต์' ? 'selected' : ''; ?>>คริสต์</option>
                                                <option value="อิสลาม" <?php echo ($data_boxing['religion'] ?? '') == 'อิสลาม' ? 'selected' : ''; ?>>อิสลาม</option>
                                                <option value="ฮินดู" <?php echo ($data_boxing['religion'] ?? '') == 'ฮินดู' ? 'selected' : ''; ?>>ฮินดู</option>
                                                <option value="ยิว" <?php echo ($data_boxing['religion'] ?? '') == 'ยิว' ? 'selected' : ''; ?>>ยิว</option>
                                                <option value="ซิกข์" <?php echo ($data_boxing['religion'] ?? '') == 'ซิกข์' ? 'selected' : ''; ?>>ซิกข์</option>
                                                <option value="เชน" <?php echo ($data_boxing['religion'] ?? '') == 'เชน' ? 'selected' : ''; ?>>เชน</option>
                                                <option value="ชินโต" <?php echo ($data_boxing['religion'] ?? '') == 'ชินโต' ? 'selected' : ''; ?>>ชินโต</option>
                                                <option value="ลัทธิเต๋า" <?php echo ($data_boxing['religion'] ?? '') == 'ลัทธิเต๋า' ? 'selected' : ''; ?>>ลัทธิเต๋า</option>
                                                <option value="ลัทธิขงจื๊อ" <?php echo ($data_boxing['religion'] ?? '') == 'ลัทธิขงจื๊อ' ? 'selected' : ''; ?>>ลัทธิขงจื๊อ</option>
                                                <option value="บาไฮ" <?php echo ($data_boxing['religion'] ?? '') == 'บาไฮ' ? 'selected' : ''; ?>>บาไฮ</option>
                                            </select>
                                        </div>

                                    </div>
                                    <div class="row mb-3">

                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label class="form-label">สัญชาติ</label>
                                            <input type="text" class="form-control" name="nationality"
                                                value="<?php echo htmlspecialchars($data_boxing['nationality'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">เชื้อชาติ</label>
                                            <input type="text" class="form-control" name="ethnicity"
                                                value="<?php echo htmlspecialchars($data_boxing['ethnicity'] ?? ''); ?>" />
                                        </div>
                                    </div>
                                </div>

                                <h5 class="section-header" onclick="toggleSection('health-info')">
                                    <i class="fas fa-heartbeat"></i> ข้อมูลการเกิดและสุขภาพ
                                </h5>
                                <div id="health-info" class="section-content">
                                    <hr>
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">โรงพยาบาลที่เกิด</label>
                                            <input type="text" class="form-control" name="birth_hospital"
                                                value="<?php echo htmlspecialchars($data_boxing['birth_hospital'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">หมู่ที่ (เกิด)</label>
                                            <input type="text" class="form-control" name="birth_group"
                                                value="<?php echo htmlspecialchars($data_boxing['birth_group'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">อำเภอ (เกิด)</label>
                                            <input type="text" class="form-control" name="birth_district"
                                                value="<?php echo htmlspecialchars($data_boxing['birth_district'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">จังหวัด (เกิด)</label>
                                            <input type="text" class="form-control" name="birth_province"
                                                value="<?php echo htmlspecialchars($data_boxing['birth_province'] ?? ''); ?>" />
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">กรุ๊ปเลือด</label>
                                            <select class="form-select" name="blood_group">
                                                <option value="" disabled selected>เลือกกรุ๊ปเลือด</option>
                                                <option value="A" <?php echo ($data_boxing['blood_group'] ?? '') == 'A' ? 'selected' : ''; ?>>A</option>
                                                <option value="B" <?php echo ($data_boxing['blood_group'] ?? '') == 'B' ? 'selected' : ''; ?>>B</option>
                                                <option value="AB" <?php echo ($data_boxing['blood_group'] ?? '') == 'AB' ? 'selected' : ''; ?>>AB</option>
                                                <option value="O" <?php echo ($data_boxing['blood_group'] ?? '') == 'O' ? 'selected' : ''; ?>>O</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">ประวัติการบาดเจ็บ</label>
                                            <input type="text" class="form-control" name="lnjury_history"
                                                value="<?php echo htmlspecialchars($data_boxing['lnjury_history'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">การแพ้ยา/อาหาร</label>
                                            <input type="text" class="form-control" name="drug_allergy"
                                                value="<?php echo htmlspecialchars($data_boxing['drug_allergy'] ?? ''); ?>" />
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">โรคประจำตัว</label>
                                        <textarea class="form-control" name="congenital_disease"
                                            rows="3"><?php echo htmlspecialchars($data_boxing['congenital_disease'] ?? ''); ?></textarea>
                                    </div>
                                </div>


                                <h5 class="section-header" onclick="toggleSection('address-info')">
                                    <i class="fas fa-map-marked-alt"></i> ข้อมูลที่อยู่
                                </h5>
                                <div id="address-info" class="section-content">
                                    <hr>
                                    <h6 class="mt-4 mb-3">ที่อยู่ตามทะเบียนบ้าน</h6>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label class="form-label">บ้านเลขที่ (ตามทะเบียนบ้าน)</label>
                                            <input type="text" class="form-control" id="home_number" name="home_number"
                                                value="<?php echo htmlspecialchars($data_boxing['home_number'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">หมู่ที่</label>
                                            <input type="text" class="form-control" id="group" name="group"
                                                value="<?php echo htmlspecialchars($data_boxing['group'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">จังหวัด</label>
                                            <select type="text" class="form-control" id="province" name="province">
                                                <option value="">เลือกจังหวัด</option>
                                                <option
                                                    value="<?php echo htmlspecialchars($data_boxing['province'] ?? ''); ?>"
                                                    selected>
                                                    <?php echo htmlspecialchars($data_boxing['province'] ?? ''); ?>
                                                </option>
                                            </select>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">อำเภอ/เขต</label>
                                            <select type="text" class="form-control" id="district" name="district">
                                                <option value="">เลือกอำเภอ/เขต</option>
                                                <option
                                                    value="<?php echo htmlspecialchars($data_boxing['district'] ?? ''); ?>"
                                                    selected>
                                                    <?php echo htmlspecialchars($data_boxing['district'] ?? ''); ?>
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label class="form-label">ตำบล/แขวง</label>
                                            <select type="text" class="form-control" id="subdistrict"
                                                name="subdistrict">
                                                <option value="">เลือกตำบล/แขวง</option>
                                                <option
                                                    value="<?php echo htmlspecialchars($data_boxing['subdistrict'] ?? ''); ?>"
                                                    selected>
                                                    <?php echo htmlspecialchars($data_boxing['subdistrict'] ?? ''); ?>
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">ตรอก/ซอย</label>
                                            <input type="text" class="form-control" id="alley" name="alley"
                                                value="<?php echo htmlspecialchars($data_boxing['alley'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">ถนน</label>
                                            <input type="text" class="form-control" id="road" name="road"
                                                value="<?php echo htmlspecialchars($data_boxing['road'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">รหัสไปรษณีย์</label>
                                            <select type="text" class="form-control" id="zipcode" name="zipcode">
                                                <option value="">เลือกรหัสไปรษณีย์</option>
                                                <option
                                                    value="<?php echo htmlspecialchars($data_boxing['zipcode'] ?? ''); ?>"
                                                    selected>
                                                    <?php echo htmlspecialchars($data_boxing['zipcode'] ?? ''); ?>
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    ...
<h6 class="mt-4 mb-3">ที่อยู่ปัจจุบัน</h6>
<div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" id="same_as_home_address">
    <label class="form-check-label" for="same_as_home_address">
        ที่อยู่ปัจจุบันตรงกับที่อยู่ตามทะเบียนบ้าน
    </label>
</div>
<div class="row mb-3">
    <div class="col-md-3">
        <label class="form-label">บ้านเลขที่ปัจจุบัน</label>
        <input type="text" class="form-control" id="current_home_number"
            name="current_home_number"
            value="<?php echo htmlspecialchars($data_boxing['current_home_number'] ?? ''); ?>" />
    </div>
    <div class="col-md-3">
        <label class="form-label">หมู่ที่</label>
        <input type="text" class="form-control" id="current_group"
            name="current_group"
            value="<?php echo htmlspecialchars($data_boxing['current_group'] ?? ''); ?>" />
    </div>
    <div class="col-md-3">
        <label class="form-label">จังหวัด</label>
        <select type="text" class="form-control" id="current_province"
            name="current_province">
            <option value="">เลือกจังหวัด</option>
            <option
                value="<?php echo htmlspecialchars($data_boxing['current_province'] ?? ''); ?>"
                selected>
                <?php echo htmlspecialchars($data_boxing['current_province'] ?? ''); ?>
            </option>
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label">อำเภอ/เขต</label>
        <select type="text" class="form-control" id="current_district"
            name="current_district">
            <option value="">เลือกอำเภอ/เขต</option>
            <option
                value="<?php echo htmlspecialchars($data_boxing['current_district'] ?? ''); ?>"
                selected>
                <?php echo htmlspecialchars($data_boxing['current_district'] ?? ''); ?>
            </option>
        </select>
    </div>
</div>
<div class="row mb-3">
    <div class="col-md-3">
        <label class="form-label">ตำบล/แขวง</label>
        <select type="text" class="form-control" id="current_subdistrict"
            name="current_subdistrict">
            <option value="">เลือกตำบล/แขวง</option>
            <option
                value="<?php echo htmlspecialchars($data_boxing['current_subdistrict'] ?? ''); ?>"
                selected>
                <?php echo htmlspecialchars($data_boxing['current_subdistrict'] ?? ''); ?>
            </option>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">ตรอก/ซอย</label>
        <input type="text" class="form-control" id="current_alley" name="current_alley"
            value="<?php echo htmlspecialchars($data_boxing['current_alley'] ?? ''); ?>" />
    </div>
    <div class="col-md-3">
        <label class="form-label">ถนน</label>
        <input type="text" class="form-control" id="current_road" name="current_road"
            value="<?php echo htmlspecialchars($data_boxing['current_road'] ?? ''); ?>" />
    </div>
    <div class="col-md-3">
        <label class="form-label">รหัสไปรษณีย์</label>
        <select type="text" class="form-control" id="current_zipcode"
            name="current_zipcode">
            <option value="">เลือกรหัสไปรษณีย์</option>
            <option
                value="<?php echo htmlspecialchars($data_boxing['current_zipcode'] ?? ''); ?>"
                selected>
                <?php echo htmlspecialchars($data_boxing['current_zipcode'] ?? ''); ?>
            </option>
        </select>
    </div>
</div>
...
                                </div>

                                <h5 class="section-header" onclick="toggleSection('education-info')">
                                    <i class="fas fa-graduation-cap"></i> ข้อมูลการศึกษา
                                </h5>
                                <div id="education-info" class="section-content">
                                    <hr>
                                    <div class="row mb-3">
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label">สถานะการศึกษาปัจจุบัน</label>
                                                <select class="form-select" name="education_status">
                                                    <option value="" disabled selected>เลือกสถานะ</option>
                                                    <option value="กำลังศึกษา" <?php echo ($data_boxing['education_status'] ?? '') == 'กำลังศึกษา' ? 'selected' : ''; ?>>กำลังศึกษา</option>
                                                    <option value="สำเร็จการศึกษา" <?php echo ($data_boxing['education_status'] ?? '') == 'สำเร็จการศึกษา' ? 'selected' : ''; ?>>สำเร็จการศึกษา</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">จากสถานศึกษา</label>
                                                <input type="text" class="form-control"
                                                    name="current_educational_institution"
                                                    value="<?php echo htmlspecialchars($data_boxing['current_educational_institution'] ?? ''); ?>" />
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">ระดับศึกษา</label>
                                                <input type="text" class="form-control" name="current_educational_level"
                                                    value="<?php echo htmlspecialchars($data_boxing['current_educational_level'] ?? ''); ?>" />
                                            </div>
                                        </div>

                                        <h6 class="mt-4 mb-3">ประวัติการศึกษา (กำลังศึกษา)</h6>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">สถานศึกษาประถม</label>
                                                <input type="text" class="form-control" name="current_elementary_school"
                                                    value="<?php echo htmlspecialchars($data_boxing['current_elementary_school'] ?? ''); ?>" />
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">เกรดเฉลี่ยประถม</label>
                                                <input type="text" class="form-control" name="current_elementary_gpa"
                                                    value="<?php echo htmlspecialchars($data_boxing['current_elementary_gpa'] ?? ''); ?>" />
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">สถานศึกษามัธยมต้น</label>
                                                <input type="text" class="form-control" name="current_middle_school"
                                                    value="<?php echo htmlspecialchars($data_boxing['current_middle_school'] ?? ''); ?>" />
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">เกรดเฉลี่ยมัธยมต้น</label>
                                                <input type="text" class="form-control" name="current_middle_school_gpa"
                                                    value="<?php echo htmlspecialchars($data_boxing['current_middle_school_gpa'] ?? ''); ?>" />
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label">สถานศึกษามัธยมปลาย/ปวช./เทียบเท่า</label>
                                                <input type="text" class="form-control" name="current_high_school"
                                                    value="<?php echo htmlspecialchars($data_boxing['current_high_school'] ?? ''); ?>" />
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">แผนการเรียนมัธยมปลาย/ปวช./เทียบเท่า</label>
                                                <input type="text" class="form-control"
                                                    name="current_study_high_school_plan"
                                                    value="<?php echo htmlspecialchars($data_boxing['current_study_high_school_plan'] ?? ''); ?>" />
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">เกรดเฉลี่ยมัธยมปลาย/ปวช./เทียบเท่า</label>
                                                <input type="text" class="form-control" name="current_high_school_gpa"
                                                    value="<?php echo htmlspecialchars($data_boxing['current_high_school_gpa'] ?? ''); ?>" />
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label">สถานศึกษาปวส./เทียบเท่า</label>
                                                <input type="text" class="form-control" value="" />
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">แผนการเรียนปวส./เทียบเท่า</label>
                                                <input type="text" class="form-control" value="" />
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">เกรดเฉลี่ยปวส./เทียบเท่า</label>
                                                <input type="text" class="form-control" value="" />
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label">สถานศึกษามหาลัย ป.ตรี/เทียบเท่า</label>
                                                <input type="text" class="form-control" value="" />
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">แผนการเรียนมหาลัย ป.ตรี/เทียบเท่า</label>
                                                <input type="text" class="form-control" value="" />
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">เกรดเฉลี่ยมหาลัย ป.ตรี/เทียบเท่า</label>
                                                <input type="text" class="form-control" value="" />
                                            </div>
                                        </div>


                                        <h6 class="mt-4 mb-3">ประวัติการศึกษา (สำเร็จการศึกษา)</h6>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">ระดับที่สำเร็จการศึกษา</label>
                                                <input type="text" class="form-control" name="graduated_level"
                                                    value="<?php echo htmlspecialchars($data_boxing['graduated_level'] ?? ''); ?>" />
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">สถานศึกษาที่สำเร็จการศึกษา</label>
                                                <input type="text" class="form-control" name="end_educational"
                                                    value="<?php echo htmlspecialchars($data_boxing['end_educational'] ?? ''); ?>" />
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">ปีที่สำเร็จการศึกษา</label>
                                                <input type="text" class="form-control" name="graduated_year"
                                                    value="<?php echo htmlspecialchars($data_boxing['graduated_year'] ?? ''); ?>" />
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">เกรดเฉลี่ยล่าสุด</label>
                                                <input type="text" class="form-control" name="graduated_gpa"
                                                    value="<?php echo htmlspecialchars($data_boxing['graduated_gpa'] ?? ''); ?>" />
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">สถานศึกษาประถม</label>
                                                <input type="text" class="form-control" name="elementary_school"
                                                    value="<?php echo htmlspecialchars($data_boxing['elementary_school'] ?? ''); ?>" />
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">เกรดเฉลี่ยประถม</label>
                                                <input type="text" class="form-control" name="elementary_gpa"
                                                    value="<?php echo htmlspecialchars($data_boxing['elementary_gpa'] ?? ''); ?>" />
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">สถานศึกษามัธยมต้น</label>
                                                <input type="text" class="form-control" name="middle_school"
                                                    value="<?php echo htmlspecialchars($data_boxing['middle_school'] ?? ''); ?>" />
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">เกรดเฉลี่ยมัธยมต้น</label>
                                                <input type="text" class="form-control" name="middle_school_gpa"
                                                    value="<?php echo htmlspecialchars($data_boxing['middle_school_gpa'] ?? ''); ?>" />
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">สถานศึกษามัธยมปลาย</label>
                                                <input type="text" class="form-control" name="high_school"
                                                    value="<?php echo htmlspecialchars($data_boxing['high_school'] ?? ''); ?>" />
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">แผนการเรียนมัธยมปลาย</label>
                                                <input type="text" class="form-control" name="study_high_school_plan"
                                                    value="<?php echo htmlspecialchars($data_boxing['study_high_school_plan'] ?? ''); ?>" />
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">เกรดเฉลี่ยมัธยมปลาย</label>
                                                <input type="text" class="form-control" name="high_school_gpa"
                                                    value="<?php echo htmlspecialchars($data_boxing['high_school_gpa'] ?? ''); ?>" />
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">เกรดเฉลี่ยปริญญาตรี</label>
                                                <input type="text" class="form-control" name="bachelor_gpa"
                                                    value="<?php echo htmlspecialchars($data_boxing['bachelor_gpa'] ?? ''); ?>" />
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <h5 class="section-header" onclick="toggleSection('skills-info')">
                                    <i class="fas fa-lightbulb"></i> ข้อมูลทักษะความสามารถ
                                </h5>
                                <div id="skills-info" class="section-content">
                                    <hr>
                                    <div class="row mb-3">
                                        <div class="mb-3">
                                            <label class="form-label">ความสามารถพิเศษ</label>
                                            <input type="text" class="form-control" name="talent"
                                                value="<?php echo htmlspecialchars($data_boxing['talent'] ?? ''); ?>" />
                                        </div>
                                    </div>
                                </div>



                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('saveButton').addEventListener('click', function (event) {
            // Prevent default form submission to populate hidden fields first
            event.preventDefault();

            // Get values from the header elements
            const nickname = document.getElementById('nickname-display').innerText;
            const status = document.getElementById('status-select').value;
            // const image = document.getElementById('profile-image').src;

            // Populate hidden form fields with the values
            document.getElementById('nickname-input').value = nickname;
            document.getElementById('status-input').value = status;
            // document.getElementById('image-input').value = image;

            // Now submit the form
            document.getElementById('profileForm').submit();
        });
    </script>
    <script>
        // Function makeList ยังคงเดิม
        function makeList(id, data, clear = true) {
            let html = '';
            if (clear) {
                $('#' + id).html('');
            }
            data.forEach((element) => {
                html += `<option value="${element}">${element}</option>`;
            });
            $('#' + id).append(html);
        }

        // โค้ดที่ประยุกต์ใช้กับฟอร์มที่อยู่ปัจจุบัน
        $(document).ready(async () => {
            let provinces = getProvinces();
            makeList('province', provinces, false);
        });

        $('#province').change(async () => {
            let district = getDistrict($('#province').val());
            makeList('district', district);
            let subDistrict = getSubDistrict(
                $('#province').val(),
                $('#district').val()
            );
            let zipcode = getZipcode($('#province').val(), $('#district').val());
            makeList('subdistrict', subDistrict);
            makeList('zipcode', zipcode);
            $('#district').prop('disabled', false);
            $('#subdistrict').prop('disabled', false);
            $('#zipcode').prop('disabled', false);
        });

        $('#district').change(async () => {
            let subDistrict = getSubDistrict(
                $('#province').val(),
                $('#district').val()
            );
            let zipcode = getZipcode($('#province').val(), $('#district').val());
            makeList('zipcode', zipcode);
            makeList('subdistrict', subDistrict);
        });


        // โค้ดที่ประยุกต์ใช้กับฟอร์มที่อยู่ปัจจุบัน
        $(document).ready(async () => {
            let provinces = getProvinces();
            makeList('current_province', provinces, false);
        });

        $('#current_province').change(async () => {
            let district = getDistrict($('#current_province').val());
            makeList('current_district', district);
            let subDistrict = getSubDistrict(
                $('#current_province').val(),
                $('#current_district').val()
            );
            let zipcode = getZipcode($('#current_province').val(), $('#current_district').val());
            makeList('current_subdistrict', subDistrict);
            makeList('current_zipcode', zipcode);
            $('#current_district').prop('disabled', false);
            $('#current_subdistrict').prop('disabled', false);
            $('#current_zipcode').prop('disabled', false);
        });

        $('#current_district').change(async () => {
            let subDistrict = getSubDistrict(
                $('#current_province').val(),
                $('#current_district').val()
            );
            let zipcode = getZipcode($('#current_province').val(), $('#current_district').val());
            makeList('current_zipcode', zipcode);
            makeList('current_subdistrict', subDistrict);
        });

    </script>
    <style>
        .section-header {
            font-size: 1.1rem;
            /* กำหนดขนาดตัวอักษรให้ใหญ่ขึ้น */
            font-weight: 200;
            /* กำหนดความหนาของตัวอักษร */
            color: #333;
            /* เปลี่ยนสีตัวอักษร */
            cursor: pointer;
            user-select: none;
            /* จัดการช่องว่างระหว่างไอคอนกับข้อความ */
            display: flex;
            align-items: center;
        }

        .section-header i {
            margin-right: 10px;
            /* ระยะห่างระหว่างไอคอนกับข้อความ */
        }

        .section-content {
            display: none;
            /* ซ่อนเนื้อหาทั้งหมดโดยค่าเริ่มต้น */
            overflow: hidden;
            transition: max-height 0.3s ease-in-out;
            /* เพิ่ม transition */
            max-height: 0;
        }

        .section-content.active {
            display: block;
            /* แสดงเนื้อหาเมื่อถูกคลิก */
            max-height: 1000px;
            /* ค่านี้ควรมากพอที่จะรองรับเนื้อหาทั้งหมด */
        }

        .section-header {
            cursor: pointer;
            /* เปลี่ยนเมาส์เป็นรูปมือเมื่อชี้ */
            user-select: none;
            /* ป้องกันการเลือกข้อความ */
        }
    </style>
    <script>
        function toggleSection(sectionId) {
            const section = document.getElementById(sectionId);
            const isActive = section.classList.contains('active');

            if (isActive) {
                section.classList.remove('active');
            } else {
                // (Optional) ยุบส่วนอื่นทั้งหมดก่อน
                const allSections = document.querySelectorAll('.section-content.active');
                allSections.forEach(item => {
                    item.classList.remove('active');
                });

                // แสดงส่วนที่ถูกคลิก
                section.classList.add('active');
            }
        }
    </script>
    ...
<script src="../jquery.thailand.js/thailand.js"></script>
<script src="../jquery.thailand.js/check-address.js"></script>

<script>
    // เพิ่มโค้ดส่วนนี้เข้าไปใน script block เดิมของคุณ
    document.addEventListener("DOMContentLoaded", function() {
        // ... โค้ดที่มีอยู่แล้ว ...

        // ดึง element ของ checkbox
        const sameAddressCheckbox = document.getElementById('same_as_home_address');

        // ดึง element ของฟอร์มที่อยู่ตามทะเบียนบ้าน
        const homeNumberInput = document.getElementById('home_number');
        const groupInput = document.getElementById('group');
        const provinceSelect = document.getElementById('province');
        const districtSelect = document.getElementById('district');
        const subdistrictSelect = document.getElementById('subdistrict');
        const alleyInput = document.getElementById('alley');
        const roadInput = document.getElementById('road');
        const zipcodeSelect = document.getElementById('zipcode');

        // ดึง element ของฟอร์มที่อยู่ปัจจุบัน
        const currentHomeNumberInput = document.getElementById('current_home_number');
        const currentGroupInput = document.getElementById('current_group');
        const currentProvinceSelect = document.getElementById('current_province');
        const currentDistrictSelect = document.getElementById('current_district');
        const currentSubdistrictSelect = document.getElementById('current_subdistrict');
        const currentAlleyInput = document.getElementById('current_alley');
        const currentRoadInput = document.getElementById('current_road');
        const currentZipcodeInput = document.getElementById('current_zipcode');

        // เพิ่ม Event Listener ให้กับ checkbox
        sameAddressCheckbox.addEventListener('change', function() {
            if (this.checked) {
                // ถ้า checkbox ถูกติ๊ก ให้คัดลอกข้อมูล
                currentHomeNumberInput.value = homeNumberInput.value;
                currentGroupInput.value = groupInput.value;
                currentAlleyInput.value = alleyInput.value;
                currentRoadInput.value = roadInput.value;

                // สำหรับ dropdown ต้องคัดลอก option และเลือกให้ถูกต้อง
                function copyDropdown(source, target) {
                    // ล้าง option เดิมออกก่อน
                    $(target).empty(); 
                    // คัดลอก option จากต้นทางมาใส่
                    $(source).find('option').each(function() {
                        $(target).append($(this).clone());
                    });
                    // เลือกค่าให้ตรงกัน
                    $(target).val($(source).val());
                }

                copyDropdown(provinceSelect, currentProvinceSelect);
                copyDropdown(districtSelect, currentDistrictSelect);
                copyDropdown(subdistrictSelect, currentSubdistrictSelect);
                copyDropdown(zipcodeSelect, currentZipcodeInput);
                
                // ป้องกันการแก้ไขโดยใช้ readonly สำหรับช่องกรอกข้อมูล
                currentHomeNumberInput.readOnly = true;
                currentGroupInput.readOnly = true;
                currentAlleyInput.readOnly = true;
                currentRoadInput.readOnly = true;

                // ป้องกันการแก้ไขสำหรับ dropdown
                $(currentProvinceSelect).css('pointer-events', 'none');
                $(currentDistrictSelect).css('pointer-events', 'none');
                $(currentSubdistrictSelect).css('pointer-events', 'none');
                $(currentZipcodeInput).css('pointer-events', 'none');

            } else {
                // ถ้า checkbox ถูกยกเลิกการติ๊ก ให้ล้างข้อมูลและเปิดใช้งานช่องกรอก
                currentHomeNumberInput.value = '';
                currentGroupInput.value = '';
                currentProvinceSelect.value = '';
                currentDistrictSelect.value = '';
                currentSubdistrictSelect.value = '';
                currentAlleyInput.value = '';
                currentRoadInput.value = '';
                currentZipcodeInput.value = '';

                // อนุญาตให้แก้ไขโดยเอา readonly ออก
                currentHomeNumberInput.readOnly = false;
                currentGroupInput.readOnly = false;
                currentAlleyInput.readOnly = false;
                currentRoadInput.readOnly = false;

                // อนุญาตให้แก้ไขสำหรับ dropdown
                $(currentProvinceSelect).css('pointer-events', 'auto');
                $(currentDistrictSelect).css('pointer-events', 'auto');
                $(currentSubdistrictSelect).css('pointer-events', 'auto');
                $(currentZipcodeInput).css('pointer-events', 'auto');
            }
        });
    });
</script>
...
</body>

</html>