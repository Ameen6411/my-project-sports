<?php
require_once __DIR__ . '/../connect/connect.php';
include '../bodybar/navbar.php';

// Initialize variables
$message_family = '';
$data_family = [];
$siblings_data = [];
$data_boxing = [];
$id_to_edit = '';
$message_boxing = '';

// --- Handle family form submission (CREATE or UPDATE) ---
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
            'guardian_zipcode',
            'status_family'
        ];
        $form_data = [];
        foreach ($fields as $field) {
            $form_data[$field] = $_POST[$field] ?? null;
        }

        $id = $_POST['id'] ?? null;
        if ($id) {
            $set_clause = implode(', ', array_map(fn($field) => "`$field` = :$field", array_keys($form_data)));
            $sql = "UPDATE family SET $set_clause, `updated_at` = NOW() WHERE `id` = :id";
            $stmt = $pdo->prepare($sql);
            $form_data['id'] = $id;
            $stmt->execute($form_data);
            $message_family = "ข้อมูลครอบครัวอัปเดตเรียบร้อยแล้ว!";

            // --- ส่วนที่แก้ไขเพิ่มเติม: บันทึกข้อมูลพี่น้อง ---
            // 1. ลบข้อมูลพี่น้องเก่าทั้งหมดที่เชื่อมโยงกับ family_id นี้ก่อน
            $sql_delete_siblings = "DELETE FROM siblings WHERE family_id = :family_id";
            $stmt_delete = $pdo->prepare($sql_delete_siblings);
            $stmt_delete->execute(['family_id' => $id]);

            // 2. วนลูปเพื่อบันทึกข้อมูลพี่น้องใหม่แต่ละคน
            $siblings = $_POST['siblings'] ?? [];
            if (!empty($siblings)) {
                foreach ($siblings as $sibling) {
                    $sql_insert_sibling = "INSERT INTO siblings (family_id, title, name, surname, age, phone, id_card, dob, education, occupation, monthly_income, annual_income) VALUES (:family_id, :title, :name, :surname, :age, :phone, :id_card, :dob, :education, :occupation, :monthly_income, :annual_income)";
                    $stmt_insert = $pdo->prepare($sql_insert_sibling);
                    $stmt_insert->execute([
                        'family_id' => $id,
                        'title' => $sibling['title'] ?? null,
                        'name' => $sibling['name'] ?? null,
                        'surname' => $sibling['surname'] ?? null,
                        'age' => $sibling['age'] ?? null,
                        'phone' => $sibling['phone'] ?? null,
                        'id_card' => $sibling['id_card'] ?? null,
                        'dob' => $sibling['dob'] ?? null,
                        'education' => $sibling['education'] ?? null,
                        'occupation' => $sibling['occupation'] ?? null,
                        'monthly_income' => $sibling['monthly_income'] ?? null,
                        'annual_income' => $sibling['annual_income'] ?? null,
                    ]);
                }
            }
            // ---------------------------------------------
        } else {
            $columns = implode(', ', array_map(fn($field) => "`$field`", array_keys($form_data)));
            $placeholders = implode(', ', array_map(fn($field) => ":$field", array_keys($form_data)));
            $sql = "INSERT INTO family ($columns, `created_at`, `updated_at`) VALUES ($placeholders, NOW(), NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($form_data);
            $lastInsertId = $pdo->lastInsertId(); // Get the ID of the newly inserted family record
            $message_family = "ข้อมูลครอบครัวถูกบันทึกเรียบร้อยแล้ว!";

            // --- ส่วนที่แก้ไขเพิ่มเติม: บันทึกข้อมูลพี่น้องสำหรับรายการใหม่ ---
            $siblings = $_POST['siblings'] ?? [];
            if (!empty($siblings)) {
                foreach ($siblings as $sibling) {
                    $sql_insert_sibling = "INSERT INTO siblings (family_id, title, name, surname, age, phone, id_card, dob, education, occupation, monthly_income, annual_income) VALUES (:family_id, :title, :name, :surname, :age, :phone, :id_card, :dob, :education, :occupation, :monthly_income, :annual_income)";
                    $stmt_insert = $pdo->prepare($sql_insert_sibling);
                    $stmt_insert->execute([
                        'family_id' => $lastInsertId, // Use the new family ID
                        'title' => $sibling['title'] ?? null,
                        'name' => $sibling['name'] ?? null,
                        'surname' => $sibling['surname'] ?? null,
                        'age' => $sibling['age'] ?? null,
                        'phone' => $sibling['phone'] ?? null,
                        'id_card' => $sibling['id_card'] ?? null,
                        'dob' => $sibling['dob'] ?? null,
                        'education' => $sibling['education'] ?? null,
                        'occupation' => $sibling['occupation'] ?? null,
                        'monthly_income' => $sibling['monthly_income'] ?? null,
                        'annual_income' => $sibling['annual_income'] ?? null,
                    ]);
                }
            }
            // ---------------------------------------------
        }

        header("Location: " . $_SERVER['PHP_SELF'] . "?status=success_family&id_card=" . urlencode($_POST['identification_card_number_to_family']));
        exit();

    } catch (Exception $e) {
        $message_family = "เกิดข้อผิดพลาดในการบันทึกข้อมูลครอบครัว: " . $e->getMessage();
    }
}

