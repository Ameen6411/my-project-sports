<?php
require_once __DIR__ . '/../connect/connect.php';
include '../bodybar/navbar.php';

// --- Handle form submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST[''] ?? null;
    if ($id && isset($_POST['form_type'])) {
        try {
            // Check if the form is for family data
            if ($_POST['form_type'] === 'family') {
                $fields_family = [
                    'identification_card_number_to_family', 'prefix_to_family', 'fname_to_family', 'lname_to_family',
                    'residence_with_family', 'family_members_count', 'child_number', 'parents_marital_status',
                    'father_title', 'father_name', 'father_surname', 'father_age', 'father_phone', 'father_id_card',
                    'father_dob', 'father_education', 'father_occupation', 'father_monthly_income', 'father_annual_income',
                    'father_address_number', 'father_moo', 'father_province', 'father_district', 'father_subdistrict', 'father_zipcode',
                    'mother_title', 'mother_name', 'mother_surname', 'mother_age', 'mother_phone', 'mother_id_card',
                    'mother_dob', 'mother_education', 'mother_occupation', 'mother_monthly_income', 'mother_annual_income',
                    'mother_address_number', 'mother_moo', 'mother_province', 'mother_district', 'mother_subdistrict', 'mother_zipcode',
                    'guardian_relationship', 'guardian_title', 'guardian_name', 'guardian_surname', 'guardian_age',
                    'guardian_phone', 'guardian_id_card', 'guardian_dob', 'guardian_education', 'guardian_occupation',
                    'guardian_monthly_income', 'guardian_annual_income', 'guardian_address_number', 'guardian_moo',
                    'guardian_province', 'guardian_district', 'guardian_subdistrict', 'guardian_zipcode'
                ];

                $update_sql = "UPDATE family SET " . implode(' = ?, ', $fields_family) . " = ? WHERE id = ?";
                $stmt_family = $pdo->prepare($update_sql);
                $values = [];
                foreach ($fields_family as $field) {
                    $values[] = $_POST[$field] ?? null;
                }
                $values[] = $id;
                $stmt_family->execute($values);

                // Handle siblings data
                $stmt_delete_siblings = $pdo->prepare("DELETE FROM siblings WHERE family_id = ?");
                $stmt_delete_siblings->execute([$id]);

                if (isset($_POST['siblings']) && is_array($_POST['siblings'])) {
                    $stmt_insert_sibling = $pdo->prepare(
                        "INSERT INTO siblings (family_id, title, name, surname, age, phone, id_card, dob, education, occupation, monthly_income, annual_income) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                    );
                    foreach ($_POST['siblings'] as $sibling) {
                        $stmt_insert_sibling->execute([
                            $id,
                            $sibling['title'] ?? null,
                            $sibling['name'] ?? null,
                            $sibling['surname'] ?? null,
                            $sibling['age'] ?? null,
                            $sibling['phone'] ?? null,
                            $sibling['id_card'] ?? null,
                            $sibling['dob'] ?? null,
                            $sibling['education'] ?? null,
                            $sibling['occupation'] ?? null,
                            $sibling['monthly_income'] ?? null,
                            $sibling['annual_income'] ?? null
                        ]);
                    }
                }

                header("Location: family.php?id=" . $id);
                exit;
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}

// Fetch existing data for the page
$id_to_edit = $_GET['id'] ?? null;
$data_family = [];
$siblings_data = [];

if ($id_to_edit) {
    try {
        // Fetch family data
        $stmt_family = $pdo->prepare("SELECT * FROM family WHERE id = ?");
        $stmt_family->execute([$id_to_edit]);
        $data_family = $stmt_family->fetch(PDO::FETCH_ASSOC);

        // Fetch boxing data
        $stmt_boxing = $pdo->prepare("SELECT * FROM boxing WHERE id = ?");
        $stmt_boxing->execute([$id_to_edit]);
        $data_boxing = $stmt_boxing->fetch(PDO::FETCH_ASSOC);

        // Fetch siblings data
        $stmt_siblings = $pdo->prepare("SELECT * FROM siblings WHERE family_id = ?");
        $stmt_siblings->execute([$id_to_edit]);
        $siblings_data = $stmt_siblings->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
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
            <button type="submit" form="familyForm" class="btn btn-primary" id="saveButton">Save</button>
        </div>

        <div class="form-section">
            <form id="familyForm" method="POST" action="">
                <input type="hidden" name="form_type" value="family" />
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($id_to_edit ?? ''); ?>" />

                <h5 class="section-header" onclick="toggleSection('i-info')">
                    <i class="fas fa-male"></i> ข้อมูลตนเอง
                </h5>
                <div id="i-info" class="section-content">
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">เลขบัตรประชาชน</label>
                            <input type="text" class="form-control" name="identification_card_number_to_family" value="<?php echo htmlspecialchars($data_family['identification_card_number_to_family'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">คำนำหน้าชื่อ</label>
                            <input type="text" class="form-control" name="prefix_to_family" value="<?php echo htmlspecialchars($data_family['prefix_to_family'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ชื่อ</label>
                            <input type="text" class="form-control" name="fname_to_family" value="<?php echo htmlspecialchars($data_family['fname_to_family'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">นามสกุล</label>
                            <input type="text" class="form-control" name="lname_to_family" value="<?php echo htmlspecialchars($data_family['lname_to_family'] ?? ''); ?>" />
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">อาศัยอยู่กับ</label>
                            <input type="text" class="form-control" name="residence_with_family" value="<?php echo htmlspecialchars($data_family['residence_with_family'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">จำนวนสมาชิกในครอบครัว</label>
                            <input type="number" class="form-control" name="family_members_count" value="<?php echo htmlspecialchars($data_family['family_members_count'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">เป็นบุตรคนที่</label>
                            <input type="number" class="form-control" name="child_number" value="<?php echo htmlspecialchars($data_family['child_number'] ?? ''); ?>" />
                        </div>
                    </div>
                </div>

                <h5 class="section-header" onclick="toggleSection('father-info')">
                    <i class="fas fa-male"></i> ข้อมูลบิดา
                </h5>
                <div id="father-info" class="section-content">
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">คำนำหน้าชื่อ</label>
                            <input type="text" class="form-control" name="father_title" value="<?php echo htmlspecialchars($data_family['father_title'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ชื่อ</label>
                            <input type="text" class="form-control" name="father_name" value="<?php echo htmlspecialchars($data_family['father_name'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">นามสกุล</label>
                            <input type="text" class="form-control" name="father_surname" value="<?php echo htmlspecialchars($data_family['father_surname'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">อายุ</label>
                            <input type="number" class="form-control" name="father_age" value="<?php echo htmlspecialchars($data_family['father_age'] ?? ''); ?>" />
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
                            <label class="form-label">คำนำหน้าชื่อ</label>
                            <input type="text" class="form-control" name="mother_title" value="<?php echo htmlspecialchars($data_family['mother_title'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ชื่อ</label>
                            <input type="text" class="form-control" name="mother_name" value="<?php echo htmlspecialchars($data_family['mother_name'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">นามสกุล</label>
                            <input type="text" class="form-control" name="mother_surname" value="<?php echo htmlspecialchars($data_family['mother_surname'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">อายุ</label>
                            <input type="number" class="form-control" name="mother_age" value="<?php echo htmlspecialchars($data_family['mother_age'] ?? ''); ?>" />
                        </div>
                    </div>
                    </div>

                <h5 class="section-header" onclick="toggleSection('guardian-info')">
                    <i class="fas fa-user-shield"></i> ข้อมูลผู้ปกครอง
                </h5>
                <div id="guardian-info" class="section-content">
                    <hr>
                    <div class="mb-3">
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <label class="form-label">ความสัมพันธ์</label>
                                <input type="text" class="form-control" name="guardian_relationship" value="<?php echo htmlspecialchars($data_family['guardian_relationship'] ?? ''); ?>" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">คำนำหน้าชื่อ</label>
                                <input type="text" class="form-control" name="guardian_title" value="<?php echo htmlspecialchars($data_family['guardian_title'] ?? ''); ?>" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">ชื่อ</label>
                                <input type="text" class="form-control" name="guardian_name" value="<?php echo htmlspecialchars($data_family['guardian_name'] ?? ''); ?>" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">นามสกุล</label>
                                <input type="text" class="form-control" name="guardian_surname" value="<?php echo htmlspecialchars($data_family['guardian_surname'] ?? ''); ?>" />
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
                                <option value="<?php echo $i; ?>" <?php echo (count($siblings_data) == $i) ? 'selected' : ''; ?>><?php echo $i; ?> คน</option>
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

        function renderSiblings(count) {
            siblingsContainer.innerHTML = "";
            for (let i = 1; i <= count; i++) {
                const siblingData = siblingsData[i - 1] || {};
                siblingsContainer.innerHTML += siblingFormTemplate(i, siblingData);
            }
        }

        siblingCountSelect.addEventListener("change", function () {
            const newCount = parseInt(this.value);
            renderSiblings(newCount);
        });

        const initialCount = siblingsData.length;
        if (siblingCountSelect.querySelector(`option[value="${initialCount}"]`)) {
            siblingCountSelect.value = initialCount;
        }
        renderSiblings(initialCount);

        function toggleSection(sectionId) {
            const section = document.getElementById(sectionId);
            const isActive = section.classList.contains('active');
            const allSections = document.querySelectorAll('.section-content');
            allSections.forEach(item => item.classList.remove('active'));
            if (!isActive) {
                section.classList.add('active');
            }
        }

        window.toggleSection = toggleSection;

        document.getElementById('saveButton').addEventListener('click', function (event) {
            event.preventDefault();
            document.getElementById('familyForm').submit();
        });
    });
</script>