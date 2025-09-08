<?php
require_once __DIR__ . '/../connect/connect.php';
include '../bodybar/navbar.php';

// Initialize variables
$message_boxing = '';
$data_boxing = [];
$message_family = '';
$data_family = [];
$siblings_data = [];
 // Added to handle the main ID for the sidebar links

// --- Handle sports_boxing form submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'sports_boxing') {
    try {
        $fields = ['image', 'nickname', 'nickname_th', 'status'];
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
            'lname_to_family',
            'residence_with_family',
            'family_members_count',
            'child_number',
            'parents_marital_status',
            'father_title',
            'father_name',
            'father_surname',
            'father_age',
            'father_phone',
            'father_id_card',
            'father_dob',
            'father_education',
            'father_occupation',
            'father_monthly_income',
            'father_annual_income',
            'father_address_number',
            'father_moo',
            'father_province',
            'father_district',
            'father_subdistrict',
            'father_zipcode',
            'mother_title',
            'mother_name',
            'mother_surname',
            'mother_age',
            'mother_phone',
            'mother_id_card',
            'mother_dob',
            'mother_education',
            'mother_occupation',
            'mother_monthly_income',
            'mother_annual_income',
            'mother_address_number',
            'mother_moo',
            'mother_province',
            'mother_district',
            'mother_subdistrict',
            'mother_zipcode',
            'guardian_relationship',
            'guardian_title',
            'guardian_name',
            'guardian_surname',
            'guardian_age',
            'guardian_phone',
            'guardian_id_card',
            'guardian_dob',
            'guardian_education',
            'guardian_occupation',
            'guardian_monthly_income',
            'guardian_annual_income',
            'guardian_address_number',
            'guardian_moo',
            'guardian_province',
            'guardian_district',
            'guardian_subdistrict',
            'guardian_zipcode'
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
            $set_clause = implode(', ', array_map(fn($field) => "`$field` = :$field", array_keys($form_data)));
            $sql = "UPDATE family SET $set_clause, `updated_at` = NOW() WHERE `id` = :id";
            $stmt = $pdo->prepare($sql);
            $form_data['id'] = $id;
            $stmt->execute($form_data);
            $message_family = "ข้อมูลครอบครัวอัปเดตเรียบร้อยแล้ว!";
        } else {
            $columns = implode(', ', array_map(fn($field) => "`$field`", array_keys($form_data)));
            $placeholders = implode(', ', array_map(fn($field) => ":$field", array_keys($form_data)));
            $sql = "INSERT INTO family ($columns, `created_at`, `updated_at`) VALUES ($placeholders, NOW(), NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($form_data);
            $message_family = "ข้อมูลครอบครัวถูกบันทึกเรียบร้อยแล้ว!";
            $id = $pdo->lastInsertId();
        }
        header("Location: " . $_SERVER['PHP_SELF'] . "?id_family=" . $id);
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

$identification_card_number = $_GET['id_card'] ?? null;

if ($identification_card_number) {
    try {
        $sql = "SELECT * FROM family WHERE identification_card_number_to_family = :id_card";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id_card' => $identification_card_number]);
        $data_family = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data_family) {
            $message_family = "ไม่พบข้อมูลครอบครัวสำหรับนักมวยคนนี้";
        }
    } catch (Exception $e) {
        $message_family = "เกิดข้อผิดพลาดในการดึงข้อมูลครอบครัว: " . $e->getMessage();
    }
}else {
    try {
        $sql = "SELECT * FROM family ORDER BY id DESC LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $data_family = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        // Handle error if needed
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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>family</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../css/page/layout.css" />
    <link rel="stylesheet" href="../css/page/profile.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const currentPageUrl = window.location.href;
        const navLinks = document.querySelectorAll('.sidebar .nav-link');
        navLinks.forEach(link => {
            if (currentPageUrl.includes(link.href)) {
                navLinks.forEach(item => item.classList.remove('active'));
                link.classList.add('active');
            }
        });
        if (currentPageUrl.includes('family.php')) {
            navLinks.forEach(item => item.classList.remove('active'));
            const boxingMenu = document.querySelector('a[href="../boxing/boxing.php"]');
            if (boxingMenu) {
                boxingMenu.classList.add('active');
            }
        }
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const currentPageUrl = window.location.href;
        const profileNavLinks = document.querySelectorAll('.my-nav-link');
        profileNavLinks.forEach(link => {
            link.classList.remove('active');
        });
        profileNavLinks.forEach(link => {
            const linkPath = link.href.split('?')[0];
            const currentPath = currentPageUrl.split('?')[0];
            if (currentPath === linkPath) {
                link.classList.add('active');
            }
        });
    });