// --- Fetch data for the forms ---
$identification_card_number = $_GET['id_card'] ?? null;

if ($identification_card_number) {
    try {
        // Fetch data from sports_boxing table
        $sql_boxing = "SELECT * FROM sports_boxing WHERE identification_card_number = :id_card";
        $stmt_boxing = $pdo->prepare($sql_boxing);
        $stmt_boxing->execute(['id_card' => $identification_card_number]);
        $data_boxing = $stmt_boxing->fetch(PDO::FETCH_ASSOC);

        if (!$data_boxing) {
            $message_boxing = "ไม่พบข้อมูลนักมวยสำหรับเลขบัตรประชาชนนี้";
        }

        // Fetch data from family table
        $sql_family = "SELECT * FROM family WHERE identification_card_number_to_family = :id_card";
        $stmt_family = $pdo->prepare($sql_family);
        $stmt_family->execute(['id_card' => $identification_card_number]);
        $data_family = $stmt_family->fetch(PDO::FETCH_ASSOC);

        if ($data_family) {
            // --- ส่วนที่แก้ไขเพิ่มเติม: ดึงข้อมูลพี่น้องจากฐานข้อมูล ---
            $sql_siblings = "SELECT * FROM siblings WHERE family_id = :family_id";
            $stmt_siblings = $pdo->prepare($sql_siblings);
            $stmt_siblings->execute(['family_id' => $data_family['id']]);
            $siblings_data = $stmt_siblings->fetchAll(PDO::FETCH_ASSOC);
            // ---------------------------------------------
        } else {
            // If family data doesn't exist, use data from sports_boxing as default
            $data_family = [
                'prefix_to_family' => $data_boxing['prefix_th'] ?? '',
                'fname_to_family' => $data_boxing['fname_th'] ?? '',
                'lname_to_family' => $data_boxing['lname_th'] ?? '',
                'identification_card_number_to_family' => $data_boxing['identification_card_number'] ?? ''
            ];
        }


    } catch (Exception $e) {
        $message_family = "เกิดข้อผิดพลาดในการดึงข้อมูล: " . $e->getMessage();
    }
} else {
    $message_family = "กรุณาเลือกนักมวยก่อนเพื่อแก้ไขข้อมูล";
}

// Check for status messages from the redirect
if (isset($_GET['status']) && $_GET['status'] === 'success_family') {
    $message_family = "ข้อมูลครอบครัวถูกบันทึกเรียบร้อยแล้ว!";
}

// Ensure $data_family is an array to prevent errors later
if (!is_array($data_family)) {
    $data_family = [];
}

