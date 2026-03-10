<?php include('connection.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<title>Student Login</title>
	<style>
		body {
			margin: 0;
			padding: 0;
			font-family: Arial, sans-serif;
			background: linear-gradient(to right, #2B1176, #AE9719);
			display: flex;
			justify-content: center;
			align-items: center;
			height: 100vh;
		}
		.container {
			background: white;
			padding: 30px 40px;
			border-radius: 10px;
			box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
			width: 320px;
		}
		.container h2 {
			margin-bottom: 25px;
			font-size: 22px;
		}
		input, button {
			width: 100%;
			padding: 12px;
			margin: 8px 0;
			border-radius: 5px;
			border: 1px solid #ccc;
		}
		button {
			background-color: #2B1176;
			color: white;
			border: none;
			font-weight: bold;
			cursor: pointer;
			transition: background-color 0.3s ease;
		}
		button:hover {
			background-color: #1e0e5c;
		}
		.error {
			color: red;
			font-size: 14px;
			margin-bottom: 10px;
		}
	</style>
</head>
<body>
	<div class="container">
		<h2>Student Login</h2>
		<?php
		$error = '';
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$surname = trim($_POST['surname'] ?? '');
			$matric = trim($_POST['matric'] ?? '');
			if ($surname && $matric) {
				$sql = "SELECT * FROM student_info WHERE SurName = '" . $conn->real_escape_string($surname) . "' AND Matric_No = '" . $conn->real_escape_string($matric) . "' LIMIT 1";
				$result = $conn->query($sql);
				if ($result && $result->num_rows > 0) {
					// Login success, redirect to dashboard with matric param
					$_SESSION['matric'] = $matric;
					header('Location: dashboard.php?matric=' . urlencode($matric));
					exit();
				} else {
					$error = 'Invalid Surname or Matric Number.';
				}
			} else {
				$error = 'Please enter both Surname and Matric Number.';
			}
		}
		?>
		<?php if ($error): ?>
			<div class="error"><?php echo $error; ?></div>
		<?php endif; ?>
		<form method="post" autocomplete="off">
			<input type="text" name="surname" placeholder="Surname" required>
			<input type="text" name="matric" placeholder="Matric Number" required>
			<button type="submit">Login</button>
		</form>
	</div>
</body>
</html>