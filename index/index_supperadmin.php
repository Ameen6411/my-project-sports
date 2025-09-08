
<?php include '../bodybar/navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet"/>
  <link rel="stylesheet" href="../css/page/layout.css" />
  <link rel="stylesheet" href="../css/page/index.css" />
  <link rel="stylesheet" href="../css/page/permissions.css" />
</head>
<body>

<div class="content">
      <div class="card-list-wrapper">
        <div class="row mb-4">
          <div class="col-md-6 col-lg-4 mb-3">
            <div class="card shadow-sm text-center">
              <div class="card-body">
                <div
                  class="d-flex align-items-center justify-content-center mb-2"
                >
                  <i class="bi bi-people-fill card-icon text-primary"></i>
                  <h5 class="card-title mb-0">นักมวยทั้งหมด</h5>
                </div>
                <h3 class="text-success">35</h3>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-4 mb-3">
            <div class="card shadow-sm text-center">
              <div class="card-body">
                <div
                  class="d-flex align-items-center justify-content-center mb-2"
                >
                  <i class="bi bi-trophy-fill card-icon text-warning"></i>
                  <h5 class="card-title mb-0">แข่งขันที่ผ่านมา</h5>
                </div>
                <h3 class="text-danger">18 รายการ</h3>
              </div>
            </div>
          </div>
        </div>
        <div class="card shadow-sm">
          <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">
              <i class="bi bi-calendar3"></i> ตารางกิจกรรมการแข่งขัน
            </h5>
          </div>
          <div class="card-body">
            <div class="header-controls">
              <input
                type="month"
                class="form-control form-control-sm"
                style="width: auto"
              />

              <a
                href="#"
                class="btn btn-primary add-button"
                data-bs-toggle="modal"
                data-bs-target="#addModal"
              >
                <i class="fas fa-plus"></i> Add
              </a>
            </div>
            <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content shadow-lg rounded-4 border-0">
                  <div class="modal-header text-white rounded-top-4">
                    <h5 class="modal-title" id="addModalLabel">เพิ่มข้อมูลการแข่งขัน</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>

                  <div class="modal-body bg-light">
                    <form>
                      <div class="row g-4">
                        <div class="col-md-6">
                          <label class="form-label fw-bold">วันที่</label>
                          <input type="date" class="form-control rounded-pill shadow-sm" required>
                        </div>
                        <div class="col-md-6">
                          <label class="form-label fw-bold">เวลา</label>
                          <input type="time" class="form-control rounded-pill shadow-sm" required>
                        </div>
                        <div class="col-md-6">
                          <label class="form-label fw-bold">รายการแข่งขัน</label>
                          <input type="text" class="form-control rounded-pill shadow-sm" placeholder="กรอกรายการแข่งขัน" required>
                        </div>
                        <div class="col-md-6">
                          <label class="form-label fw-bold">สถานที่</label>
                          <input type="text" class="form-control rounded-pill shadow-sm" placeholder="กรอกสถานที่" required>
                        </div>
                      </div>
                    </form>
                  </div>

                  <div class="modal-footer bg-white rounded-bottom-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                      ปิด
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                      บันทึก
                    </button>
                  </div>
                </div>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table table-striped align-middle">
                <thead class="table-light">
                  <tr>
                    <th scope="col">วันที่</th>
                    <th scope="col">เวลา</th>
                    <th scope="col">รายการแข่งขัน</th>
                    <th scope="col">สถานที่</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>5 ส.ค. 2568</td>
                    <td>18:00</td>
                    <td>ศึกยอดมวยไทยไฟต์</td>
                    <td>สนามมวยลุมพินี</td>
                  </tr>
                  <tr>
                    <td>12 ส.ค. 2568</td>
                    <td>19:30</td>
                    <td>ศึกนักสู้แห่งอีสาน</td>
                    <td>โคราช อารีน่า</td>
                  </tr>
                  <tr>
                    <td>25 ส.ค. 2568</td>
                    <td>17:00</td>
                    <td>มวยไทยสายฟ้า</td>
                    <td>สนามมวยราชดำเนิน</td>
                  </tr>
                  <tr>
                    <td>30 ส.ค. 2568</td>
                    <td>20:00</td>
                    <td>มวยการกุศลร่วมใจ</td>
                    <td>เชียงใหม่ สเตเดียม</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