</script>

<body>
    <div class="content">
        <div class="card-list-wrapper">
            <div class="row g-3">
                <div class="col-md-3 menu-content text-center mt-6 d-none d-md-block">
                    <div class="d-flex justify-content-center align-items-center">
                        <div class="position-relative profile-container">
                            <img src="../components/img/boxing1.jpg" alt="Profile"
                                class="img-fluid rounded-circle w-100 h-100 object-fit-cover" />
                            <span class="camera-icon">
                                <i class="fa fa-camera fs-5 text-secondary"></i>
                            </span>
                        </div>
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
                            <a class="my-nav-link d-flex align-items-center gap-2 text-white rounded-2"
                                href="profile.php">
                                <i class="fas fa-user"></i>
                                <span>Profile</span>
                            </a>
                        </li>
                        <li class="nav-item mb-4">
    <a class="my-nav-link d-flex align-items-center gap-2 text-white rounded-2 active"
        href="">
        <i class="fas fa-users"></i>
        <span>Family</span>
    </a>
</li>
                        <li class="nav-item">
                            <a class="my-nav-link d-flex align-items-center gap-2 text-white rounded-2"
                                href="inbody.php?id=<?php echo htmlspecialchars($id_to_edit); ?>">
                                <i class="fas fa-child"></i>
                                <span>InBody</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="d-block d-md-none px-4 mb-3">
                    <select class="form-select bg-secondary text-white" id="tabSelector"
                        onchange="switchTab(this.value)">
                        <option value="#profile-tab" selected>Profile</option>
                        <option value="#family-tab">Family</option>
                        <option value="#inbody-tab">InBody</option>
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
                            <button type="submit" form="familyForm" class="btn btn-primary"
                                id="saveButton">Save</button>
                        </div>


                        <div class="form-section">
                            <form id="familyForm" method="POST" action="">

                                <input type="hidden" name="form_type" value="family" />

                                <input type="hidden" name="id"
                                    value="<?php echo htmlspecialchars($data_family['id'] ?? ''); ?>" />

                                    <h5 class="section-header" onclick="toggleSection('i-info')">
                                    <i class="fas fa-male"></i> ข้อมูลตนเอง
                                </h5>
                                <div id="i-info" class="section-content">
                                    <hr>

                                <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label class="form-label">คำนำหน้าชื่อ</label>
                                            <select type="text" class="form-select" name="prefix_to_family">
                                                <option value="" disabled selected>เลือก</option>
                                                <option value="ด.ช." <?php echo ($data['prefix_to_family'] ?? '') == 'ด.ช.' ? 'selected' : ''; ?>>ด.ช.</option>
                                                <option value="ด.ญ." <?php echo ($data['prefix_to_family'] ?? '') == 'ด.ญ.' ? 'selected' : ''; ?>>ด.ญ.</option>
                                                <option value="นาย" <?php echo ($data['prefix_to_family'] ?? '') == 'นาย' ? 'selected' : ''; ?>>นาย</option>
                                                <option value="นาง" <?php echo ($data['prefix_to_family'] ?? '') == 'นาง' ? 'selected' : ''; ?>>นาง</option>
                                                <option value="นางสาว" <?php echo ($data['prefix_to_family'] ?? '') == 'นางสาว' ? 'selected' : ''; ?>>นางสาว</option>
                                                <option value="ว่าที่ร้อยตรี" <?php echo ($data['prefix_to_family'] ?? '') == 'ว่าที่ร้อยตรี' ? 'selected' : ''; ?>>ว่าที่ร้อยตรี</option>
                                                <option value="ว่าที่ร้อยตรีหญิง" <?php echo ($data['prefix_to_family'] ?? '') == 'ว่าที่ร้อยตรีหญิง' ? 'selected' : ''; ?>>ว่าที่ร้อยตรีหญิง
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">ชื่อ</label>
                                            <input type="text" class="form-control" name="fname_to_family"
                                                value="<?php echo htmlspecialchars($data['fname_to_family'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">นามสกุล</label>
                                            <input type="text" class="form-control" name="lname_to_family"
                                                value="<?php echo htmlspecialchars($data['lname_to_family'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">เลขบัตรประจำตัวประชาชน</label>
                                            <input type="text" class="form-control" name="identification_card_number_to_family"
                                                value="<?php echo htmlspecialchars($data['identification_card_number_to_family'] ?? ''); ?>" />
                                        </div>
                                    </div>


                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label">พักอาศัยกับครอบครัวหรือไม่</label>
                                        <select class="form-select" name="residence_with_family">
                                            <option value="ใช่" <?php echo (isset($data_family['residence_with_family']) && $data_family['residence_with_family'] == 'ใช่') ? 'selected' : ''; ?>>
                                                ใช่</option>
                                            <option value="ไม่ใช่" <?php echo (isset($data_family['residence_with_family']) && $data_family['residence_with_family'] == 'ไม่ใช่') ? 'selected' : ''; ?>>
                                                ไม่ใช่</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">จำนวนสมาชิกในครอบครัว(รวมตัวเอง)</label>
                                        <input type="number" class="form-control" name="family_members_count"
                                            value="<?php echo htmlspecialchars($data_family['family_members_count'] ?? ''); ?>" />
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">เป็นบุตรคนที่</label>
                                        <input type="number" class="form-control" name="child_number"
                                            value="<?php echo htmlspecialchars($data_family['child_number'] ?? ''); ?>" />
                                    </div>
                                    <div class="md-3">
                                        <label class="form-label">สถานภาพการสมรสของบิดา-มารดา</label>
                                        <select class="form-select" name="parents_marital_status">
                                            <option value="">เลือก</option>
                                            <option value="สมรสและอยู่ด้วยกัน" <?php echo (isset($data_family['parents_marital_status']) && $data_family['parents_marital_status'] == 'สมรสและอยู่ด้วยกัน') ? 'selected' : ''; ?>>สมรสและอยู่ด้วยกัน</option>
                                            <option value="สมรสแต่แยกกันอยู่" <?php echo (isset($data_family['parents_marital_status']) && $data_family['parents_marital_status'] == 'สมรสแต่แยกกันอยู่') ? 'selected' : ''; ?>>สมรสแต่แยกกันอยู่</option>
                                            <option value="ไม่เคยสมรสกัน" <?php echo (isset($data_family['parents_marital_status']) && $data_family['parents_marital_status'] == 'ไม่เคยสมรสกัน') ? 'selected' : ''; ?>>ไม่เคยสมรสกัน</option>
                                            <option value="หย่าร้าง" <?php echo (isset($data_family['parents_marital_status']) && $data_family['parents_marital_status'] == 'หย่าร้าง') ? 'selected' : ''; ?>>หย่าร้าง</option>
                                            <option value="ฝ่ายใดฝ่ายหนึ่งเสียชีวิต" <?php echo (isset($data_family['parents_marital_status']) && $data_family['parents_marital_status'] == 'ฝ่ายใดฝ่ายหนึ่งเสียชีวิต') ? 'selected' : ''; ?>>ฝ่ายใดฝ่ายหนึ่งเสียชีวิต</option>
                                            <option value="ไม่ทราบ/ไม่แน่ชัด" <?php echo (isset($data_family['parents_marital_status']) && $data_family['parents_marital_status'] == 'ไม่ทราบ/ไม่แน่ชัด') ? 'selected' : ''; ?>>ไม่ทราบ/ไม่แน่ชัด</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                                ---


                                <h5 class="section-header" onclick="toggleSection('father-info')">
                                    <i class="fas fa-male"></i> ข้อมูลบิดา
                                </h5>
                                <div id="father-info" class="section-content">
                                    <hr>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label class="form-label">คำนำหน้าชื่อ</label>
                                            <select class="form-select" name="father_title">
                                                <option value="" disabled selected>เลือก</option>
                                                <option value="ด.ช." <?php echo (isset($data_family['father_title']) && $data_family['father_title'] == 'ด.ช.') ? 'selected' : ''; ?>>ด.ช.
                                                </option>
                                                <option value="ด.ญ." <?php echo (isset($data_family['father_title']) && $data_family['father_title'] == 'ด.ญ.') ? 'selected' : ''; ?>>ด.ญ.
                                                </option>
                                                <option value="นาย" <?php echo (isset($data_family['father_title']) && $data_family['father_title'] == 'นาย') ? 'selected' : ''; ?>>นาย
                                                </option>
                                                <option value="นาง" <?php echo (isset($data_family['father_title']) && $data_family['father_title'] == 'นาง') ? 'selected' : ''; ?>>นาง
                                                </option>
                                                <option value="นางสาว" <?php echo (isset($data_family['father_title']) && $data_family['father_title'] == 'นางสาว') ? 'selected' : ''; ?>>
                                                    นางสาว</option>
                                                <option value="ว่าที่ร้อยตรี" <?php echo (isset($data_family['father_title']) && $data_family['father_title'] == 'ว่าที่ร้อยตรี') ? 'selected' : ''; ?>>ว่าที่ร้อยตรี</option>
                                                <option value="ว่าที่ร้อยตรีหญิง" <?php echo (isset($data_family['father_title']) && $data_family['father_title'] == 'ว่าที่ร้อยตรีหญิง') ? 'selected' : ''; ?>>ว่าที่ร้อยตรีหญิง</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">ชื่อ</label>
                                            <input type="text" class="form-control" name="father_name"
                                                value="<?php echo htmlspecialchars($data_family['father_name'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">นามสกุล</label>
                                            <input type="text" class="form-control" name="father_surname"
                                                value="<?php echo htmlspecialchars($data_family['father_surname'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">อายุ</label>
                                            <input type="number" class="form-control" name="father_age"
                                                value="<?php echo htmlspecialchars($data_family['father_age'] ?? ''); ?>" />
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label class="form-label">เบอร์โทรศัพท์</label>
                                            <input type="text" class="form-control" name="father_phone"
                                                value="<?php echo htmlspecialchars($data_family['father_phone'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">เลขบัตรประชาชน</label>
                                            <input type="text" class="form-control" name="father_id_card"
                                                value="<?php echo htmlspecialchars($data_family['father_id_card'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">วันเกิด</label>
                                            <input type="date" class="form-control" name="father_dob"
                                                value="<?php echo htmlspecialchars($data_family['father_dob'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">ระดับการศึกษาสูงสุด</label>
                                            <input type="text" class="form-control" name="father_education"
                                                value="<?php echo htmlspecialchars($data_family['father_education'] ?? ''); ?>" />
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label class="form-label">อาชีพ</label>
                                            <input type="text" class="form-control" name="father_occupation"
                                                value="<?php echo htmlspecialchars($data_family['father_occupation'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">รายได้ / เดือน (บาท)</label>
                                            <input type="number" class="form-control" name="father_monthly_income"
                                                value="<?php echo htmlspecialchars($data_family['father_monthly_income'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">รายได้ / ปี (บาท)</label>
                                            <input type="number" class="form-control" name="father_annual_income"
                                                value="<?php echo htmlspecialchars($data_family['father_annual_income'] ?? ''); ?>" />
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <h6 class="mt-4 mb-3">
                                            ที่อยู่บิดา
                                        </h6>
                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <label class="form-label">บ้านเลขที่</label>
                                                <input type="text" class="form-control" name="father_address_number"
                                                    value="<?php echo htmlspecialchars($data_family['father_address_number'] ?? ''); ?>" />
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">หมู่ที่</label>
                                                <input type="text" class="form-control" name="father_moo"
                                                    value="<?php echo htmlspecialchars($data_family['father_moo'] ?? ''); ?>" />
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">จังหวัด</label>
                                                <select class="form-control" name="father_province">
                                                    <option value="">เลือกจังหวัด</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">อำเภอ/เขต</label>
                                                <select class="form-control" name="father_district">
                                                    <option value="">เลือกอำเภอ/เขต</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <label class="form-label">ตำบล/แขวง</label>
                                                <select class="form-control" name="father_subdistrict">
                                                    <option value="">เลือกตำบล/แขวง</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">รหัสไปรษณีย์</label>
                                                <select class="form-control" name="father_zipcode">
                                                    <option value="">เลือกรหัสไปรษณีย์</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                ---

                                <h5 class="section-header" onclick="toggleSection('mother-info')">
                                    <i class="fas fa-female"></i> ข้อมูลมารดา
                                </h5>
                                <div id="mother-info" class="section-content">
                                    <hr>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label class="form-label">คำนำหน้าชื่อ</label>
                                            <select class="form-select" name="mother_title">
                                                <option value="" disabled selected>เลือก</option>
                                                <option value="ด.ช." <?php echo (isset($data_family['mother_title']) && $data_family['mother_title'] == 'ด.ช.') ? 'selected' : ''; ?>>ด.ช.
                                                </option>
                                                <option value="ด.ญ." <?php echo (isset($data_family['mother_title']) && $data_family['mother_title'] == 'ด.ญ.') ? 'selected' : ''; ?>>ด.ญ.
                                                </option>
                                                <option value="นาย" <?php echo (isset($data_family['mother_title']) && $data_family['mother_title'] == 'นาย') ? 'selected' : ''; ?>>นาย
                                                </option>
                                                <option value="นาง" <?php echo (isset($data_family['mother_title']) && $data_family['mother_title'] == 'นาง') ? 'selected' : ''; ?>>นาง
                                                </option>
                                                <option value="นางสาว" <?php echo (isset($data_family['mother_title']) && $data_family['mother_title'] == 'นางสาว') ? 'selected' : ''; ?>>
                                                    นางสาว</option>
                                                <option value="ว่าที่ร้อยตรี" <?php echo (isset($data_family['mother_title']) && $data_family['mother_title'] == 'ว่าที่ร้อยตรี') ? 'selected' : ''; ?>>ว่าที่ร้อยตรี</option>
                                                <option value="ว่าที่ร้อยตรีหญิง" <?php echo (isset($data_family['mother_title']) && $data_family['mother_title'] == 'ว่าที่ร้อยตรีหญิง') ? 'selected' : ''; ?>>ว่าที่ร้อยตรีหญิง</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">ชื่อ</label>
                                            <input type="text" class="form-control" name="mother_name"
                                                value="<?php echo htmlspecialchars($data_family['mother_name'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">นามสกุล</label>
                                            <input type="text" class="form-control" name="mother_surname"
                                                value="<?php echo htmlspecialchars($data_family['mother_surname'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">อายุ</label>
                                            <input type="number" class="form-control" name="mother_age"
                                                value="<?php echo htmlspecialchars($data_family['mother_age'] ?? ''); ?>" />
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label class="form-label">เบอร์โทรศัพท์</label>
                                            <input type="text" class="form-control" name="mother_phone"
                                                value="<?php echo htmlspecialchars($data_family['mother_phone'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">เลขบัตรประชาชน</label>
                                            <input type="text" class="form-control" name="mother_id_card"
                                                value="<?php echo htmlspecialchars($data_family['mother_id_card'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">วันเกิด</label>
                                            <input type="date" class="form-control" name="mother_dob"
                                                value="<?php echo htmlspecialchars($data_family['mother_dob'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">ระดับการศึกษาสูงสุด</label>
                                            <input type="text" class="form-control" name="mother_education"
                                                value="<?php echo htmlspecialchars($data_family['mother_education'] ?? ''); ?>" />
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label class="form-label">อาชีพ</label>
                                            <input type="text" class="form-control" name="mother_occupation"
                                                value="<?php echo htmlspecialchars($data_family['mother_occupation'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">รายได้ / เดือน (บาท)</label>
                                            <input type="number" class="form-control" name="mother_monthly_income"
                                                value="<?php echo htmlspecialchars($data_family['mother_monthly_income'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">รายได้ / ปี (บาท)</label>
                                            <input type="number" class="form-control" name="mother_annual_income"
                                                value="<?php echo htmlspecialchars($data_family['mother_annual_income'] ?? ''); ?>" />
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <h6 class="mt-4 mb-3">
                                            ที่อยู่มารดา
                                        </h6>
                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <label class="form-label">บ้านเลขที่</label>
                                                <input type="text" class="form-control" name="mother_address_number"
                                                    value="<?php echo htmlspecialchars($data_family['mother_address_number'] ?? ''); ?>" />
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">หมู่ที่</label>
                                                <input type="text" class="form-control" name="mother_moo"
                                                    value="<?php echo htmlspecialchars($data_family['mother_moo'] ?? ''); ?>" />
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">จังหวัด</label>
                                                <select class="form-control" name="mother_province">
                                                    <option value="">เลือกจังหวัด</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">อำเภอ/เขต</label>
                                                <select class="form-control" name="mother_district">
                                                    <option value="">เลือกอำเภอ/เขต</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <label class="form-label">ตำบล/แขวง</label>
                                                <select class="form-control" name="mother_subdistrict">
                                                    <option value="">เลือกตำบล/แขวง</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">รหัสไปรษณีย์</label>
                                                <select class="form-control" name="mother_zipcode">
                                                    <option value="">เลือกรหัสไปรษณีย์</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                ---

                                <h5 class="section-header" onclick="toggleSection('guardian-info')">
                                    <i class="fas fa-user-shield"></i> ข้อมูลผู้ปกครอง
                                </h5>
                                <div id="guardian-info" class="section-content">
                                    <hr>
                                    <div class="mb-3">
                                        <label class="form-label">เกี่ยวข้องเป็น</label>
                                        <select class="form-select" name="guardian_relationship">
                                            <option value="บิดา" <?php echo (isset($data_family['guardian_relationship']) && $data_family['guardian_relationship'] == 'บิดา') ? 'selected' : ''; ?>>
                                                บิดา</option>
                                            <option value="มารดา" <?php echo (isset($data_family['guardian_relationship']) && $data_family['guardian_relationship'] == 'มารดา') ? 'selected' : ''; ?>>
                                                มารดา</option>
                                            <option value="ปู่" <?php echo (isset($data_family['guardian_relationship']) && $data_family['guardian_relationship'] == 'ปู่') ? 'selected' : ''; ?>>
                                                ปู่</option>
                                            <option value="ย่า" <?php echo (isset($data_family['guardian_relationship']) && $data_family['guardian_relationship'] == 'ย่า') ? 'selected' : ''; ?>>
                                                ย่า</option>
                                            <option value="ตา" <?php echo (isset($data_family['guardian_relationship']) && $data_family['guardian_relationship'] == 'ตา') ? 'selected' : ''; ?>>ตา
                                            </option>
                                            <option value="ยาย" <?php echo (isset($data_family['guardian_relationship']) && $data_family['guardian_relationship'] == 'ยาย') ? 'selected' : ''; ?>>
                                                ยาย</option>
                                            <option value="ลุง" <?php echo (isset($data_family['guardian_relationship']) && $data_family['guardian_relationship'] == 'ลุง') ? 'selected' : ''; ?>>
                                                ลุง</option>
                                            <option value="ป้า" <?php echo (isset($data_family['guardian_relationship']) && $data_family['guardian_relationship'] == 'ป้า') ? 'selected' : ''; ?>>
                                                ป้า</option>
                                            <option value="น้า" <?php echo (isset($data_family['guardian_relationship']) && $data_family['guardian_relationship'] == 'น้า') ? 'selected' : ''; ?>>
                                                น้า</option>
                                            <option value="อา" <?php echo (isset($data_family['guardian_relationship']) && $data_family['guardian_relationship'] == 'อา') ? 'selected' : ''; ?>>อา
                                            </option>
                                            <option value="พี่ชาย" <?php echo (isset($data_family['guardian_relationship']) && $data_family['guardian_relationship'] == 'พี่ชาย') ? 'selected' : ''; ?>>
                                                พี่ชาย</option>
                                            <option value="พี่สาว" <?php echo (isset($data_family['guardian_relationship']) && $data_family['guardian_relationship'] == 'พี่สาว') ? 'selected' : ''; ?>>
                                                พี่สาว</option>
                                            <option value="ผู้รับบุญธรรม" <?php echo (isset($data_family['guardian_relationship']) && $data_family['guardian_relationship'] == 'ผู้รับบุญธรรม') ? 'selected' : ''; ?>>ผู้รับบุญธรรม</option>
                                        </select>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label class="form-label">คำนำหน้าชื่อ</label>
                                            <select class="form-select" name="guardian_title">
                                                <option value="" disabled selected>เลือก</option>
                                                <option value="นาย" <?php echo (isset($data_family['guardian_title']) && $data_family['guardian_title'] == 'นาย') ? 'selected' : ''; ?>>นาย
                                                </option>
                                                <option value="นาง" <?php echo (isset($data_family['guardian_title']) && $data_family['guardian_title'] == 'นาง') ? 'selected' : ''; ?>>นาง
                                                </option>
                                                <option value="นางสาว" <?php echo (isset($data_family['guardian_title']) && $data_family['guardian_title'] == 'นางสาว') ? 'selected' : ''; ?>>
                                                    นางสาว</option>
                                                <option value="ว่าที่ร้อยตรี" <?php echo (isset($data_family['guardian_title']) && $data_family['guardian_title'] == 'ว่าที่ร้อยตรี') ? 'selected' : ''; ?>>ว่าที่ร้อยตรี</option>
                                                <option value="ว่าที่ร้อยตรีหญิง" <?php echo (isset($data_family['guardian_title']) && $data_family['guardian_title'] == 'ว่าที่ร้อยตรีหญิง') ? 'selected' : ''; ?>>ว่าที่ร้อยตรีหญิง</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">ชื่อ</label>
                                            <input type="text" class="form-control" name="guardian_name"
                                                value="<?php echo htmlspecialchars($data_family['guardian_name'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">นามสกุล</label>
                                            <input type="text" class="form-control" name="guardian_surname"
                                                value="<?php echo htmlspecialchars($data_family['guardian_surname'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">อายุ</label>
                                            <input type="number" class="form-control" name="guardian_age"
                                                value="<?php echo htmlspecialchars($data_family['guardian_age'] ?? ''); ?>" />
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label class="form-label">เบอร์โทรศัพท์</label>
                                            <input type="text" class="form-control" name="guardian_phone"
                                                value="<?php echo htmlspecialchars($data_family['guardian_phone'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">เลขบัตรประชาชน</label>
                                            <input type="text" class="form-control" name="guardian_id_card"
                                                value="<?php echo htmlspecialchars($data_family['guardian_id_card'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">วันเกิด</label>
                                            <input type="date" class="form-control" name="guardian_dob"
                                                value="<?php echo htmlspecialchars($data_family['guardian_dob'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">ระดับการศึกษาสูงสุด</label>
                                            <input type="text" class="form-control" name="guardian_education"
                                                value="<?php echo htmlspecialchars($data_family['guardian_education'] ?? ''); ?>" />
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label class="form-label">อาชีพ</label>
                                            <input type="text" class="form-control" name="guardian_occupation"
                                                value="<?php echo htmlspecialchars($data_family['guardian_occupation'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">รายได้ / เดือน (บาท)</label>
                                            <input type="number" class="form-control" name="guardian_monthly_income"
                                                value="<?php echo htmlspecialchars($data_family['guardian_monthly_income'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">รายได้ / ปี (บาท)</label>
                                            <input type="number" class="form-control" name="guardian_annual_income"
                                                value="<?php echo htmlspecialchars($data_family['guardian_annual_income'] ?? ''); ?>" />
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <h6 class="mt-4 mb-3">
                                            ที่อยู่ผู้ปกครอง
                                        </h6>
                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <label class="form-label">บ้านเลขที่</label>
                                                <input type="text" class="form-control" name="guardian_address_number"
                                                    value="<?php echo htmlspecialchars($data_family['guardian_address_number'] ?? ''); ?>" />
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">หมู่ที่</label>
                                                <input type="text" class="form-control" name="guardian_moo"
                                                    value="<?php echo htmlspecialchars($data_family['guardian_moo'] ?? ''); ?>" />
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">จังหวัด</label>
                                                <select class="form-control" name="guardian_province">
                                                    <option value="">เลือกจังหวัด</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">อำเภอ/เขต</label>
                                                <select class="form-control" name="guardian_district">
                                                    <option value="">เลือกอำเภอ/เขต</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <label class="form-label">ตำบล/แขวง</label>
                                                <select class="form-control" name="guardian_subdistrict">
                                                    <option value="">เลือกตำบล/แขวง</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">รหัสไปรษณีย์</label>
                                                <select class="form-control" name="guardian_zipcode">
                                                    <option value="">เลือกรหัสไปรษณีย์</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <h5 class="section-header" onclick="toggleSection('sibling-info')">
                                    <i class="fas fa-users"></i> ข้อมูลพี่น้อง
                                </h5>
                                <div id="sibling-info" class="section-content">
                                    <hr>
                                    <div class="mb-3">
                                        <label class="form-label">จำนวนพี่น้อง (ไม่รวมตัวเอง)</label>
                                        <select class="form-select" id="siblingCountSelect">
                                            <option value="">-- เลือกจำนวน --</option>
                                            <?php for ($i = 0; $i <= 10; $i++): ?>
                                                <option value="<?php echo $i; ?>" <?php echo (isset($siblings_data) && count($siblings_data) == $i) ? 'selected' : ''; ?>><?php echo $i; ?> คน
                                                </option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                    <div id="siblingsContainer"></div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sibling form template
        const siblingFormTemplate = (i, siblingData = {}) => `
        <div class="border rounded p-3 mb-3">
            <h6 class="text-dark">พี่น้องคนที่ ${i}</h6>
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label">คำนำหน้าชื่อ</label>
                    <select class="form-select" name="siblings[${i - 1}][title]">
                        <option value="" disabled selected>เลือก</option>
                        <option value="ด.ช." ${siblingData.title == 'ด.ช.' ? 'selected' : ''}>ด.ช.</option>
                        <option value="ด.ญ." ${siblingData.title == 'ด.ญ.' ? 'selected' : ''}>ด.ญ.</option>
                        <option value="นาย" ${siblingData.title == 'นาย' ? 'selected' : ''}>นาย</option>
                        <option value="นาง" ${siblingData.title == 'นาง' ? 'selected' : ''}>นาง</option>
                        <option value="นางสาว" ${siblingData.title == 'นางสาว' ? 'selected' : ''}>นางสาว</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">ชื่อ</label>
                    <input type="text" class="form-control" name="siblings[${i - 1}][name]" value="${siblingData.name || ''}" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">นามสกุล</label>
                    <input type="text" class="form-control" name="siblings[${i - 1}][surname]" value="${siblingData.surname || ''}" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">อายุ</label>
                    <input type="number" class="form-control" name="siblings[${i - 1}][age]" value="${siblingData.age || ''}" />
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label">เบอร์โทรศัพท์</label>
                    <input type="text" class="form-control" name="siblings[${i - 1}][phone]" value="${siblingData.phone || ''}" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">เลขบัตรประชาชน</label>
                    <input type="text" class="form-control" name="siblings[${i - 1}][id_card]" value="${siblingData.id_card || ''}" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">วันเกิด</label>
                    <input type="date" class="form-control" name="siblings[${i - 1}][dob]" value="${siblingData.dob || ''}" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">ระดับการศึกษาสูงสุด</label>
                    <input type="text" class="form-control" name="siblings[${i - 1}][education]" value="${siblingData.education || ''}" />
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label">อาชีพ</label>
                    <input type="text" class="form-control" name="siblings[${i - 1}][occupation]" value="${siblingData.occupation || ''}" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">รายได้ / เดือน (บาท)</label>
                    <input type="number" class="form-control" name="siblings[${i - 1}][monthly_income]" value="${siblingData.monthly_income || ''}" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">รายได้ / ปี (บาท)</label>
                    <input type="number" class="form-control" name="siblings[${i - 1}][annual_income]" value="${siblingData.annual_income || ''}" />
                </div>
            </div>
        </div>
    `;

        document.addEventListener("DOMContentLoaded", function () {
            const siblingsData = <?php echo json_encode($siblings_data); ?>;
            const siblingCountSelect = document.getElementById("siblingCountSelect");
            const siblingsContainer = document.getElementById("siblingsContainer");

            function renderSiblings() {
                const count = siblingsData.length;
                siblingCountSelect.value = count;
                siblingsContainer.innerHTML = "";
                for (let i = 1; i <= count; i++) {
                    const siblingData = siblingsData[i - 1] || {};
                    const siblingBlock = document.createElement("div");
                    siblingBlock.innerHTML = siblingFormTemplate(i, siblingData);
                    siblingsContainer.appendChild(siblingBlock.firstElementChild);
                }
            }

            siblingCountSelect.addEventListener("change", function () {
                const newCount = parseInt(this.value);
                // Update siblingsData array based on new count
                const currentCount = siblingsData.length;
                if (newCount > currentCount) {
                    for (let i = currentCount; i < newCount; i++) {
                        siblingsData.push({});
                    }
                } else if (newCount < currentCount) {
                    siblingsData.length = newCount;
                }
                renderSiblings();
            });

            // Initial render on page load
            renderSiblings();

            // Toggle sections
            function toggleSection(sectionId) {
                const section = document.getElementById(sectionId);
                const isActive = section.classList.contains('active');
                const allSections = document.querySelectorAll('.section-content');
                allSections.forEach(item => item.classList.remove('active'));
                if (!isActive) {
                    section.classList.add('active');
                }
            }

            // Expose toggleSection to global scope
            window.toggleSection = toggleSection;
        });

        document.getElementById('saveButton').addEventListener('click', function (event) {
            event.preventDefault();
            document.getElementById('familyForm').submit();
        });
    </script>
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
            if (currentPageUrl.includes('family.php')) {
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
    <style>
        .section-content {
            display: none;
            /* ซ่อนเนื้อหาทั้งหมดโดยค่าเริ่มต้น */
            overflow: hidden;
            transition: max-height 0.3s ease-in-out;
            max-height: 0;
        }

        .section-content.active {
            display: block;
            max-height: 1000px;
            /* ค่านี้ควรมากพอที่จะรองรับเนื้อหาทั้งหมด */
        }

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

        .section-header {
            cursor: pointer;
            /* เปลี่ยนเมาส์เป็นรูปมือเมื่อชี้ */
            user-select: none;
            /* ป้องกันการเลือกข้อความ */
            display: flex;
            /* จัดให้ไอคอนและข้อความอยู่ในบรรทัดเดียวกัน */
            align-items: center;
        }

        /* ปรับขนาดและสีของไอคอนในหัวข้อ */
        .section-header i {
            font-size: 1.1rem;
            /* ทำให้ไอคอนใหญ่ขึ้น */
            margin-right: 15px;
            /* เพิ่มระยะห่างระหว่างไอคอนกับข้อความ */
        }

        /* กำหนดสีเฉพาะสำหรับแต่ละไอคอน */
        .section-header .fa-male {
            color: #4A90E2;
            /* สีฟ้าสำหรับข้อมูลบิดา */
        }

        .section-header .fa-female {
            color: #FF69B4;
            /* สีชมพูสำหรับข้อมูลมารดา */
        }

        .section-header .fa-user-shield {
            color: #50C878;
            /* สีเขียวมรกตสำหรับข้อมูลผู้ปกครอง */
        }

        .section-header .fa-users {
            color: #FFD700;
            /* สีทองสำหรับข้อมูลพี่น้อง */
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>