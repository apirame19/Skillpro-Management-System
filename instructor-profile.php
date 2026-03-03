<?php
session_start();
include("db.php");



$id = $_SESSION['instructor_id'];
$message = "";

// Fetch current instructor data
$stmt = $conn->prepare("SELECT * FROM instructorsmanagementadmin WHERE id=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$instructor = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $department = $_POST['department'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $qualification = $_POST['qualification'] ?? '';
    $employment_type = $_POST['employment_type'] ?? '';
    $course_id = $_POST['course_id'] ?? '';
    $image_path = $_POST['current_image'] ?? 'uploads/default.png';

    // Profile image upload
    if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $image_path = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $image_path);
    }

    // Update query
    if ($password) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE instructorsmanagementadmin SET name=?, email=?, password=?, department=?, subject=?, qualification=?, image_url=?, employment_type=?, course_id=? WHERE id=?");
        $stmt->bind_param("ssssssssii", $name, $email, $hashed_password, $department, $subject, $qualification, $image_path, $employment_type, $course_id, $id);
    } else {
        $stmt = $conn->prepare("UPDATE instructorsmanagementadmin SET name=?, email=?, department=?, subject=?, qualification=?, image_url=?, employment_type=?, course_id=? WHERE id=?");
        $stmt->bind_param("ssssssiii", $name, $email, $department, $subject, $qualification, $image_path, $employment_type, $course_id, $id);
    }

    if ($stmt->execute()) {
        $message = "✅ Profile updated successfully!";
        $_SESSION['instructor_name'] = $name;
        // Refresh data
        $stmt->close();
        $stmt = $conn->prepare("SELECT * FROM instructorsmanagementadmin WHERE id=? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $instructor = $stmt->get_result()->fetch_assoc();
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
<title>Instructor Profile - SkillPro</title>
<style>
    html, body {
    height: 100%;
    margin: 0;
}

body {
    display: flex;
    flex-direction: column;
}

.container {
    flex: 1; /* This makes the main content expand to fill available space */
}

/* Footer stays at bottom */
.footer {
    flex-shrink: 0;
}
/* ===== Header ===== */
.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px 50px;
  background-color: #003366;
  box-shadow: 0 4px 6px rgba(34, 179, 143, 0.1);
  position: sticky;
  top: 0;
  z-index: 100;
}

.logo {
  display: flex;
  align-items: center;
  gap: 15px;
}

.logo img { height: 50px; }

.logo-text {
  font-size: 1.7em;
  font-weight: bold;
  color: #fff;
}

.nav ul {
  list-style: none;
  display: flex;
  gap: 30px;
  margin: 0;
  padding: 0;
}

.nav li { position: relative; }

.nav a {
  font-weight: bold;
  transition: color 0.3s;
  display: block;
  padding: 8px 12px;
  color: #fff;  /* Always white */
  text-decoration: none;
}

.nav a:hover { color: #228fc6ff; }


body { font-family: Arial; background:#fff; padding:20px; }
.container { max-width:1100px; margin:auto; background:#fff; padding:80px; border-radius:20px; box-shadow:0 5px 15px rgba(0,0,0,0.2);}
h1 { text-align:center; color:#003366; }
label { font-weight:bold; margin-top:0px; display:block; }
input[type=text], input[type=email], input[type=password], select { width:100%; padding:10px; margin-top:5px; border:2px solid #0b1015ff; border-radius:5px; }
button { margin-top:15px; width:100%; padding:12px; background:#007bff; color:#fff; border:none; border-radius:8px; font-weight:bold; cursor:pointer; }
button:hover { background:#0056b3; }
.message { text-align:center; margin-bottom:15px; color:green; font-weight:bold; }
img.profile { display:block; margin: 0 auto 15px; width:120px; height:120px; border-radius:50%; object-fit:cover; border:2px solid #007bff; }
/* ===== Footer ===== */
.footer {
  background-color: #003366;
  color: #fff;
  padding: 10px 50px;
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 20px;
  margin-top: auto; /* pushes footer to bottom */
}

.footer-logo-section {
  display: flex;
  align-items: center;
  gap: 15px;
}

.footer-logo-section img { height: 50px; }

.footer-info { display: flex; flex-direction: column; }

.footer-text {
  font-size: 1.2em;
  font-weight: bold;
  color: #fff;
}

.footer-copyright {
  font-size: 0.9em;
  color: #ccc;
}

.social-links img {
  width: 35px;
  height: 35px;
  margin-left: 15px;
  border-radius: 50%;
  object-fit: cover;
  transition: transform 0.3s;
}

.social-links img:hover { transform: scale(1.2); }
</style>
<script>
function enableEdit() {
    document.querySelectorAll('input, select').forEach(input => input.removeAttribute('readonly'));
    document.querySelector('input[type=file]').removeAttribute('disabled');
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
         <li><a href="instructor-portal.php">Dashboard</a></li>
          <li><a href="instructor-login.php">Logout</a></li>
        </ul>
    </nav>
</header>

<div class="container">
<h1>Instructor Profile</h1>
<?php if($message) echo "<p class='message'>{$message}</p>"; ?>

<img src="<?= htmlspecialchars($instructor['image_url'] ?? 'uploads/default.png') ?>" alt="Profile Picture" class="profile">

<form method="POST" enctype="multipart/form-data">
<input type="hidden" name="current_image" value="<?= htmlspecialchars($instructor['image_url'] ?? 'uploads/default.png') ?>">

<label>Name</label>
<input type="text" name="name" value="<?= htmlspecialchars($instructor['name'] ?? '') ?>" readonly>

<label>Email</label>
<input type="email" name="email" value="<?= htmlspecialchars($instructor['email'] ?? '') ?>" readonly>

<label>Password</label>
<input type="password" name="password" placeholder="Leave blank to keep current" readonly>

<label>Department</label>
<input type="text" name="department" value="<?= htmlspecialchars($instructor['department'] ?? '') ?>" readonly>

<label>Subject</label>
<input type="text" name="subject" value="<?= htmlspecialchars($instructor['subject'] ?? '') ?>" readonly>

<label>Qualification</label>
<input type="text" name="qualification" value="<?= htmlspecialchars($instructor['qualification'] ?? '') ?>" readonly>

<label>Employment Type</label>
<input type="text" name="employment_type" value="<?= htmlspecialchars($instructor['employment_type'] ?? '') ?>" readonly>

<label>Course ID</label>
<input type="text" name="course_id" value="<?= htmlspecialchars($instructor['course_id'] ?? '') ?>" readonly>

<label>Change Profile Picture</label>
<input type="file" name="image" disabled>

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

</body>
</html>
