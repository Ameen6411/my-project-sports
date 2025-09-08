<?php
// Include the database connection file
require_once __DIR__ . '/../connect/connect.php';
include '../bodybar/navbar.php';

$boxers = [];
try {
    // Select all boxers from the sports_boxing table using identification_card_number as a key
    $stmt = $pdo->query("SELECT identification_card_number, nickname, image FROM sports_boxing");
    $boxers = $stmt->fetchAll();
} catch (Exception $e) {
    // Display an error message if the query fails
    echo "<div class='alert alert-danger'>เกิดข้อผิดพลาดในการดึงข้อมูล: " . $e->getMessage() . "</div>";
}

// ตั้งค่าตัวแปรสำหรับสถานะการอัปโหลด
$uploadStatus = '';

// ตรวจสอบว่ามีไฟล์ถูกอัปโหลดหรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['exportFile'])) {
    $file = $_FILES['exportFile'];
    $fileMimeType = $file['type'];
    $fileName = $file['name'];
    $fileTmpName = $file['tmp_name'];

    // ตรวจสอบชนิดของไฟล์
    if ($fileMimeType != 'text/csv' && pathinfo($fileName, PATHINFO_EXTENSION) != 'csv') {
        $uploadStatus = "<div class='alert alert-danger'>เฉพาะไฟล์ .csv เท่านั้นที่ได้รับอนุญาต</div>";
    } else {
        // เปิดไฟล์ CSV ที่อัปโหลด
        if (($handle = fopen($fileTmpName, "r")) !== FALSE) {
            // อ่านหัวตาราง (header)
            $header = fgetcsv($handle);

            // สร้างการเชื่อมโยงระหว่างชื่อคอลัมน์ใน CSV กับชื่อคอลัมน์ในฐานข้อมูล
            $column_mapping = [
    '1. ID' => 'identification_card_number',
    '2. Height' => 'height',
    '3. Gender' => 'gender',
    '4. Age' => 'age',
    '5. Test Date / Time' => 'test_date_time',
    '6. Weight' => 'weight',
    '7. Lower Limit (Weight Normal Range)' => 'lower_limit_weight_normal_range',
    '8. Upper Limit (Weight Normal Range)' => 'upper_limit_weight_normal_range',
    '9. TBW (Total Body Water)' => 'tbw_total_body_water',
    '10. Lower Limit (TBW Normal Range)' => 'lower_limit_tbw_normal_range',
    '11. Upper Limit (TBW Normal Range)' => 'upper_limit_tbw_normal_range',
    '12. ICW (Intracellular Water)' => 'icw_intracellular_water',
    '13. Lower Limit (ICW Normal Range)' => 'lower_limit_icw_normal_range',
    '14. Upper Limit (ICW Normal Range)' => 'upper_limit_icw_normal_range',
    '15. ECW (Extracellular Water)' => 'ecw_extracellular_water',
    '16. Lower Limit (ECW Normal Range)' => 'lower_limit_ecw_normal_range',
    '17. Upper Limit (ECW Normal Range)' => 'upper_limit_ecw_normal_range',
    '18. Protein' => 'protein',
    '19. Lower Limit (Protein Normal Range)' => 'lower_limit_protein_normal_range',
    '20. Upper Limit (Protein Normal Range)' => 'upper_limit_protein_normal_range',
    '21. Minerals' => 'minerals',
    '22. Lower Limit (Minerals Normal Range)' => 'lower_limit_minerals_normal_range',
    '23. Upper Limit (Minerals Normal Range)' => 'upper_limit_minerals_normal_range',
    '24. BFM (Body Fat Mass)' => 'bfm_body_fat_mass',
    '25. Lower Limit (BFM Normal Range)' => 'lower_limit_bfm_normal_range',
    '26. Upper Limit (BFM Normal Range)' => 'upper_limit_bfm_normal_range',
    '27. SLM (Soft Lean Mass)' => 'slm_soft_lean_mass',
    '28. Lower Limit (SLM Normal Range)' => 'lower_limit_slm_normal_range',
    '29. Upper Limit (SLM Normal Range)' => 'upper_limit_slm_normal_range',
    '30. FFM (Fat Free Mass)' => 'ffm_fat_free_mass',
    '31. Lower Limit (FFM Normal Range)' => 'lower_limit_ffm_normal_range',
    '32. Upper Limit (FFM Normal Range)' => 'upper_limit_ffm_normal_range',
    '33. SMM (Skeletal Muscle Mass)' => 'smm_skeletal_muscle_mass',
    '34. Lower Limit (SMM Normal Range)' => 'lower_limit_smm_normal_range',
    '35. Upper Limit (SMM Normal Range)' => 'upper_limit_smm_normal_range',
    '36. BMI (Body Mass Index)' => 'bmi_body_mass_index',
    '37. Lower Limit (BMI Normal Range)' => 'lower_limit_bmi_normal_range',
    '38. Upper Limit (BMI Normal Range)' => 'upper_limit_bmi_normal_range',
    '39. PBF (Percent Body Fat)' => 'pbf_percent_body_fat',
    '40. Lower Limit (PBF Normal Range)' => 'lower_limit_pbf_normal_range',
    '41. Upper Limit (PBF Normal Range)' => 'upper_limit_pbf_normal_range',
    '42. Lean Mass of Right Arm' => 'lean_mass_of_right_arm',
    '43. Lower Limit (Lean Mass of Right Arm Normal Range)' => 'lower_limit_lean_mass_of_right_arm_normal_range',
    '44. Upper Limit (Lean Mass of Right Arm Normal Range)' => 'upper_limit_lean_mass_of_right_arm_normal_range',
    '45. Lean Mass(%) of Right Arm' => 'lean_mass_percent_of_right_arm',
    '46. Lean Mass of Left Arm' => 'lean_mass_of_left_arm',
    '47. Lower Limit (Lean Mass of Left Arm Normal Range)' => 'lower_limit_lean_mass_of_left_arm_normal_range',
    '48. Upper Limit (Lean Mass of Left Arm Normal Range)' => 'upper_limit_lean_mass_of_left_arm_normal_range',
    '49. Lean Mass(%) of Left Arm' => 'lean_mass_percent_of_left_arm',
    '50. Lean Mass of Trunk' => 'lean_mass_of_trunk',
    '51. Lower Limit (Lean Mass of Trunk Normal Range)' => 'lower_limit_lean_mass_of_trunk_normal_range',
    '52. Upper Limit (Lean Mass of Trunk Normal Range)' => 'upper_limit_lean_mass_of_trunk_normal_range',
    '53. Lean Mass(%) of Trunk' => 'lean_mass_percent_of_trunk',
    '54. Lean Mass of Right Leg' => 'lean_mass_of_right_leg',
    '55. Lower Limit (Lean Mass of Right Leg Normal Range)' => 'lower_limit_lean_mass_of_right_leg_normal_range',
    '56. Upper Limit (Lean Mass of Right Leg Normal Range)' => 'upper_limit_lean_mass_of_right_leg_normal_range',
    '57. Lean Mass(%) of Right Leg' => 'lean_mass_percent_of_right_leg',
    '58. Lean Mass of Left Leg' => 'lean_mass_of_left_leg',
    '59. Lower Limit (Lean Mass of Left Leg Normal Range)' => 'lower_limit_lean_mass_of_left_leg_normal_range',
    '60. Upper Limit (Lean Mass of Left Leg Normal Range)' => 'upper_limit_lean_mass_of_left_leg_normal_range',
    '61. Lean Mass(%) of Left Leg' => 'lean_mass_percent_of_left_leg',
    '62. TBW of Right Arm' => 'tbw_of_right_arm',
    '63. Lower Limit (TBW of Right Arm Normal Range)' => 'lower_limit_tbw_of_right_arm_normal_range',
    '64. Upper Limit (TBW of Right Arm Normal Range)' => 'upper_limit_tbw_of_right_arm_normal_range',
    '65. TBW of Left Arm' => 'tbw_of_left_arm',
    '66. Lower Limit (TBW of Left Arm Normal Range)' => 'lower_limit_tbw_of_left_arm_normal_range',
    '67. Upper Limit (TBW of Left Arm Normal Range)' => 'upper_limit_tbw_of_left_arm_normal_range',
    '68. TBW of Trunk' => 'tbw_of_trunk',
    '69. Lower Limit (TBW of Trunk Normal Range)' => 'lower_limit_tbw_of_trunk_normal_range',
    '70. Upper Limit (TBW of Trunk Normal Range)' => 'upper_limit_tbw_of_trunk_normal_range',
    '71. TBW of Right Leg' => 'tbw_of_right_leg',
    '72. Lower Limit (TBW of Right Leg Normal Range)' => 'lower_limit_tbw_of_right_leg_normal_range',
    '73. Upper Limit (TBW of Right Leg Normal Range)' => 'upper_limit_tbw_of_right_leg_normal_range',
    '74. TBW of Left Leg' => 'tbw_of_left_leg',
    '75. Lower Limit (TBW of Left Leg Normal Range)' => 'lower_limit_tbw_of_left_leg_normal_range',
    '76. Upper Limit (TBW of Left Leg Normal Range)' => 'upper_limit_tbw_of_left_leg_normal_range',
    '77. ICW of Right Arm' => 'icw_of_right_arm',
    '78. Lower Limit (ICW of Right Arm Normal Range)' => 'lower_limit_icw_of_right_arm_normal_range',
    '79. Upper Limit (ICW of Right Arm Normal Range)' => 'upper_limit_icw_of_right_arm_normal_range',
    '80. ICW of Left Arm' => 'icw_of_left_arm',
    '81. Lower Limit (ICW of Left Arm Normal Range)' => 'lower_limit_icw_of_left_arm_normal_range',
    '82. Upper Limit (ICW of Left Arm Normal Range)' => 'upper_limit_icw_of_left_arm_normal_range',
    '83. ICW of Trunk' => 'icw_of_trunk',
    '84. Lower Limit (ICW of Trunk Normal Range)' => 'lower_limit_icw_of_trunk_normal_range',
    '85. Upper Limit (ICW of Trunk Normal Range)' => 'upper_limit_icw_of_trunk_normal_range',
    '86. ICW of Right Leg' => 'icw_of_right_leg',
    '87. Lower Limit (ICW of Right Leg Normal Range)' => 'lower_limit_icw_of_right_leg_normal_range',
    '88. Upper Limit (ICW of Right Leg Normal Range)' => 'upper_limit_icw_of_right_leg_normal_range',
    '89. ICW of Left Leg' => 'icw_of_left_leg',
    '90. Lower Limit (ICW of Left Leg Normal Range)' => 'lower_limit_icw_of_left_leg_normal_range',
    '91. Upper Limit (ICW of Left Leg Normal Range)' => 'upper_limit_icw_of_left_leg_normal_range',
    '92. ECW of Right Arm' => 'ecw_of_right_arm',
    '93. Lower Limit (ECW of Right Arm Normal Range)' => 'lower_limit_ecw_of_right_arm_normal_range',
    '94. Upper Limit (ECW of Right Arm Normal Range)' => 'upper_limit_ecw_of_right_arm_normal_range',
    '95. ECW of Left Arm' => 'ecw_of_left_arm',
    '96. Lower Limit (ECW of Left Arm Normal Range)' => 'lower_limit_ecw_of_left_arm_normal_range',
    '97. Upper Limit (ECW of Left Arm Normal Range)' => 'upper_limit_ecw_of_left_arm_normal_range',
    '98. ECW of Trunk' => 'ecw_of_trunk',
    '99. Lower Limit (ECW of Trunk Normal Range)' => 'lower_limit_ecw_of_trunk_normal_range',
    '100. Upper Limit (ECW of Trunk Normal Range)' => 'upper_limit_ecw_of_trunk_normal_range',
    '101. ECW of Right Leg' => 'ecw_of_right_leg',
    '102. Lower Limit (ECW of Right Leg Normal Range)' => 'lower_limit_ecw_of_right_leg_normal_range',
    '103. Upper Limit (ECW of Right Leg Normal Range)' => 'upper_limit_ecw_of_right_leg_normal_range',
    '104. ECW of Left Leg' => 'ecw_of_left_leg',
    '105. Lower Limit (ECW of Left Leg Normal Range)' => 'lower_limit_ecw_of_left_leg_normal_range',
    '106. Upper Limit (ECW of Left Leg Normal Range)' => 'upper_limit_ecw_of_left_leg_normal_range',
    '107. ECW/TBW' => 'ecw_tbw',
    '108. ECW/TBW of Right Arm' => 'ecw_tbw_of_right_arm',
    '109. ECW/TBW of Left Arm' => 'ecw_tbw_of_left_arm',
    '110. ECW/TBW of Trunk' => 'ecw_tbw_of_trunk',
    '111. ECW/TBW of Right Leg' => 'ecw_tbw_of_right_leg',
    '112. ECW/TBW of Left Leg' => 'ecw_tbw_of_left_leg',
    '113. BFM of Right Arm' => 'bfm_of_right_arm',
    '114. BFM% of Right Arm' => 'bfm_percent_of_right_arm',
    '115. BFM of Left Arm' => 'bfm_of_left_arm',
    '116. BFM% of Left Arm' => 'bfm_percent_of_left_arm',
    '117. BFM of Trunk' => 'bfm_of_trunk',
    '118. BFM% of Trunk' => 'bfm_percent_of_trunk',
    '119. BFM of Right Leg' => 'bfm_of_right_leg',
    '120. BFM% of Right Leg' => 'bfm_percent_of_right_leg',
    '121. BFM of Left Leg' => 'bfm_of_left_leg',
    '122. BFM% of Left Leg' => 'bfm_percent_of_left_leg',
    '123. InBody Score' => 'inbody_score',
    '124. Target Weight' => 'target_weight',
    '125. Weight Control' => 'weight_control',
    '126. BFM Control' => 'bfm_control',
    '127. FFM Control' => 'ffm_control',
    '128. BMR (Basal Metabolic Rate)' => 'bmr_basal_metabolic_rate',
    '129. WHR (Waist-Hip Ratio)' => 'whr_waist_hip_ratio',
    '130. Lower Limit (WHR Normal Range)' => 'lower_limit_whr_normal_range',
    '131. Upper Limit (WHR Normal Range)' => 'upper_limit_whr_normal_range',
    '132. VFL (Visceral Fat Level)' => 'vfl_visceral_fat_level',
    '133. VFA (Visceral Fat Area)' => 'vfa_visceral_fat_area',
    '134. Obesity Degree' => 'obesity_degree',
    '135. Lower Limit (Obesity Degree Normal Range)' => 'lower_limit_obesity_degree_normal_range',
    '136. Upper Limit (Obesity Degree Normal Range)' => 'upper_limit_obesity_degree_normal_range',
    '137. BCM (Body Cell Mass)' => 'bcm_body_cell_mass',
    '138. Lower Limit (BCM Normal Range)' => 'lower_limit_bcm_normal_range',
    '139. Upper Limit (BCM Normal Range)' => 'upper_limit_bcm_normal_range',
    '140. AC (Arm Circumference)' => 'ac_arm_circumference',
    '141. AMC (Arm Muscle Circumference)' => 'amc_arm_muscle_circumference',
    '142. BMC (Bone Mineral Content)' => 'bmc_bone_mineral_content',
    '143. Lower Limit (BMC Normal Range)' => 'lower_limit_bmc_normal_range',
    '144. Upper Limit (BMC Normal Range)' => 'upper_limit_bmc_normal_range',
    '145. TBW/FFM' => 'tbw_ffm',
    '146. FFMI (Fat Free Mass Index)' => 'ffmi_fat_free_mass_index',
    '147. FMI (Fat Mass Index)' => 'fmi_fat_mass_index',
    '148. 5kHz-RA Phase Angle' => '5khz_ra_phase_angle',
    '149. 5kHz-LA Phase Angle' => '5khz_la_phase_angle',
    '150. 5kHz-TR Phase Angle' => '5khz_tr_phase_angle',
    '151. 5kHz-RL Phase Angle' => '5khz_rl_phase_angle',
    '152. 5kHz-LL Phase Angle' => '5khz_ll_phase_angle',
    '153. 50kHz-RA Phase Angle' => '50khz_ra_phase_angle',
    '154. 50kHz-LA Phase Angle' => '50khz_la_phase_angle',
    '155. 50kHz-TR Phase Angle' => '50khz_tr_phase_angle',
    '156. 50kHz-RL Phase Angle' => '50khz_rl_phase_angle',
    '157. 50kHz-LL Phase Angle' => '50khz_ll_phase_angle',
    '158. 250kHz-RA Phase Angle' => '250khz_ra_phase_angle',
    '159. 250kHz-LA Phase Angle' => '250khz_la_phase_angle',
    '160. 250kHz-TR Phase Angle' => '250khz_tr_phase_angle',
    '161. 250kHz-RL Phase Angle' => '250khz_rl_phase_angle',
    '162. 250kHz-LL Phase Angle' => '250khz_ll_phase_angle',
    '163. 50kHz-Whole Body Phase Angle' => '50khz_whole_body_phase_angle',
    '164. Measured Circumference of Neck' => 'measured_circumference_of_neck',
    '165. Measured Circumference of Chest' => 'measured_circumference_of_chest',
    '166. Measured Circumference of Abdomen' => 'measured_circumference_of_abdomen',
    '167. Measured Circumference of Hip' => 'measured_circumference_of_hip',
    '168. Measured Circumference of Right Arm' => 'measured_circumference_of_right_arm',
    '169. Measured Circumference of Left Arm' => 'measured_circumference_of_left_arm',
    '170. Measured Circumference of Right Thigh' => 'measured_circumference_of_right_thigh',
    '171. Measured Circumference of Left Thigh' => 'measured_circumference_of_left_thigh',
    '172. Growth Score' => 'growth_score',
    '173. Obesity Degree of a Child' => 'obesity_degree_of_a_child',
    '174. Lower Limit (Obesity Degree of a Child Normal Range)' => 'lower_limit_obesity_degree_of_a_child_normal_range',
    '175. Upper Limit (Obesity Degree of a Child Normal Range)' => 'upper_limit_obesity_degree_of_a_child_normal_range',
    '176. Systolic' => 'systolic',
    '177. Diastolic' => 'diastolic',
    '178. Pulse' => 'pulse',
    '179. Mean Artery Pressure' => 'mean_artery_pressure',
    '180. Pulse Pressure' => 'pulse_pressure',
    '181. Rate Pressure Product' => 'rate_pressure_product',
    '182. SMI' => 'smi',
    '183. Recommended Calorie Intake' => 'recommended_calorie_intake',
    '184. Lower Limit (BMR Normal Range)' => 'lower_limit_bmr_normal_range',
    '185. Upper Limit (BMR Normal Range)' => 'upper_limit_bmr_normal_range',
    '186. SMI(ASM/Ht^2)_T score' => 'smi_asm_ht2_t_score',
    '187. SMI(ASM/Ht^2)_Z score' => 'smi_asm_ht2_z_score',
    '188. Whole Body ECW/TBW_T score' => 'whole_body_ecw_tbw_t_score',
    '189. Whole Body ECW/TBW_Z score' => 'whole_body_ecw_tbw_z_score',
    '190. VFA_T score' => 'vfa_t_score',
    '191. VFA_Z score' => 'vfa_z_score',
    '192. BMI_T score' => 'bmi_t_score',
    '193. BMI_Z score' => 'bmi_z_score',
    '194. Subcutaneous Fat' => 'subcutaneous_fat',
    '195. Arms/Legs Fat' => 'arms_legs_fat',
    '196. Lower Limit (Subcutaneous Fat of Abdomen Normal Range)' => 'lower_limit_subcutaneous_fat_of_abdomen_normal_range',
    '197. Upper Limit (Subcutaneous Fat of Abdomen Normal Range)' => 'upper_limit_subcutaneous_fat_of_abdomen_normal_range',
    '198. Visceral Fat' => 'visceral_fat',
    '199. Lower Limit (Visceral Fat of Abdomen Normal Range)' => 'lower_limit_visceral_fat_of_abdomen_normal_range',
    '200. Upper Limit (Visceral Fat of Abdomen Normal Range)' => 'upper_limit_visceral_fat_of_abdomen_normal_range',
    '201. Lower Limit (BFM of Arm & Leg Normal Range)' => 'lower_limit_bfm_of_arm_leg_normal_range',
    '202. Upper Limit (BFM of Arm & Leg Normal Range)' => 'upper_limit_bfm_of_arm_leg_normal_range',
    '203. Lower Limit (BFM of Trunk Normal Range)' => 'lower_limit_bfm_of_trunk_normal_range',
    '204. Upper Limit (BFM of Trunk Normal Range)' => 'upper_limit_bfm_of_trunk_normal_range',
    '205. Abdominal Fat' => 'abdominal_fat',
    '206. V/S Ratio(Visceral Fat Area/Subcutaneous Fat Area ratio)' => 'v_s_ratio',
    '207. SFA(Subcutaneous Fat Area)' => 'sfa',
    '208. WHtR(Waist-Height Ratio)' => 'whtr',
    '209. BAI(Body Adiposity Index)' => 'bai',
    '210. ABSI(A Body Shaped Index)' => 'absi',
    '211. Conicity Index' => 'conicity_index',
    '212. SVR(Skeletal Muscle Mass-Visceral Fat Area Ratio)' => 'svr',
    '213. Upper Limit (WHtR Normal Range)' => 'upper_limit_whtr_normal_range',
    '214. Upper Limit (BAI Normal Range)' => 'upper_limit_bai_normal_range',
    '215. Upper Limit (ABSI Normal Range)' => 'upper_limit_absi_normal_range',
    '216. Upper Limit (Conicity Index Normal Range)' => 'upper_limit_conicity_index_normal_range',
    '217. Upper Limit (SVR Normal Range)' => 'upper_limit_svr_normal_range',
    '218. 50khz-Ab Impedance' => '50khz_ab_impedance',
    '219. 250khz-Ab Impedance' => '250khz_ab_impedance',
    '220. WC(Waist Circumference)' => 'wc',
    '221. Angle-R' => 'angle_r',
    '222. Angle_L' => 'angle_l',
    '223. Lower Limit (Abdominal Fat Normal Range)' => 'lower_limit_abdominal_fat_normal_range',
    '224. Upper Limit (Abdominal Fat Normal Range)' => 'upper_limit_abdominal_fat_normal_range',
    '225. Impedance Check' => 'impedance_check',
    '226. Systolic2' => 'systolic2',
    '227. Diastolic2' => 'diastolic2',
    '228. Pulse2' => 'pulse2',
    '229. Mean Artery Pressure2' => 'mean_artery_pressure2',
    '230. Pulse Pressure2' => 'pulse_pressure2',
    '231. Rate Pressure Product2' => 'rate_pressure_product2',
    '232. Lower Limit (Measured Circumference of Waist Normal Range)' => 'lower_limit_measured_circumference_of_waist_normal_range',
    '233. Upper Limit (Measured Circumference of Waist Normal Range)' => 'upper_limit_measured_circumference_of_waist_normal_range',
    '234. SMM/WT' => 'smm_wt',
    '235. BFM% of Whole Body' => 'bfm_whole_body_percent',
    '236. Z(R/Ht)' => 'z_r_ht',
    '237. Z(Xc/Ht)' => 'z_xc_ht',
    '238. R/Ht' => 'r_ht',
    '239. Xc/Ht' => 'xc_ht',
    '240. ECM/BCM' => 'ecm_bcm',
    '241. TBW/WT' => 'tbw_wt',
    '242. BCM_T score' => 'bcm_t_score',
    '243. BCM_Z score' => 'bcm_z_score',
    '244. FFMI_T score' => 'ffmi_t_score',
    '245. FFMI_Z score' => 'ffmi_z_score',
    '246. FMI_T score' => 'fmi_t_score',
    '247. FMI_Z score' => 'fmi_z_score',
    '248. PBF_T score' => 'pbf_t_score',
    '249. PBF_Z score' => 'pbf_z_score',
    '250. Weight_T score' => 'weight_t_score',
    '251. Weight_Z score' => 'weight_z_score',
    '252. WHR_T score' => 'whr_t_score',
    '253. WHR_Z score' => 'whr_z_score',
    '254. 50khz_whole_body_phase_angle_t_score' => '50khz_whole_body_phase_angle_t_score',
    '255. 50khz_whole_body_phase_angle_z_score' => '50khz_whole_body_phase_angle_z_score',
    '256. TBW/WT_T score' => 'tbw_wt_t_score',
    '257. TBW/WT_Z score' => 'tbw_wt_z_score',
    '258. SMM/WT_T score' => 'smm_wt_t_score',
    '259. SMM/WT_Z score' => 'smm_wt_z_score',
    '260. ECM/BCM_T score' => 'ecm_bcm_t_score',
    '261. ECM/BCM Z score' => 'ecm_bcm_z_score',
    '262. Left HandGrip 1' => 'left_hand_grip1',
    '263. Left HandGrip 2' => 'left_hand_grip2',
    '264. Right HandGrip 1' => 'right_hand_grip1',
    '265. Right HandGrip 2' => 'right_hand_grip2',
    '266. adjusted FFM' => 'adjusted_ffm',
    '267. adjusted SMI' => 'adjusted_smi'
];

            // สร้างคำสั่ง SQL แบบ Prepared Statement
            $columns_db = implode(', ', array_values($column_mapping));
            $placeholders = implode(', ', array_fill(0, count($column_mapping), '?'));
            $sql = "INSERT INTO inbodys ($columns_db) VALUES ($placeholders)";
            $stmt = $pdo->prepare($sql);

            $rowsInserted = 0;
            $errors = [];

            // อ่านข้อมูลแต่ละแถวในไฟล์ CSV และนำไปแทรกในฐานข้อมูล
            while (($row = fgetcsv($handle)) !== FALSE) {
                // ข้ามแถวที่ไม่มีข้อมูล
                if (empty(array_filter($row))) {
                    continue;
                }

                $values = [];
                foreach ($header as $index => $col_name_csv) {
                    $db_col_name = $column_mapping[$col_name_csv] ?? null;

                    // ตรวจสอบว่าคอลัมน์นี้มีการเชื่อมโยงหรือไม่
                    if ($db_col_name) {
                        $value = $row[$index];

                        // แปลงค่า '-' เป็น 0 หรือ null ตามความเหมาะสม
                        if ($value === '-' || trim($value) === '') {
                            // กำหนดให้เป็น 0 สำหรับคอลัมน์ที่เป็นตัวเลข
                            $value = 0;
                        }

                        // จัดการกับค่า test_date_time
                        if ($db_col_name === 'test_date_time') {
                            try {
                                $date_obj = DateTime::createFromFormat('d.m.Y H:i:s', $value);
                                if ($date_obj) {
                                    $value = $date_obj->format('Y-m-d H:i:s');
                                } else {
                                    $value = null; // หรือค่าเริ่มต้นอื่นๆ
                                }
                            } catch (Exception $e) {
                                $value = null; // จัดการข้อผิดพลาดในการแปลงวันที่
                            }
                        }

                        // ตรวจสอบข้อมูลก่อนใส่ในอาร์เรย์
                        $values[] = $value;
                    }
                }

                // ตรวจสอบให้แน่ใจว่าจำนวนค่าเท่ากับจำนวน placeholder
                if (count($values) === count($column_mapping)) {
                    try {
                        $stmt->execute($values);
                        $rowsInserted++;
                    } catch (Exception $e) {
                        $errors[] = "Error inserting row: " . implode(', ', $values) . " - " . $e->getMessage();
                    }
                }
            }
            fclose($handle);

            // แสดงผลลัพธ์
            if (empty($errors)) {
                $uploadStatus = "<div class='alert alert-success'>อัปโหลดสำเร็จ! $rowsInserted แถวถูกแทรกในฐานข้อมูล</div>";
            } else {
                $uploadStatus = "<div class='alert alert-warning'>อัปโหลดสำเร็จบางส่วน แต่มีข้อผิดพลาด: " . count($errors) . " รายการ</div>";
                $uploadStatus .= "<ul>";
                foreach ($errors as $error) {
                    $uploadStatus .= "<li>$error</li>";
                }
                $uploadStatus .= "</ul>";
            }
        } else {
            $uploadStatus = "<div class='alert alert-danger'>ไม่สามารถเปิดไฟล์ที่อัปโหลดได้</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>นักมวย</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../css/page/layout.css" />
    <link rel="stylesheet" href="../css/page/index.css" />
    <link rel="stylesheet" href="../css/page/boxing.css" />
    <link rel="stylesheet" href="../css/page/permissions.css" />
    <link rel="stylesheet" href="../css/page/dropdown.css" />
</head>


<body>
    <script>
  document.addEventListener("DOMContentLoaded", function() {
    const currentPageUrl = window.location.href;
    const navLinks = document.querySelectorAll(".nav-link");

    navLinks.forEach(link => {
      // ตรวจสอบว่า URL ของลิงก์ตรงกับ URL หน้าปัจจุบันหรือไม่
      if (currentPageUrl.includes(link.href)) {
        // ลบ active class ออกจากทุกเมนู
        navLinks.forEach(item => item.classList.remove("active"));
        // เพิ่ม active class ให้กับลิงก์ที่ตรงกัน
        link.classList.add("active");
      }
    });
  });
</script>
    
    <div class="content">
        <?php echo $uploadStatus; // แสดงสถานะการอัปโหลด ?>
        <div class="card-list-wrapper">
            <div class="header-controls">
                <div class="search-container">
                    <input type="text" placeholder="Search here...." />
                    <i class="fas fa-search search-icon"></i>
                </div>
                <a href="profile.php" class="btn add-button">
                    <i class="fas fa-plus"></i> Add
                </a>
                <a class="btn btn-primary add-button" data-bs-toggle="modal" data-bs-target="#uploadModal">
                    <i class="fas fa-file-export"></i> Export
                </a>
            </div>
            <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content shadow-lg rounded-4 border-0">
                        <div class="modal-header bg-primary text-white rounded-top-4">
                            <h5 class="modal-title" id="uploadModalLabel">
                                อัปโหลดไฟล์ Export
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body bg-light">
                            <form id="uploadForm" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>"
                                method="post" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="exportFile"
                                        class="form-label fw-bold">เลือกไฟล์ที่ต้องการอัปโหลด</label>
                                    <input class="form-control" type="file" id="exportFile" name="exportFile"
                                        accept=".csv" required />
                                    <small class="text-muted">รองรับ: .csv</small>
                                </div>
                        </div>

                        <div class="modal-footer bg-white rounded-bottom-4">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4"
                                data-bs-dismiss="modal">
                                ปิด
                            </button>
                            <button type="submit" class="btn btn-primary rounded-pill px-4" form="uploadForm">
                                บันทึกไฟล์
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-md-3 row-cols-xl-4 g-4 mb-4">
                <?php foreach ($boxers as $boxer): ?>
                    <div class="col">
                        <div class="card card-custom position-relative">
                            <div class="dropdown position-absolute top-0 end-0 m-2">
                                <button type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border: none; background: none;">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton<?php echo htmlspecialchars($boxer['identification_card_number']); ?>">
                                    <li>
                                        <a class="dropdown-item" href="../edit_sports/edit_profile.php?id=<?php echo htmlspecialchars($boxer['identification_card_number']); ?>">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    </li>
                                    <li>
                                        <button class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id_card="<?php echo htmlspecialchars($boxer['identification_card_number']); ?>">
                                            <i class="fas fa-trash-alt"></i> Delete
                                        </button>
                                    </li>
                                </ul>
                            </div>
                            
                            <a href="../edit_sports/edit_profile.php?id=<?php echo htmlspecialchars($boxer['identification_card_number']); ?>" class="card-link">
                                <div class="card-body">
                                    <img src="<?php echo htmlspecialchars($boxer['image'] ?? '../components/img/profile01.jpg'); ?>"
                                        alt="Profile Picture" />
                                    <div class="text-content">
                                        <h5 class="card-title">
                                            <?php echo htmlspecialchars($boxer['nickname'] ?? 'ฉายาไม่ระบุ'); ?></h5>
                                        <p class="card-text">
                                            <i class="fas fa-arrow-right"></i> See Details
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <nav aria-label="Page navigation example" class="pagination-custom mt-auto">
                <ul class="pagination">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" aria-label="Previous">
                            <span aria-hidden="true">&lt;</span>
                        </a>
                    </li>
                    <li class="page-item active">
                        <a class="page-link" href="#">1</a>
                    </li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#" aria-label="Next">
                            <span aria-hidden="true">&gt;</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
    
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="deleteModalLabel">ยืนยันการลบข้อมูล</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            คุณแน่ใจหรือไม่ว่าต้องการลบข้อมูลนี้? การดำเนินการนี้ไม่สามารถยกเลิกได้
            <input type="hidden" id="deleteIdCard">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
            <button type="button" class="btn btn-danger" onclick="deleteData()">ลบข้อมูล</button>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const deleteModal = document.getElementById('deleteModal');
        if (deleteModal) {
          deleteModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            const idCard = button.getAttribute('data-id_card');
            const modalIdCardInput = deleteModal.querySelector('#deleteIdCard');
            modalIdCardInput.value = idCard;
          });
        }

        function deleteData() {
            const idCard = document.getElementById('deleteIdCard').value;
            window.location.href = `delete_boxer.php?id_card=${idCard}`;
        }
    </script>
</body>
</html>