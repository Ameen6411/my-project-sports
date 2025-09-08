<?php
require_once __DIR__ . '/../connect/connect.php';

// Handle form submission (Create or Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $fields = [
            'image','nickname', 'nickname_th', 'status', 'prefix', 'name_th', 'middle_name',
            'name_en', 'nickname_en', 'phone', 'identification_card_number',
            'nationality', 'ethnicity', 'religion', 'birthday',
            'birth_hospital', 'birth_group', 'birth_district', 'birth_province',
            'blood_group', 'congenital_disease', 'lnjury_history', 'drug_allergy',
            'home_number', 'group', 'province', 'district', 'subdistrict', 'zipcode',
            'current_home_number', 'current_group', 'current_province', 'current_district',
            'current_subdistrict', 'current_zipcode', 'education_status',
            'current_educational_level', 'current_educational_institution',
            'current_elementary_school', 'current_elementary_gpa',
            'current_middle_school', 'current_middle_school_gpa',
            'current_high_school', 'current_study_high_school_plan',
            'current_high_school_gpa', 'graduated_level', 'end_educational',
            'graduated_year', 'graduated_gpa', 'elementary_school',
            'elementary_gpa', 'middle_school', 'middle_school_gpa',
            'high_school', 'study_high_school_plan', 'high_school_gpa',
            'bachelor_gpa', 'talent'
        ];

        $form_data = [];
        foreach ($fields as $field) {
            $form_data[$field] = $_POST[$field] ?? null;
        }

        $id = $_POST['id'] ?? null;

        if ($id) {
            // Update an existing record
            $set_clause = implode(', ', array_map(fn($field) => "`$field` = :$field", $fields));
            $sql = "UPDATE sports_people SET $set_clause, `updated_at` = NOW() WHERE `id` = :id";
            $stmt = $pdo->prepare($sql);
            $form_data['id'] = $id;
            $stmt->execute($form_data);
            $message = "ข้อมูลอัปเดตเรียบร้อยแล้ว!";
        } else {
            // Create a new record
            $columns = implode(', ', array_map(fn($field) => "`$field`", $fields));
            $placeholders = implode(', ', array_map(fn($field) => ":$field", $fields));
            $sql = "INSERT INTO sports_people ($columns, `created_at`, `updated_at`) VALUES ($placeholders, NOW(), NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($form_data);
            $message = "ข้อมูลถูกบันทึกเรียบร้อยแล้ว!";
        }
    } catch (Exception $e) {
        $message = "เกิดข้อผิดพลาด: " . $e->getMessage();
    }
}

// Fetch data for the form (for editing)
$data = [];
$id_to_edit = $_GET['id'] ?? null; // Get ID from URL parameter

