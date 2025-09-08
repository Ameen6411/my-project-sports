<?php 
require_once __DIR__ . '/../connect/connect.php';
include '../bodybar/navbar.php'; 

?>



<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>inBody</title>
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
    <link rel="stylesheet" href="../css/page/index.css"/>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
  </head>
  <body>

    <div class="content">
      <div class="card-list-wrapper">
        <div class="row g-3">
          <!-- Sidebar -->
          <div class="col-md-3 menu-content text-center mt-6 d-none d-md-block">
            <div class="d-flex justify-content-center align-items-center">
              <div class="position-relative profile-container">
                <img
                  src="../components/img/boxing1.jpg"
                  alt="Profile"
                  class="img-fluid rounded-circle w-100 h-100 object-fit-cover"
                />
                <span class="camera-icon">
                  <i class="fa fa-camera fs-5 text-secondary"></i>
                </span>
              </div>
            </div>
            <div class="mt-4 fs-3" contenteditable="true">ฉายา</div>
            <div class="d-flex justify-content-center mt-2">
              <select class="form-select form-select-sm text-secondary w-auto" aria-label="เลือกสถานะ">
                  <option selected>สถานะ</option>
                  <option value="out">ออกจากค่าย</option>
                  <option value="in">อยู่ในค่าย</option>
              </select>
            </div>
            <hr />
            <ul class="nav flex-column text-start ">
              <li class="nav-item mb-4 mt-3">
                <a
                  class="my-nav-link d-flex align-items-center gap-2 text-white rounded-2"
                  href="profile.html"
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
                  class="my-nav-link d-flex align-items-center gap-2 text-white rounded-2 active"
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
              <option value="#">Profile</option>
              <option value="#">Family</option>
              <option value="#" selected>InBody</option>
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

          <!-- Form -->
           <div class="col-12 col-md-9">
            <div class="border border-secondary rounded-4 p-3">
            <div class="d-flex justify-content-end mt-3">
              <button class="btn btn-secondary me-2">Edit</button>
              <button class="btn btn-outline-secondary">Save</button>
            </div>
     
              <div class="row mt-3">
                <!-- Line Chart 1 -->
                <div class="col-md-6 mb-4">
                  <div class="card">
                    <div class="card-body">
                      <h5 class="card-title">ประวัติการวัดองค์ประกอบร่างกาย</h5>
                      <div id="chart1"></div>
                    </div>
                  </div>
                </div>

                <!-- Line Chart 2 -->
                <div class="col-md-6 mb-4">
                  <div class="card">
                    <div class="card-body">
                      <h5 class="card-title">ประวัติการวัดองค์ประกอบน้ำในร่างกาย</h5>
                      <div id="chart2"></div>
                    </div>
                  </div>
                </div>

            <script>
              // Chart 1
              var options1 = {
                chart: {
                  type: 'line',
                  height: 300
                },
                series: [
                  {
                    name: 'น้ำหนัก (kg)',
                    data: [10, 41, 35, 51, 49]
                  },
                  {
                    name: 'มวลกล้ามเนื้อโครงร่าง (kg)',
                    data: [8, 30, 28, 45, 40]
                  },
                  {
                    name: 'ไขมันในร่างกาย (%)',
                    data: [5, 25, 20, 35, 30]
                  },
                  {
                    name: 'อัตราส่วน ECW',
                    data: [3, 15, 18, 25, 20]
                  }
                ],
                xaxis: {
                  categories: ['ครั้งที่ 1', 'ครั้งที่ 2', 'ครั้งที่ 3', 'ครั้งที่ 4', 'ครั้งที่ 5']
                }
              };

              var chart1 = new ApexCharts(document.querySelector("#chart1"), options1);
              chart1.render();

              // Chart 2
              var options2 = {
                chart: {
                  type: 'line',
                  height: 300
                },
                 series: [
                  {
                    name: 'น้ำหนัก (kg)',
                    data: [10, 41, 35, 51, 49]
                  },
                  {
                    name: 'ปริมาณน้ำในร่างกาย (L)',
                    data: [8, 30, 28, 45, 40]
                  },
                  {
                    name: 'ปริมาณน้ำในเซลล์ (L)',
                    data: [8, 30, 28, 45, 40]
                  },
                  {
                    name: 'ปริมาณน้ำนอกเซลล์ (L)',
                    data: [8, 30, 28, 45, 40]
                  },
                  {
                    name: 'อัตราส่วน ECW',
                    data: [3, 15, 18, 25, 20]
                  }
                ],
                xaxis: {
                  categories: ['ครั้งที่ 1', 'ครั้งที่ 2', 'ครั้งที่ 3', 'ครั้งที่ 4', 'ครั้งที่ 5']
                }
              };

              var chart2 = new ApexCharts(document.querySelector("#chart2"), options2);
              chart2.render();
            </script>
            
            <div class="table-responsive mt-3">
              <table class="table align-middle text-center table-hover">
                <thead class="table-light">
                  <tr>
                    <th scope="col">ครั้งที่</th>
                    <th scope="col">วันที่ทำการทดสอบ/เวลา</th>
                    <th scope="col">อายุ</th>
                    <th scope="col">น้ำหนัก</th>
                    <th scope="col">ส่วนสูง</th>
                    <th scope="col">คะแนน InBody</th>
                  </tr>
                </thead>
                <tbody>
                  <tr class="table-row" data-id="1">
                    <td>1</td>
                    <td>02.05.2025 18:00</td>
                    <td>13</td>
                    <td>55</td>
                    <td>155</td>
                    <td>85</td>
                  </tr>
                  <tr class="table-row" data-id="2">
                    <td>2</td>
                    <td>08.05.2025 19:30</td>
                    <td>13</td>
                    <td>54</td>
                    <td>155</td>
                    <td>85</td>
                  </tr> 
                  <tr class="table-row" data-id="3">
                    <td>3</td>
                    <td>02.05.2025 18:00</td>
                    <td>13</td>
                    <td>55</td>
                    <td>155</td>
                    <td>85</td>
                  </tr>
                  <tr class="table-row" data-id="4">
                    <td>4</td>
                    <td>08.05.2025 19:30</td>
                    <td>13</td>
                    <td>54</td>
                    <td>155</td>
                    <td>85</td>
                  </tr> 
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const rows = document.querySelectorAll(".table-row");

        rows.forEach((row) => {
          row.style.cursor = "pointer";
          row.addEventListener("click", function () {
            const id = this.getAttribute("data-id");
            window.location.href = "../../boxing-service/boxing/detail.html"; 
            // window.location.href = "../../boxing-service/boxing/detail.html/" + id; 
          });
        });
      });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