// Ensure $data_boxing is an array to prevent errors later
if (!is_array($data_boxing)) {
    $data_boxing = [];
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
            if (currentPageUrl.includes(link.href)) {
                navLinks.forEach(item => item.classList.remove('active'));
                link.classList.add('active');
            }
        });

        if (currentPageUrl.includes('profile.php')) {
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
                    <div id="nickname-display" class="mt-4 fs-3">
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
                                href="edit_profile.php?id_card=<?php echo htmlspecialchars($identification_card_number); ?>">
                                <i class="fas fa-user"></i>
                                <span>Profile</span>
                            </a>
                        </li>
                        <li class="nav-item mb-4">
                            <a class="my-nav-link d-flex align-items-center gap-2 text-white rounded-2 active"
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


                        <?php if (isset($message_family) && !empty($message_family)): ?>
                            <div class="alert alert-info mt-3" role="alert">
                                <?php echo htmlspecialchars($message_family); ?>
                            </div>
                        <?php endif; ?>

                        <div class="form-section">
                            <form id="familyForm" method="POST" action="">
                                <input type="hidden" name="form_type" value="family" />
                                <input type="hidden" name="id"
                                    value="<?php echo htmlspecialchars($data_family['id'] ?? ''); ?>" />

                                <div class="d-flex justify-content-end mt-3">
                                    <button class="btn btn-secondary me-2">Edit</button>
                                    <button type="submit" form="familyForm" class="btn btn-primary"
                                        id="saveButton">Save</button>
                                </div>
                                <hr>
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <label class="form-label">คำนำหน้าชื่อ</label>
                                        <select class="form-select" name="prefix_to_family">
                                            <option value="" disabled selected>เลือก</option>
                                            <option value="ด.ช." <?php echo (isset($data_family['prefix_to_family']) && $data_family['prefix_to_family'] == 'ด.ช.') ? 'selected' : ''; ?>>ด.ช.
                                            </option>
                                            <option value="ด.ญ." <?php echo (isset($data_family['prefix_to_family']) && $data_family['prefix_to_family'] == 'ด.ญ.') ? 'selected' : ''; ?>>ด.ญ.
                                            </option>
                                            <option value="นาย" <?php echo (isset($data_family['prefix_to_family']) && $data_family['prefix_to_family'] == 'นาย') ? 'selected' : ''; ?>>นาย
                                            </option>
                                            <option value="นาง" <?php echo (isset($data_family['prefix_to_family']) && $data_family['prefix_to_family'] == 'นาง') ? 'selected' : ''; ?>>นาง
                                            </option>
                                            <option value="นางสาว" <?php echo (isset($data_family['prefix_to_family']) && $data_family['prefix_to_family'] == 'นางสาว') ? 'selected' : ''; ?>>
                                                นางสาว</option>
                                            <option value="ว่าที่ร้อยตรี" <?php echo (isset($data_family['prefix_to_family']) && $data_family['prefix_to_family'] == 'ว่าที่ร้อยตรี') ? 'selected' : ''; ?>>ว่าที่ร้อยตรี</option>
                                            <option value="ว่าที่ร้อยตรีหญิง" <?php echo (isset($data_family['prefix_to_family']) && $data_family['prefix_to_family'] == 'ว่าที่ร้อยตรีหญิง') ? 'selected' : ''; ?>>ว่าที่ร้อยตรีหญิง</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">ชื่อ</label>
                                        <input type="text" class="form-control" name="fname_to_family"
                                            value="<?php echo htmlspecialchars($data_family['fname_to_family'] ?? ''); ?>" />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">นามสกุล</label>
                                        <input type="text" class="form-control" name="lname_to_family"
                                            value="<?php echo htmlspecialchars($data_family['lname_to_family'] ?? ''); ?>" />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">เลขบัตรประจำตัวประชาชน</label>
                                        <input type="text" class="form-control"
                                            name="identification_card_number_to_family"
                                            value="<?php echo htmlspecialchars($data_family['identification_card_number_to_family'] ?? ''); ?>" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">จำนวนสมาชิกในครอบครัว</label>
                                        <input type="number" class="form-control" name="family_members_count"
                                            value="<?php echo htmlspecialchars($data_family['family_members_count'] ?? ''); ?>" />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">เป็นบุตรคนที่</label>
                                        <input type="number" class="form-control" name="child_number"
                                            value="<?php echo htmlspecialchars($data_family['child_number'] ?? ''); ?>" />
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">สถานะภาพการสมรสของบิดามารดา</label>
                                    <select class="form-select" name="parents_marital_status">
                                        <option value="" disabled selected>เลือกสถานะ</option>
                                        <option value="อยู่ด้วยกัน" <?php echo (isset($data_family['parents_marital_status']) && $data_family['parents_marital_status'] == 'อยู่ด้วยกัน') ? 'selected' : ''; ?>>อยู่ด้วยกัน</option>
                                        <option value="แยกกันอยู่" <?php echo (isset($data_family['parents_marital_status']) && $data_family['parents_marital_status'] == 'แยกกันอยู่') ? 'selected' : ''; ?>>
                                            แยกกันอยู่</option>
                                        <option value="หย่าร้าง" <?php echo (isset($data_family['parents_marital_status']) && $data_family['parents_marital_status'] == 'หย่าร้าง') ? 'selected' : ''; ?>>
                                            หย่าร้าง</option>
                                        <option value="บิดาถึงแก่กรรม" <?php echo (isset($data_family['parents_marital_status']) && $data_family['parents_marital_status'] == 'บิดาถึงแก่กรรม') ? 'selected' : ''; ?>>บิดาถึงแก่กรรม</option>
                                        <option value="มารดาถึงแก่กรรม" <?php echo (isset($data_family['parents_marital_status']) && $data_family['parents_marital_status'] == 'มารดาถึงแก่กรรม') ? 'selected' : ''; ?>>มารดาถึงแก่กรรม</option>
                                        <option value="บิดามารดาถึงแก่กรรม" <?php echo (isset($data_family['parents_marital_status']) && $data_family['parents_marital_status'] == 'บิดามารดาถึงแก่กรรม') ? 'selected' : ''; ?>>บิดามารดาถึงแก่กรรม</option>
                                    </select>
                                </div>

                                <h5 class="section-header" onclick="toggleSection('father-info')">
                                    <i class="fas fa-male"></i> ข้อมูลบิดา
                                </h5>
                                <div id="father-info" class="section-content">
                                    <hr>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label class="form-label">คำนำหน้า</label>
                                            <select class="form-select" name="father_title">
                                                <option value="" disabled selected>เลือก</option>
                                                <option value="นาย" <?php echo (isset($data_family['father_title']) && $data_family['father_title'] == 'นาย') ? 'selected' : ''; ?>>นาย
                                                </option>
                                                <option value="ว่าที่ร้อยตรี" <?php echo (isset($data_family['father_title']) && $data_family['father_title'] == 'ว่าที่ร้อยตรี') ? 'selected' : ''; ?>>ว่าที่ร้อยตรี</option>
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
                                        <div class="col-md-6">
                                            <label class="form-label">เบอร์โทรศัพท์</label>
                                            <input type="tel" class="form-control" name="father_phone"
                                                value="<?php echo htmlspecialchars($data_family['father_phone'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">เลขบัตรประจำตัวประชาชน</label>
                                            <input type="text" class="form-control" name="father_id_card"
                                                value="<?php echo htmlspecialchars($data_family['father_id_card'] ?? ''); ?>" />
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">อาชีพ</label>
                                            <input type="text" class="form-control" name="father_occupation"
                                                value="<?php echo htmlspecialchars($data_family['father_occupation'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">การศึกษา</label>
                                            <input type="text" class="form-control" name="father_education"
                                                value="<?php echo htmlspecialchars($data_family['father_education'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">รายได้ต่อเดือน</label>
                                            <input type="number" class="form-control" name="father_monthly_income"
                                                value="<?php echo htmlspecialchars($data_family['father_monthly_income'] ?? ''); ?>" />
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
                                                <select class="form-control" name="father_province" id="father_province">
                                                    <option value="">เลือกจังหวัด</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">อำเภอ/เขต</label>
                                                <select class="form-control" name="father_district" id="father_district">
                                                    <option value="">เลือกอำเภอ/เขต</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <label class="form-label">ตำบล/แขวง</label>
                                                <select class="form-control" name="father_subdistrict" id="father_subdistrict">
                                                    <option value="">เลือกตำบล/แขวง</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
            <label class="form-label">ตรอก/ซอย</label>
            <input type="text" class="form-control" name="father_trok_soi"
                value="<?php echo htmlspecialchars($data_family['father_trok_soi'] ?? ''); ?>" />
        </div>
        <div class="col-md-3">
            <label class="form-label">ถนน</label>
            <input type="text" class="form-control" name="father_road"
                value="<?php echo htmlspecialchars($data_family['father_road'] ?? ''); ?>" />
        </div>
                                            <div class="col-md-3">
                                                <label class="form-label">รหัสไปรษณีย์</label>
                                                <select type="text" class="form-control" name="father_zipcode" id="father_zipcode">
                                                    <option value="">เลือกรหัสไปรษณีย์</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <h5 class="section-header" onclick="toggleSection('mother-info')">
                                    <i class="fas fa-female"></i> ข้อมูลมารดา
                                </h5>
                                <div id="mother-info" class="section-content">
                                    <hr>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label class="form-label">คำนำหน้า</label>
                                            <select class="form-select" name="mother_title">
                                                <option value="" disabled selected>เลือก</option>
                                                <option value="นาง" <?php echo (isset($data_family['mother_title']) && $data_family['mother_title'] == 'นาง') ? 'selected' : ''; ?>>นาง
                                                </option>
                                                <option value="นางสาว" <?php echo (isset($data_family['mother_title']) && $data_family['mother_title'] == 'นางสาว') ? 'selected' : ''; ?>>
                                                    นางสาว</option>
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
                                        <div class="col-md-6">
                                            <label class="form-label">เบอร์โทรศัพท์</label>
                                            <input type="tel" class="form-control" name="mother_phone"
                                                value="<?php echo htmlspecialchars($data_family['mother_phone'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">เลขบัตรประจำตัวประชาชน</label>
                                            <input type="text" class="form-control" name="mother_id_card"
                                                value="<?php echo htmlspecialchars($data_family['mother_id_card'] ?? ''); ?>" />
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">อาชีพ</label>
                                            <input type="text" class="form-control" name="mother_occupation"
                                                value="<?php echo htmlspecialchars($data_family['mother_occupation'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">การศึกษา</label>
                                            <input type="text" class="form-control" name="mother_education"
                                                value="<?php echo htmlspecialchars($data_family['mother_education'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">รายได้ต่อเดือน</label>
                                            <input type="number" class="form-control" name="mother_monthly_income"
                                                value="<?php echo htmlspecialchars($data_family['mother_monthly_income'] ?? ''); ?>" />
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
                                                <select class="form-control" name="mother_province" id="mother_province">
                                                    <option value="">เลือกจังหวัด</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">อำเภอ/เขต</label>
                                                <select class="form-control" name="mother_district" id="mother_district">
                                                    <option value="">เลือกอำเภอ/เขต</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <label class="form-label">ตำบล/แขวง</label>
                                                <select class="form-control" name="mother_subdistrict" id="mother_subdistrict">
                                                    <option value="">เลือกตำบล/แขวง</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
            <label class="form-label">ตรอก/ซอย</label>
            <input type="text" class="form-control" name="mother_trok_soi"
                value="<?php echo htmlspecialchars($data_family['mother_trok_soi'] ?? ''); ?>" />
        </div>
        <div class="col-md-3">
            <label class="form-label">ถนน</label>
            <input type="text" class="form-control" name="mother_road"
                value="<?php echo htmlspecialchars($data_family['mother_road'] ?? ''); ?>" />
        </div>
                                            <div class="col-md-3">
                                                <label class="form-label">รหัสไปรษณีย์</label>
                                                <select class="form-control" name="mother_zipcode" id="mother_zipcode">
                                                    <option value="">เลือกรหัสไปรษณีย์</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <h5 class="section-header" onclick="toggleSection('guardian-info')">
                                    <i class="fas fa-user-shield"></i> ข้อมูลผู้ปกครอง
                                </h5>
                                <div id="guardian-info" class="section-content">
                                    <hr>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">ความสัมพันธ์กับผู้ปกครอง</label>
                                            <input type="text" class="form-control" name="guardian_relationship"
                                                value="<?php echo htmlspecialchars($data_family['guardian_relationship'] ?? ''); ?>" />
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label class="form-label">คำนำหน้า</label>
                                            <select class="form-select" name="guardian_title">
                                                <option value="" disabled selected>เลือก</option>
                                                <option value="นาย" <?php echo (isset($data_family['guardian_title']) && $data_family['guardian_title'] == 'นาย') ? 'selected' : ''; ?>>นาย
                                                </option>
                                                <option value="นาง" <?php echo (isset($data_family['guardian_title']) && $data_family['guardian_title'] == 'นาง') ? 'selected' : ''; ?>>นาง
                                                </option>
                                                <option value="นางสาว" <?php echo (isset($data_family['guardian_title']) && $data_family['guardian_title'] == 'นางสาว') ? 'selected' : ''; ?>>
                                                    นางสาว</option>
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
                                        <div class="col-md-6">
                                            <label class="form-label">เบอร์โทรศัพท์</label>
                                            <input type="tel" class="form-control" name="guardian_phone"
                                                value="<?php echo htmlspecialchars($data_family['guardian_phone'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">เลขบัตรประจำตัวประชาชน</label>
                                            <input type="text" class="form-control" name="guardian_id_card"
                                                value="<?php echo htmlspecialchars($data_family['guardian_id_card'] ?? ''); ?>" />
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">อาชีพ</label>
                                            <input type="text" class="form-control" name="guardian_occupation"
                                                value="<?php echo htmlspecialchars($data_family['guardian_occupation'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">การศึกษา</label>
                                            <input type="text" class="form-control" name="guardian_education"
                                                value="<?php echo htmlspecialchars($data_family['guardian_education'] ?? ''); ?>" />
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">รายได้ต่อเดือน</label>
                                            <input type="number" class="form-control" name="guardian_monthly_income"
                                                value="<?php echo htmlspecialchars($data_family['guardian_monthly_income'] ?? ''); ?>" />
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
                                                <select class="form-control" name="guardian_province" id="guardian_province">
                                                    <option value="">เลือกจังหวัด</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">อำเภอ/เขต</label>
                                                <select class="form-control" name="guardian_district" id="guardian_district">
                                                    <option value="">เลือกอำเภอ/เขต</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <label class="form-label">ตำบล/แขวง</label>
                                                <select class="form-control" name="guardian_subdistrict" id="guardian_subdistrict">
                                                    <option value="">เลือกตำบล/แขวง</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
            <label class="form-label">ตรอก/ซอย</label>
            <input type="text" class="form-control" name="guardian_trok_soi"
                value="<?php echo htmlspecialchars($data_family['guardian_trok_soi'] ?? ''); ?>" />
        </div>
        <div class="col-md-3">
            <label class="form-label">ถนน</label>
            <input type="text" class="form-control" name="guardian_road"
                value="<?php echo htmlspecialchars($data_family['guardian_road'] ?? ''); ?>" />
        </div>
                                            <div class="col-md-3">
                                                <label class="form-label">รหัสไปรษณีย์</label>
                                                <select class="form-control" name="guardian_zipcode" id="guardian_zipcode">
                                                    <option value="">เลือกรหัสไปรษณีย์</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <h5 class="section-header" onclick="toggleSection('sibling-info')">
                                    <i class="fas fa-users"></i> ข้อมูลพี่น้อง
                                </h5>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
    <style>
        .section-content {
            display: none;
            overflow: hidden;
            transition: max-height 0.3s ease-in-out;
            max-height: 0;
        }

        .section-content.active {
            display: block;
            max-height: 1000px;
        }

        .section-header {
            font-size: 1.1rem;
            font-weight: 200;
            color: #333;
            cursor: pointer;
            user-select: none;
            display: flex;
            align-items: center;
        }

        .section-header {
            cursor: pointer;
            user-select: none;
            display: flex;
            align-items: center;
        }

        .section-header i {
            font-size: 1.1rem;
            margin-right: 15px;
        }

        .section-header .fa-male {
            color: #4A90E2;
        }

        .section-header .fa-female {
            color: #FF69B4;
        }

        .section-header .fa-user-shield {
            color: #50C878;
        }

        .section-header .fa-home {
            color: #FFD700;
        }
    </style>
    <script>
        function toggleSection(sectionId) {
            const section = document.getElementById(sectionId);
            const isActive = section.classList.contains('active');

            if (isActive) {
                section.classList.remove('active');
            } else {
                const allSections = document.querySelectorAll('.section-content.active');
                allSections.forEach(item => {
                    item.classList.remove('active');
                });
                section.classList.add('active');
            }
        }
    </script>

    <script>
    function makeList(selectElement, data, clear = true) {
        if (clear) {
            selectElement.innerHTML = '';
        }
        let html = '<option value="">เลือก</option>';
        data.forEach((element) => {
            html += `<option value="${element}">${element}</option>`;
        });
        selectElement.innerHTML += html;
    }

    function initAddressSelectors(prefix) {
        const provinceSelect = document.getElementById(prefix + '_province');
        const districtSelect = document.getElementById(prefix + '_district');
        const subdistrictSelect = document.getElementById(prefix + '_subdistrict');
        const zipcodeSelect = document.getElementById(prefix + '_zipcode');

        if (!provinceSelect || !districtSelect || !subdistrictSelect || !zipcodeSelect) {
            console.error(`Missing address elements for prefix: ${prefix}`);
            return;
        }

        let provinces = getProvinces();
        makeList(provinceSelect, provinces);
        
        const familyData = <?php echo json_encode($data_family); ?>;

        if (familyData[`${prefix}_province`]) {
            const currentProvince = familyData[`${prefix}_province`];
            const currentDistrict = familyData[`${prefix}_district`];
            const currentSubdistrict = familyData[`${prefix}_subdistrict`];
            const currentZipcode = familyData[`${prefix}_zipcode`]?.trim() || ''; // ใช้ optional chaining และ trim() เพื่อป้องกัน error

            // Populate and select province
            let provinceHtml = '<option value="">เลือก</option>';
            provinces.forEach((element) => {
                const selected = (element === currentProvince) ? 'selected' : '';
                provinceHtml += `<option value="${element}" ${selected}>${element}</option>`;
            });
            provinceSelect.innerHTML = provinceHtml;

            // Populate and select district
            let districts = getDistrict(currentProvince);
            let districtHtml = '<option value="">เลือก</option>';
            districts.forEach((element) => {
                const selected = (element === currentDistrict) ? 'selected' : '';
                districtHtml += `<option value="${element}" ${selected}>${element}</option>`;
            });
            districtSelect.innerHTML = districtHtml;

            // Populate and select subdistrict
            let subdistricts = getSubDistrict(currentProvince, currentDistrict);
            let subdistrictHtml = '<option value="">เลือก</option>';
            subdistricts.forEach((element) => {
                const selected = (element === currentSubdistrict) ? 'selected' : '';
                subdistrictHtml += `<option value="${element}" ${selected}>${element}</option>`;
            });
            subdistrictSelect.innerHTML = subdistrictHtml;

            // Populate zipcode dropdown and then set the value directly
            const zipcodes = getZipcode(currentProvince, currentDistrict);
            makeList(zipcodeSelect, zipcodes);
            
            if (zipcodeSelect.querySelector(`option[value="${currentZipcode}"]`)) {
                zipcodeSelect.value = currentZipcode;
            }

        } else {
            districtSelect.disabled = true;
            subdistrictSelect.disabled = true;
            zipcodeSelect.disabled = true;
        }
        
        provinceSelect.addEventListener('change', () => {
            const selectedProvince = provinceSelect.value;
            if (selectedProvince) {
                let districts = getDistrict(selectedProvince);
                makeList(districtSelect, districts);
                makeList(subdistrictSelect, []);
                makeList(zipcodeSelect, []);
                districtSelect.disabled = false;
                subdistrictSelect.disabled = true;
                zipcodeSelect.disabled = true;
            } else {
                makeList(districtSelect, []);
                makeList(subdistrictSelect, []);
                makeList(zipcodeSelect, []);
                districtSelect.disabled = true;
                subdistrictSelect.disabled = true;
                zipcodeSelect.disabled = true;
            }
        });

        districtSelect.addEventListener('change', () => {
            const selectedProvince = provinceSelect.value;
            const selectedDistrict = districtSelect.value;
            if (selectedProvince && selectedDistrict) {
                let subdistricts = getSubDistrict(selectedProvince, selectedDistrict);
                let zipcodes = getZipcode(selectedProvince, selectedDistrict);
                makeList(subdistrictSelect, subdistricts);
                makeList(zipcodeSelect, zipcodes);
                subdistrictSelect.disabled = false;
                zipcodeSelect.disabled = false;
            } else {
                makeList(subdistrictSelect, []);
                makeList(zipcodeSelect, []);
                subdistrictSelect.disabled = true;
                zipcodeSelect.disabled = true;
            }
        });
    }

    document.addEventListener("DOMContentLoaded", function () {
        initAddressSelectors('father');
        initAddressSelectors('mother');
        initAddressSelectors('guardian');
    });
</script>

</body>
</html>