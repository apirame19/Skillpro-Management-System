<?php
session_start();
include("db.php");

// Get logged-in student ID from session
$id = $_SESSION['student_id'] ?? 0;
$message = "";

// Fetch current student data
$stmt = $conn->prepare("SELECT * FROM studentsmanagementadmin WHERE id=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $address = $_POST['address'] ?? '';
    $password = $_POST['password'] ?? '';

    // Update query
    if ($password) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE studentsmanagementadmin 
            SET fullname=?, email=?, phone=?, dob=?, gender=?, address=?, password=? 
            WHERE id=?");
        $stmt->bind_param("sssssssi", $fullname, $email, $phone, $dob, $gender, $address, $hashed_password, $id);
    } else {
        $stmt = $conn->prepare("UPDATE studentsmanagementadmin 
            SET fullname=?, email=?, phone=?, dob=?, gender=?, address=? 
            WHERE id=?");
        $stmt->bind_param("ssssssi", $fullname, $email, $phone, $dob, $gender, $address, $id);
    }

    if ($stmt->execute()) {
        $message = "✅ Profile updated successfully!";
        $_SESSION['student_name'] = $fullname;

        // Refresh student data
        $stmt->close();
        $stmt = $conn->prepare("SELECT * FROM studentsmanagementadmin WHERE id=? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $student = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    } else {
        $message = "❌ Update failed: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Profile - SkillPro</title>
<style>
    html, body {height:100%; margin:0;}
body {display:flex; flex-direction:column; font-family:Arial; background:#fff;}

/* Header */
.header {
  display:flex; justify-content:space-between; align-items:center;
  padding:10px 50px; background-color:#003366; box-shadow:0 4px 6px rgba(34,179,143,0.1);
  position:sticky; top:0; z-index:100;
}
.logo {display:flex; align-items:center; gap:15px;}
.logo img {height:50px;}
.logo-text {font-size:1.7em; font-weight:bold; color:#fff;}
.nav ul {list-style:none; display:flex; gap:30px; margin:0; padding:0;}
.nav li {position:relative;}
.nav a {font-weight:bold; display:block; padding:8px 12px; color:#fff; text-decoration:none;}
.nav a:hover {color:#228fc6ff;}

/* Main */
.container {
  flex:1;
  max-width:900px; margin:40px auto; background:#fff;
  padding:50px; border-radius:20px; box-shadow:0 5px 15px rgba(0,0,0,0.2);
}
h1 {text-align:center; color:#003366;}
label {font-weight:bold; margin-top:10px; display:block;}
input, textarea, select {
  width:100%; padding:10px; margin-top:5px;
  border:2px solid #0b1015ff; border-radius:5px;
}
button {
  margin-top:15px; width:100%; padding:12px;
  background:#007bff; color:#fff; border:none;
  border-radius:8px; font-weight:bold; cursor:pointer;
}
button:hover {background:#0056b3;}
.message {text-align:center; margin-bottom:15px; font-weight:bold;}
.message.success {color:green;}
.message.error {color:red;}

/* Footer */
.footer {
  flex-shrink:0;
  background-color:#003366; color:#fff;
  padding:10px 50px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:20px;
}
.footer-logo-section {display:flex; align-items:center; gap:15px;}
.footer-logo-section img {height:50px;}
.footer-info {display:flex; flex-direction:column;}
.footer-text {font-size:1.2em; font-weight:bold; color:#fff;}
.footer-copyright {font-size:0.9em; color:#ccc;}
.social-links img {
  width:35px; height:35px; margin-left:15px;
  border-radius:50%; object-fit:cover; transition:transform 0.3s;
}
.social-links img:hover {transform:scale(1.2);}
</style>
<script>
function enableEdit() {
    document.querySelectorAll('input, select, textarea').forEach(input => input.removeAttribute('readonly'));
    document.getElementById('submitBtn').style.display = 'block';
}
</script>
</head>
<body>
<!-- Header -->
<header class="header">
  <div class="logo">
    <img src="Gemini_Generated_Image_nirq6cnirq6cnirq.png" alt="SkillPro Logo">
    <span class="logo-text">SkillPro Institute</span>
  </div>
  <nav class="nav">
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="student-portal.php">Dashboard</a></li>
      <li><a href="student-login.php">Logout</a></li>
    </ul>
  </nav>
</header>

<!-- Profile -->
<div class="container">
  <h1>Student Profile</h1>
  <?php if($message) echo "<p class='message ".(strpos($message,'✅')!==false?'success':'error')."'>$message</p>"; ?>

  <form method="POST">
    <label>Full Name</label>
    <input type="text" name="fullname" value="<?= htmlspecialchars($student['fullname'] ?? '') ?>" readonly>

    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($student['email'] ?? '') ?>" readonly>

    <label>Phone</label>
    <input type="text" name="phone" value="<?= htmlspecialchars($student['phone'] ?? '') ?>" readonly>

    <label>Date of Birth</label>
    <input type="date" name="dob" value="<?= htmlspecialchars($student['dob'] ?? '') ?>" readonly>

    <label>Gender</label>
    <input type="text" name="gender" value="<?= htmlspecialchars($student['gender'] ?? '') ?>" readonly>

    <label>Address</label>
    <textarea name="address" readonly><?= htmlspecialchars($student['address'] ?? '') ?></textarea>

    <label>Password</label>
    <input type="password" name="password" placeholder="Leave blank to keep current" readonly>

    <button type="button" onclick="enableEdit()">Edit Profile</button>
    <button type="submit" id="submitBtn" style="display:none;">Update Profile</button>
  </form>
</div>

<!-- Footer -->
<footer class="footer">
  <div class="footer-logo-section">
    <img src="Gemini_Generated_Image_nirq6cnirq6cnirq.png" alt="SkillPro Institute">
    <div class="footer-info">
      <span class="footer-text">SkillPro Institute</span>
      <span class="footer-copyright">&copy; 2025 SkillPro. All rights reserved.</span>
    </div>
  </div>
  <div class="social-links">
    <a href="#"><img src="10464408.png" alt="Facebook"></a>
    <a href="#"><img src="sl_z_072523_61700_01.jpg" alt="Twitter"></a>
    <a href="#"><img src="download.jpeg" alt="LinkedIn"></a>
  </div>
</footer>
</body>
</html>