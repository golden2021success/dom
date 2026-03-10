<?php
include('connection.php');
session_start();
$matric = $_SESSION['matric'];
if (isset($_SESSION['matric'])) {
	$matric = $_SESSION['matric'];
} elseif (isset($_GET['matric'])) {
	$matric = $_GET['matric'];
	$_SESSION['matric'] = $matric;
}
$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$session = $_POST['session'] ?? '';
	$semester = $_POST['semester'] ?? '';
	$faculty = $_POST['faculty'] ?? '';
	$department = $_POST['department'] ?? '';
	$program = $_POST['program'] ?? '';
	$level = $_POST['level'] ?? '';
	$courses = $_POST['courses'] ?? [];
	if ($matric && $session && $semester && $faculty && $department && $program && $level && !empty($courses)) {
		$courses_str = implode(',', array_map('strip_tags', $courses));
		$stmt = $conn->prepare("INSERT INTO registered_courses_tb (matric_no, session, semester, faculty, department, program, level, courses, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
		$stmt->bind_param('ssssssss', $matric, $session, $semester, $faculty, $department, $program, $level, $courses_str);
		if ($stmt->execute()) {
			$success = 'Courses enrolled successfully!';
		} else {
			$error = 'Error enrolling courses.';
		}
		$stmt->close();
	} else {
		$error = 'Please fill all fields and select at least one course.';
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Enroll Courses</title>
	<style>
		body {
			font-family: 'Segoe UI', Arial, sans-serif;
			margin: 0;
			padding: 0;
			background: linear-gradient(120deg, #f4f4f4 60%, #e9e6f7 100%);
		}
		.navbar {
			display: flex;
			justify-content: space-between;
			align-items: center;
			background: #2B1176;
			padding: 18px 32px;
			color: #fff;
			box-shadow: 0 2px 8px rgba(43,17,118,0.08);
		}
		.logo img {
			height: 48px;
		}
		.du {
			font-size: 24px;
			font-weight: 700;
			margin-left: 16px;
			letter-spacing: 1px;
		}
		.nav-links {
			list-style: none;
			display: flex;
			margin-left: auto;
		}
		.nav-links li {
			margin: 0 18px;
		}
		.nav-links a {
			color: #fff;
			text-decoration: none;
			font-size: 17px;
			font-weight: 500;
			transition: color 0.2s;
		}
		.nav-links a:hover {
			color: #FFD700;
		}
		.logout-btn {
			background: linear-gradient(90deg, #AE9719, #FFD700);
			border: none;
			padding: 10px 22px;
			color: #2B1176;
			font-weight: 600;
			border-radius: 6px;
			cursor: pointer;
			margin-left: 28px;
			font-size: 16px;
			transition: background 0.2s, color 0.2s;
		}
		.logout-btn:hover {
			background: #2B1176;
			color: #FFD700;
			border: 1px solid #FFD700;
		}
		.container {
			max-width: 600px;
			margin: 40px auto 0 auto;
			background: #fff;
			padding: 32px 24px;
			border-radius: 16px;
			box-shadow: 0 2px 16px rgba(43,17,118,0.08);
		}
		h2 {
			text-align: center;
			color: #2B1176;
			margin-bottom: 18px;
			font-size: 22px;
			font-weight: 700;
		}
		label {
			display: block;
			margin-top: 15px;
			font-weight: bold;
		}
		select, button {
			width: 100%;
			padding: 10px;
			margin-top: 5px;
			border-radius: 5px;
			border: 1px solid #ccc;
		}
		.courses-list, .selected-courses {
			margin-top: 30px;
		}
		.submit-btn {
			background-color: #2B1176;
			color: white;
			margin-top: 20px;
			cursor: pointer;
			font-size: 16px;
			border-radius: 6px;
			font-weight: 600;
			border: none;
			transition: background 0.2s;
		}
		.submit-btn:hover {
			background-color: #AE9719;
			color: #2B1176;
		}
		.total-units {
			font-weight: bold;
			margin-top: 10px;
		}
		@media (max-width: 700px) {
			.container {
				padding: 18px 6px;
				width: 99%;
			}
		}
	</style>
</head>
<body>
	<!-- Navbar -->
	<nav class="navbar">
		<div class="logo">
			<img src="du_logo.png" alt="Dominion University Logo">
		</div>
		<div class="du">DOMINION UNIVERSITY</div>
		<ul class="nav-links">
			<li><a href="dashboard.php">Profile</a></li>
			<li><a href="enroll_courses.php">Enroll Courses</a></li>
			<li><a href="registered_courses.php">Registered Courses</a></li>
			<li><a href="print_slip.php">Print Slip</a></li>
		</ul>
		<button class="logout-btn" id="logoutBtn">Log Out</button>
	</nav>
	<div class="container">
		<h2>Enroll Courses</h2>
		<?php if ($success): ?><div style="color:green;"><?php echo $success; ?></div><?php endif; ?>
		<?php if ($error): ?><div style="color:red;"><?php echo $error; ?></div><?php endif; ?>
		<form method="post" autocomplete="off">
			<input type="hidden" name="matric" value="<?php echo htmlspecialchars($matric); ?>">
			<label for="session">Session</label>
			<select name="session" id="session" required>
				<option value="">--Select Session--</option>
				<option>2023/2024</option>
				<option>2024/2025</option>
				<option>2025/2026</option>
				<option>2026/2027</option>
				<option>2027/2028</option>
				<option>2028/2029</option>
				<option>2030/2031</option>
			</select>
			<label for="semester">Semester</label>
			<select name="semester" id="semester" required>
				<option value="">--Select Semester--</option>
				<option>Alpha</option>
				<option>Omega</option>
			</select>
			<label for="faculty">Faculty</label>
			<select name="faculty" id="faculty" required>
				<option value="">--Select Faculty--</option>
				<option value="Faculty of Allied Health Sciences">Faculty of Allied Health Sciences</option>
				<option value="Faculty of Computing and Applied Sciences">Faculty of Computing and Applied Sciences</option>
				<option value="Faculty of Arts, Social and Management Sciences">Faculty of Arts, Social and Management Sciences</option>
			</select>
			<label for="department">Department</label>
			<select name="department" id="department" required>
				<option value="">--Select Department--</option>
				<option value="NURSING">NURSING</option>
			</select>
			<label for="program">Program</label>
			<select name="program" id="program" required>
				<option value="">--Select Program--</option>
				<option value="BSc Nursing">BSc Nursing</option>
			</select>
			<label for="level">Level</label>
			<select name="level" id="level" required>
				<option value="">--Select Level--</option>
				<option>100</option>
				<option>200</option>
				<option>300</option>
				<option>400</option>
			</select>
			<div class="courses-list">
				<label for="available-courses">Available Courses (CCMAS & BMAS)</label>
				<select name="courses[]" id="available-courses" multiple size="8" required>
					<option value="CSC101">CSC101 - Introduction to Computer (3 Units)</option>
					<option value="MTH101">MTH101 - Calculus I (3 Units)</option>
					<option value="CHM101">CHM101 - General Chemistry (3 Units)</option>
					<option value="GST101">GST101 - Use of English (2 Units)</option>
					<option value="PHY101">PHY101 - General Physics (3 Units)</option>
					<option value="BIO101">BIO101 - General Biology (3 Units)</option>
					<option value="CSC102">CSC102 - Introduction to Programming (3 Units)</option>
					<option value="GST102">GST102 - Nigerian Peoples and Culture (2 Units)</option>
					<option value="GST111">GST111 - Communication in English (2 Units)</option>
					<option value="COS101">COS101 - Introduction to Computing Sciences (3 Units)</option>
					<option value="CSS101">CSS101 - Introduction to Criminology (3 Units)</option>
					<option value="ECO101">ECO101 - Principles of Economics I (2 Units)</option>
					<option value="GST121">GST121 - Use of Library & ICT (2 Units)</option>
					<option value="CSC421">CSC421 - Net-centric Computing (3 Units)</option>
					<option value="COS409">COS409 - Research Methodology (2 Units)</option>
					<option value="BCH401">BCH401 - Advanced Enzymology (2 Units)</option>
					<option value="MCB405">MCB405 - Epidemiology & Public Health (2 Units)</option>
				</select>
			</div>
			<button class="submit-btn" type="submit">Submit Courses</button>
		</form>
	</div>
	<script>
	// ...existing JS for faculty/department/program dropdowns...
	</script>
</body>
</html>