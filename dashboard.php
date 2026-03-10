<?php include("connection.php");
session_start();
$matric = '';
if (isset($_SESSION['matric'])) {
	$matric = $_SESSION['matric'];
} elseif (isset($_GET['matric'])) {
	$matric = $_GET['matric'];
	$_SESSION['matric'] = $matric;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Student Dashboard</title>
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
        .profile-header {
            background: linear-gradient(135deg, #2B1176 60%, #AE9719 100%);
            color: #fff;
            padding: 48px 0 32px 0;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 16px rgba(43,17,118,0.10);
        }
        .profile-info {
            text-align: center;
        }
        .profile-pic {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #FFD700;
            margin-bottom: 16px;
        }
        .profile-details {
            background: #fff;
            padding: 32px 24px;
            margin: 32px auto 0 auto;
            width: 95%;
            max-width: 600px;
            border-radius: 16px;
            box-shadow: 0 2px 16px rgba(43,17,118,0.08);
        }
        .profile-details h3 {
            color: #2B1176;
            margin-bottom: 18px;
            font-size: 22px;
            font-weight: 700;
        }
        .profile-table p {
            font-size: 17px;
            margin: 12px 0;
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #eee;
            padding: 7px 0;
        }
        .profile-table p strong {
            color: #2B1176;
            min-width: 150px;
            display: inline-block;
        }
        @media (max-width: 700px) {
            .profile-details {
                padding: 18px 6px;
                width: 99%;
            }
            .profile-header {
                flex-direction: column;
                padding: 32px 0 18px 0;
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
            <li><a href="dashboard.html">Profile</a></li>
            <li><a href="enroll_courses.php">Enroll Courses</a></li>
            <li><a href="registered_courses.html">Registered Courses</a></li>
            <li><a href="print_slip.html">Print Slip</a></li>
        </ul>
        <button class="logout-btn" id="logoutBtn">Log Out</button>
    </nav>

    <!-- Profile Section -->
    <section class="profile-header">
        <div class="profile-info">
            <img src="avatar.png" alt="Profile Picture" class="profile-pic" />
            <h2 id="nameHeading">Loading... <?php echo $_SESSION['matric'];
?></h2>
            <p id="emailMatricText">...</p>
        </div>
    </section>

    <!-- Profile Details -->
    <section class="profile-details">
        <h3>My Profile</h3>
            <a href="#" id="updateProfileLink" style="float:right; font-size:15px; color:#2B1176; text-decoration:underline; cursor:pointer;">Update Profile</a>

            <!-- Update Profile Modal -->
            <div id="updateProfileModal" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.4); z-index:9999; align-items:center; justify-content:center;">
                <div style="background:#fff; border-radius:10px; max-width:600px; width:95vw; margin:auto; padding:30px; position:relative;">
                    <span id="closeModalBtn" style="position:absolute; top:10px; right:18px; font-size:22px; color:#2B1176; cursor:pointer;">&times;</span>
                    <iframe id="updateProfileFrame" src="" style="width:100%; height:70vh; border:none;"></iframe>
                </div>
            </div>
            <script>
            // Show update profile modal
            document.getElementById('updateProfileLink').onclick = function(e) {
                e.preventDefault();
                // Pass matric as query param if available
                const urlParams = new URLSearchParams(window.location.search);
                const matric = urlParams.get('matric') || '';
                document.getElementById('updateProfileFrame').src = 'update.php' + (matric ? ('?matric=' + encodeURIComponent(matric)) : '');
                document.getElementById('updateProfileModal').style.display = 'flex';
            };
            // Close modal
            document.getElementById('closeModalBtn').onclick = function() {
                document.getElementById('updateProfileModal').style.display = 'none';
                document.getElementById('updateProfileFrame').src = '';
            };
            // Optional: close modal when clicking outside the modal content
            document.getElementById('updateProfileModal').onclick = function(e) {
                if (e.target === this) {
                    this.style.display = 'none';
                    document.getElementById('updateProfileFrame').src = '';
                }
            };
            </script>
        <div class="profile-table" id="profileTable">
        <?php
        // Example: get student by session or query param. Here, we use a sample Matric_No for demo
        $matric_no = isset($_GET['matric']) ? $_GET['matric'] : '';
        if ($matric_no) {
            $sql = "SELECT * FROM student_info WHERE Matric_No = '" . $conn->real_escape_string($matric_no) . "' LIMIT 1";
            $result = $conn->query($sql);
            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                echo "<p><strong>Surname:</strong> " . htmlspecialchars($row['SurName']) . "</p>";
                echo "<p><strong>Other Name:</strong> " . htmlspecialchars($row['OtherName']) . "</p>";
                echo "<p><strong>Matric No:</strong> " . htmlspecialchars($row['Matric_No']) . "</p>";
                echo "<p><strong>Mode Of Entry:</strong> " . htmlspecialchars($row['Mode_Of_Entry']) . "</p>";
                echo "<p><strong>Year Of Admission:</strong> " . htmlspecialchars($row['Year_Of_Admission']) . "</p>";
                echo "<p><strong>Faculty:</strong> " . htmlspecialchars($row['Faculty']) . "</p>";
                echo "<p><strong>Department:</strong> " . htmlspecialchars($row['Department']) . "</p>";
                echo "<p><strong>Programme:</strong> " . htmlspecialchars($row['Programme']) . "</p>";
                echo "<p><strong>Gender:</strong> " . htmlspecialchars($row['Gender']) . "</p>";
                echo "<p><strong>Phone:</strong> " . htmlspecialchars($row['Phone']) . "</p>";
                echo "<p><strong>Address:</strong> " . htmlspecialchars($row['Address']) . "</p>";
                echo "<p><strong>Email:</strong> " . htmlspecialchars($row['Email']) . "</p>";
                echo "<p><strong>Admission Date:</strong> " . htmlspecialchars($row['Admission_date']) . "</p>";
                echo "<p><strong>Level:</strong> " . htmlspecialchars($row['Level']) . "</p>";
                echo "<p><strong>Birth Date:</strong> " . htmlspecialchars($row['BirthDate']) . "</p>";
                echo "<p><strong>Age:</strong> " . htmlspecialchars($row['Age']) . "</p>";
                echo "<p><strong>Jamb Score:</strong> " . htmlspecialchars($row['Jamb_Score']) . "</p>";
            } else {
                echo "<p style='color:red;'>Student not found.</p>";
            }
        } else {
            echo "<p style='color:red;'>No Matric No provided.</p>";
        }
        ?>
        </div>
    </section>
</body>

</html>