if ($id_to_edit) {
    try {
        $sql = "SELECT * FROM sports_people WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id_to_edit]);
        $data = $stmt->fetch();
        if (!$data) {
            $message = "ไม่พบข้อมูลสำหรับ ID นี้";
        }
    } catch (Exception $e) {
        $message = "เกิดข้อผิดพลาดในการดึงข้อมูล: " . $e->getMessage();
    }
}

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>profile</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="../css/page/layout.css" />
    <link rel="stylesheet" href="../css/page/profile.css"/>
  </head>
  <body>
    <?php include '../bodybar/navbar.php'; ?>

    <div class="content">
      <div class="card-list-wrapper">
        <div class="row g-3">
          <!-- Sidebar -->
          <div class="col-md-3 menu-content text-center mt-6 d-none d-md-block">
            <div class="d-flex justify-content-center align-items-center">
              <div class="position-relative profile-container">
                <img
                  id="profile-image"
                  src="<?php echo htmlspecialchars($data['image'] ?? '../components/img/Profile01.jpg'); ?>"
                  alt="Profile"
                  class="img-fluid rounded-circle w-100 h-100 object-fit-cover"
                />
                <!-- Hidden file input -->
                <input type="file" id="image-upload" accept="image/*" style="display: none;">
                <span class="camera-icon" id="camera-icon">
                  <i class="fa fa-camera fs-5 text-secondary"></i>
                </span>
              </div>
            </div>
            <div id="nickname-display" class="mt-4 fs-3" contenteditable="true"><?php echo htmlspecialchars($data['nickname'] ?? 'ฉายา'); ?></div>
            <div class="d-flex justify-content-center mt-2">
              <select id="status-select" class="form-select form-select-sm text-secondary w-auto" aria-label="เลือกสถานะ">
                  <option selected>สถานะ</option>
                  <option value="out" <?php echo (isset($data['status']) && $data['status'] == 'out') ? 'selected' : ''; ?>>ออกจากค่าย</option>
                  <option value="in" <?php echo (isset($data['status']) && $data['status'] == 'in') ? 'selected' : ''; ?>>อยู่ในค่าย</option>
              </select>
            </div>
            <hr />
            <ul class="nav flex-column text-start ">
              <li class="nav-item mb-4 mt-3">
                <a
                  class="my-nav-link d-flex align-items-center gap-2 text-white rounded-2 active"
                  href=""
                >
                  <i class="fas fa-user"></i>
                  <span>Profile</span>
                </a>
              </li>
              <li class="nav-item mb-4">
                <a
                  class="my-nav-link d-flex align-items-center gap-2 text-white rounded-2"
                  href="family.html"
                >
                  <i class="fas fa-users"></i>
                  <span>Family</span>
                </a>
              </li>
              <li class="nav-item">
                <a
                  class="my-nav-link d-flex align-items-center gap-2 text-white rounded-2"
                  href="inbody.html"
                >
                  <i class="fas fa-child"></i>
                  <span>InBody</span>
                </a>
              </li>
            </ul>
          </div>

          <!-- Dropdown (Mobile) -->
          <div class="d-block d-md-none px-4 mb-3">
            <select
              class="form-select bg-secondary text-white"
              id="tabSelector"
              onchange="switchTab(this.value)"
            >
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

          <!-- Main Content -->
          <div class="col-12 col-md-9">
            <div class="border border-secondary rounded-4 p-3">
              <div class="d-flex justify-content-end mt-3">
                <button class="btn btn-secondary me-2">Edit</button>
                <button type="submit" form="profileForm" class="btn btn-primary" id="saveButton">Save</button>
              </div>

              <!-- Message from server -->
              <?php if (isset($message)): ?>
                <div class="alert alert-info mt-3" role="alert">
                  <?php echo $message; ?>
                </div>
              <?php endif; ?>

              <div class="form-section">
                <form id="profileForm" method="POST" action="">
                    <!-- Hidden fields for data from the header -->
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($data['id'] ?? ''); ?>" />
                    <input type="hidden" name="image" id="image-input" value="<?php echo htmlspecialchars($data['image'] ?? ''); ?>" />
                    <input type="hidden" name="nickname" id="nickname-input" value="<?php echo htmlspecialchars($data['nickname'] ?? ''); ?>" />
                    <input type="hidden" name="status" id="status-input" value="<?php echo htmlspecialchars($data['status'] ?? ''); ?>" />

                    <!-- Personal Information Section -->
                    <h5 class="mt-4 mb-3">ข้อมูลส่วนตัว</h5>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">คำนำหน้าชื่อ</label>
                            <input type="text" class="form-control" name="prefix" value="<?php echo htmlspecialchars($data['prefix'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ชื่อภาษาไทย</label>
                            <input type="text" class="form-control" name="name_th" value="<?php echo htmlspecialchars($data['name_th'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ชื่อเล่นภาษาไทย</label>
                            <input type="text" class="form-control" name="nickname_th" value="<?php echo htmlspecialchars($data['nickname_th'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ชื่อภาษาอังกฤษ</label>
                            <input type="text" class="form-control" name="name_en" value="<?php echo htmlspecialchars($data['name_en'] ?? ''); ?>" />
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">ชื่อกลาง</label>
                            <input type="text" class="form-control" name="middle_name" value="<?php echo htmlspecialchars($data['middle_name'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ชื่อเล่นภาษาอังกฤษ</label>
                            <input type="text" class="form-control" name="nickname_en" value="<?php echo htmlspecialchars($data['nickname_en'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">เบอร์โทรศัพท์</label>
                            <input type="text" class="form-control" name="phone" value="<?php echo htmlspecialchars($data['phone'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">เลขบัตรประชาชน</label>
                            <input type="text" class="form-control" name="identification_card_number" value="<?php echo htmlspecialchars($data['identification_card_number'] ?? ''); ?>" />
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">สัญชาติ</label>
                            <input type="text" class="form-control" name="nationality" value="<?php echo htmlspecialchars($data['nationality'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">เชื้อชาติ</label>
                            <input type="text" class="form-control" name="ethnicity" value="<?php echo htmlspecialchars($data['ethnicity'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ศาสนา</label>
                            <input type="text" class="form-control" name="religion" value="<?php echo htmlspecialchars($data['religion'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">วันเกิด</label>
                            <input type="date" class="form-control" name="birthday" value="<?php echo htmlspecialchars($data['birthday'] ?? ''); ?>" />
                        </div>
                    </div>

                    <!-- Birthplace and Health Information -->
                    <h5 class="mt-5 mb-3">ข้อมูลการเกิดและสุขภาพ</h5>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">โรงพยาบาลที่เกิด</label>
                            <input type="text" class="form-control" name="birth_hospital" value="<?php echo htmlspecialchars($data['birth_hospital'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">หมู่ที่ (เกิด)</label>
                            <input type="text" class="form-control" name="birth_group" value="<?php echo htmlspecialchars($data['birth_group'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">อำเภอ (เกิด)</label>
                            <input type="text" class="form-control" name="birth_district" value="<?php echo htmlspecialchars($data['birth_district'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">จังหวัด (เกิด)</label>
                            <input type="text" class="form-control" name="birth_province" value="<?php echo htmlspecialchars($data['birth_province'] ?? ''); ?>" />
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">กรุ๊ปเลือด</label>
                            <select class="form-select" name="blood_group">
                                <option value="" disabled selected>เลือกกรุ๊ปเลือด</option>
                                <option value="A" <?php echo ($data['blood_group'] ?? '') == 'A' ? 'selected' : ''; ?>>A</option>
                                <option value="B" <?php echo ($data['blood_group'] ?? '') == 'B' ? 'selected' : ''; ?>>B</option>
                                <option value="AB" <?php echo ($data['blood_group'] ?? '') == 'AB' ? 'selected' : ''; ?>>AB</option>
                                <option value="O" <?php echo ($data['blood_group'] ?? '') == 'O' ? 'selected' : ''; ?>>O</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ประวัติการบาดเจ็บ</label>
                            <input type="text" class="form-control" name="lnjury_history" value="<?php echo htmlspecialchars($data['lnjury_history'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">การแพ้ยา/อาหาร</label>
                            <input type="text" class="form-control" name="drug_allergy" value="<?php echo htmlspecialchars($data['drug_allergy'] ?? ''); ?>" />
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">โรคประจำตัว</label>
                        <textarea class="form-control" name="congenital_disease" rows="3"><?php echo htmlspecialchars($data['congenital_disease'] ?? ''); ?></textarea>
                    </div>

                    <!-- Address Section -->
                    <h5 class="mt-5 mb-3">ที่อยู่</h5>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">บ้านเลขที่ (ตามทะเบียนบ้าน)</label>
                            <input type="text" class="form-control" name="home_number" value="<?php echo htmlspecialchars($data['home_number'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">หมู่ที่</label>
                            <input type="text" class="form-control" name="group" value="<?php echo htmlspecialchars($data['group'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ตำบล</label>
                            <input type="text" class="form-control" name="subdistrict" value="<?php echo htmlspecialchars($data['subdistrict'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">อำเภอ</label>
                            <input type="text" class="form-control" name="district" value="<?php echo htmlspecialchars($data['district'] ?? ''); ?>" />
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">จังหวัด</label>
                            <input type="text" class="form-control" name="province" value="<?php echo htmlspecialchars($data['province'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">รหัสไปรษณีย์</label>
                            <input type="text" class="form-control" name="zipcode" value="<?php echo htmlspecialchars($data['zipcode'] ?? ''); ?>" />
                        </div>
                    </div>
                    
                    <h6 class="mt-4 mb-3">ที่อยู่ปัจจุบัน</h6>
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">บ้านเลขที่</label>
                            <input type="text" class="form-control" name="current_home_number" value="<?php echo htmlspecialchars($data['current_home_number'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">หมู่ที่</label>
                            <input type="text" class="form-control" name="current_group" value="<?php echo htmlspecialchars($data['current_group'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ตำบล</label>
                            <input type="text" class="form-control" name="current_subdistrict" value="<?php echo htmlspecialchars($data['current_subdistrict'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">อำเภอ</label>
                            <input type="text" class="form-control" name="current_district" value="<?php echo htmlspecialchars($data['current_district'] ?? ''); ?>" />
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">จังหวัด</label>
                            <input type="text" class="form-control" name="current_province" value="<?php echo htmlspecialchars($data['current_province'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">รหัสไปรษณีย์</label>
                            <input type="text" class="form-control" name="current_zipcode" value="<?php echo htmlspecialchars($data['current_zipcode'] ?? ''); ?>" />
                        </div>
                    </div>

                    <!-- Education Section -->
                    <h5 class="mt-5 mb-3">ข้อมูลการศึกษา</h5>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">สถานะการศึกษา</label>
                            <select class="form-select" name="education_status">
                                <option value="" disabled selected>เลือกสถานะ</option>
                                <option value="กำลังศึกษา" <?php echo ($data['education_status'] ?? '') == 'กำลังศึกษา' ? 'selected' : ''; ?>>กำลังศึกษา</option>
                                <option value="สำเร็จการศึกษา" <?php echo ($data['education_status'] ?? '') == 'สำเร็จการศึกษา' ? 'selected' : ''; ?>>สำเร็จการศึกษา</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ระดับศึกษาปัจจุบัน</label>
                            <input type="text" class="form-control" name="current_educational_level" value="<?php echo htmlspecialchars($data['current_educational_level'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">สถานศึกษาปัจจุบัน</label>
                            <input type="text" class="form-control" name="current_educational_institution" value="<?php echo htmlspecialchars($data['current_educational_institution'] ?? ''); ?>" />
                        </div>
                    </div>

                    <h6 class="mt-4 mb-3">ประวัติการศึกษา (กำลังศึกษา)</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">สถานศึกษาประถม</label>
                            <input type="text" class="form-control" name="current_elementary_school" value="<?php echo htmlspecialchars($data['current_elementary_school'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">เกรดเฉลี่ยประถม</label>
                            <input type="text" class="form-control" name="current_elementary_gpa" value="<?php echo htmlspecialchars($data['current_elementary_gpa'] ?? ''); ?>" />
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">สถานศึกษามัธยมต้น</label>
                            <input type="text" class="form-control" name="current_middle_school" value="<?php echo htmlspecialchars($data['current_middle_school'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">เกรดเฉลี่ยมัธยมต้น</label>
                            <input type="text" class="form-control" name="current_middle_school_gpa" value="<?php echo htmlspecialchars($data['current_middle_school_gpa'] ?? ''); ?>" />
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">สถานศึกษามัธยมปลาย</label>
                            <input type="text" class="form-control" name="current_high_school" value="<?php echo htmlspecialchars($data['current_high_school'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">แผนการเรียนมัธยมปลาย</label>
                            <input type="text" class="form-control" name="current_study_high_school_plan" value="<?php echo htmlspecialchars($data['current_study_high_school_plan'] ?? ''); ?>" />
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label">เกรดเฉลี่ยมัธยมปลาย</label>
                            <input type="text" class="form-control" name="current_high_school_gpa" value="<?php echo htmlspecialchars($data['current_high_school_gpa'] ?? ''); ?>" />
                        </div>
                    </div>
                    
                    <h6 class="mt-4 mb-3">ประวัติการศึกษา (สำเร็จการศึกษา)</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">ระดับที่สำเร็จการศึกษา</label>
                            <input type="text" class="form-control" name="graduated_level" value="<?php echo htmlspecialchars($data['graduated_level'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">สถานศึกษาที่สำเร็จการศึกษา</label>
                            <input type="text" class="form-control" name="end_educational" value="<?php echo htmlspecialchars($data['end_educational'] ?? ''); ?>" />
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">ปีที่สำเร็จการศึกษา</label>
                            <input type="text" class="form-control" name="graduated_year" value="<?php echo htmlspecialchars($data['graduated_year'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">เกรดเฉลี่ยล่าสุด</label>
                            <input type="text" class="form-control" name="graduated_gpa" value="<?php echo htmlspecialchars($data['graduated_gpa'] ?? ''); ?>" />
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">สถานศึกษาประถม</label>
                            <input type="text" class="form-control" name="elementary_school" value="<?php echo htmlspecialchars($data['elementary_school'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">เกรดเฉลี่ยประถม</label>
                            <input type="text" class="form-control" name="elementary_gpa" value="<?php echo htmlspecialchars($data['elementary_gpa'] ?? ''); ?>" />
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">สถานศึกษามัธยมต้น</label>
                            <input type="text" class="form-control" name="middle_school" value="<?php echo htmlspecialchars($data['middle_school'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">เกรดเฉลี่ยมัธยมต้น</label>
                            <input type="text" class="form-control" name="middle_school_gpa" value="<?php echo htmlspecialchars($data['middle_school_gpa'] ?? ''); ?>" />
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">สถานศึกษามัธยมปลาย</label>
                            <input type="text" class="form-control" name="high_school" value="<?php echo htmlspecialchars($data['high_school'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">แผนการเรียนมัธยมปลาย</label>
                            <input type="text" class="form-control" name="study_high_school_plan" value="<?php echo htmlspecialchars($data['study_high_school_plan'] ?? ''); ?>" />
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">เกรดเฉลี่ยมัธยมปลาย</label>
                            <input type="text" class="form-control" name="high_school_gpa" value="<?php echo htmlspecialchars($data['high_school_gpa'] ?? ''); ?>" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">เกรดเฉลี่ยปริญญาตรี</label>
                            <input type="text" class="form-control" name="bachelor_gpa" value="<?php echo htmlspecialchars($data['bachelor_gpa'] ?? ''); ?>" />
                        </div>
                    </div>

                    <!-- Talent Section -->
                    <h5 class="mt-5 mb-3">ความสามารถพิเศษ</h5>
                    <hr>
                    <div class="mb-3">
                        <label class="form-label">ความสามารถพิเศษ</label>
                        <input type="text" class="form-control" name="talent" value="<?php echo htmlspecialchars($data['talent'] ?? ''); ?>" />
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
        document.getElementById('saveButton').addEventListener('click', function(event) {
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
        // Add event listener for camera icon click
        document.getElementById('camera-icon').addEventListener('click', function() {
            document.getElementById('image-upload').click();
        });

        // Add event listener for file input change
        document.getElementById('image-upload').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const profileImage = document.getElementById('profile-image');
                    profileImage.src = e.target.result;
                    // Update the hidden input field for form submission
                    document.getElementById('image-input').value = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
  </body>
</html>
