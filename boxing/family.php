<?php
require_once __DIR__ . '/../connect/connect.php';
include '../bodybar/navbar.php';

// --- Handle form submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['form_type']) && $_POST['form_type'] === 'family') {
        try {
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

            // Build the INSERT SQL statement for the family table
            $placeholders = implode(', ', array_fill(0, count($fields_family), '?'));
            $insert_sql = "INSERT INTO family (" . implode(', ', $fields_family) . ") VALUES ($placeholders)";
            
            $stmt_family = $pdo->prepare($insert_sql);

            // Prepare values for insertion
            $values = [];
            foreach ($fields_family as $field) {
                $values[] = $_POST[$field] ?? null;
            }

            // Execute the INSERT statement for the family table
            $stmt_family->execute($values);

            // Get the last inserted ID to use as a foreign key for the siblings table
            $last_inserted_id = $pdo->lastInsertId();

            // Handle siblings data
            if ($last_inserted_id && isset($_POST['siblings']) && is_array($_POST['siblings'])) {
                $stmt_insert_sibling = $pdo->prepare(
                    "INSERT INTO siblings (family_id, title, name, surname, age, phone, id_card, dob, education, occupation, monthly_income, annual_income) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );
                foreach ($_POST['siblings'] as $sibling) {
                    $stmt_insert_sibling->execute([
                        $last_inserted_id,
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

            // Redirect to a success page or the new entry's edit page
            header("Location: family.php?id=" . $last_inserted_id);
            exit;

        } catch (PDOException $e) {
            // Handle database errors
            echo "Error: " . $e->getMessage();
        }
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
                    <div id="nickname-display" class="mt-4 fs-3">
                        ฉายา
                    </div>
                    <div class="d-flex justify-content-center mt-2">
                        <select id="status-select" class="form-select form-select-sm text-secondary w-auto"
                            aria-label="เลือกสถานะ">
                            <option selected>สถานะ</option>
                            <option value="out">ออกจากค่าย</option>
                            <option value="in">อยู่ในค่าย</option>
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
                                href="inbody.php">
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
            <button type="submit" form="familyForm" class="btn btn-primary" id="saveButton">Save</button>
        </div>

        <div class="form-section">
            <form id="familyForm" method="POST" action="">
                <input type="hidden" name="form_type" value="family" />

                <h5 class="section-header" onclick="toggleSection('i-info')">
                    <i class="fas fa-male"></i> ข้อมูลตนเอง
                </h5>
                <div id="i-info" class="section-content">
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">เลขบัตรประชาชน</label>
                            <input type="text" class="form-control" name="identification_card_number_to_family" />
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">คำนำหน้าชื่อ</label>
                            <input type="text" class="form-control" name="prefix_to_family" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ชื่อ</label>
                            <input type="text" class="form-control" name="fname_to_family" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">นามสกุล</label>
                            <input type="text" class="form-control" name="lname_to_family" />
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">อาศัยอยู่กับ</label>
                            <input type="text" class="form-control" name="residence_with_family" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">จำนวนสมาชิกในครอบครัว</label>
                            <input type="number" class="form-control" name="family_members_count" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">เป็นบุตรคนที่</label>
                            <input type="number" class="form-control" name="child_number" />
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
                            <input type="text" class="form-control" name="father_title" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ชื่อ</label>
                            <input type="text" class="form-control" name="father_name" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">นามสกุล</label>
                            <input type="text" class="form-control" name="father_surname" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">อายุ</label>
                            <input type="number" class="form-control" name="father_age" />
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
                            <input type="text" class="form-control" name="mother_title" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ชื่อ</label>
                            <input type="text" class="form-control" name="mother_name" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">นามสกุล</label>
                            <input type="text" class="form-control" name="mother_surname" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">อายุ</label>
                            <input type="number" class="form-control" name="mother_age" />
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
                                <input type="text" class="form-control" name="guardian_relationship" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">คำนำหน้าชื่อ</label>
                                <input type="text" class="form-control" name="guardian_title" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">ชื่อ</label>
                                <input type="text" class="form-control" name="guardian_name" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">นามสกุล</label>
                                <input type="text" class="form-control" name="guardian_surname" />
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
                                <option value="<?php echo $i; ?>"><?php echo $i; ?> คน</option>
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
    const siblingFormTemplate = (i) => `
        <div class="border rounded p-3 mb-3">
            <h6 class="text-dark">พี่น้องคนที่ ${i}</h6>
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label">คำนำหน้าชื่อ</label>
                    <select class="form-select" name="siblings[${i - 1}][title]">
                        <option value="" disabled selected>เลือก</option>
                        <option value="ด.ช.">ด.ช.</option>
                        <option value="ด.ญ.">ด.ญ.</option>
                        <option value="นาย">นาย</option>
                        <option value="นาง">นาง</option>
                        <option value="นางสาว">นางสาว</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">ชื่อ</label>
                    <input type="text" class="form-control" name="siblings[${i - 1}][name]" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">นามสกุล</label>
                    <input type="text" class="form-control" name="siblings[${i - 1}][surname]" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">อายุ</label>
                    <input type="number" class="form-control" name="siblings[${i - 1}][age]" />
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label">เบอร์โทรศัพท์</label>
                    <input type="text" class="form-control" name="siblings[${i - 1}][phone]" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">เลขบัตรประชาชน</label>
                    <input type="text" class="form-control" name="siblings[${i - 1}][id_card]" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">วันเกิด</label>
                    <input type="date" class="form-control" name="siblings[${i - 1}][dob]" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">ระดับการศึกษาสูงสุด</label>
                    <input type="text" class="form-control" name="siblings[${i - 1}][education]" />
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label">อาชีพ</label>
                    <input type="text" class="form-control" name="siblings[${i - 1}][occupation]" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">รายได้ / เดือน (บาท)</label>
                    <input type="number" class="form-control" name="siblings[${i - 1}][monthly_income]" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">รายได้ / ปี (บาท)</label>
                    <input type="number" class="form-control" name="siblings[${i - 1}][annual_income]" />
                </div>
            </div>
        </div>
    `;

    document.addEventListener("DOMContentLoaded", function () {
        const siblingCountSelect = document.getElementById("siblingCountSelect");
        const siblingsContainer = document.getElementById("siblingsContainer");

        function renderSiblings(count) {
            siblingsContainer.innerHTML = "";
            for (let i = 1; i <= count; i++) {
                siblingsContainer.innerHTML += siblingFormTemplate(i);
            }
        }

        siblingCountSelect.addEventListener("change", function () {
            const newCount = parseInt(this.value);
            renderSiblings(newCount);
        });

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
</body>
</html>