<?php
include("db.php");

$message = "";

// Fetch courses for dropdown
$courses = $conn->query("SELECT id, title FROM course");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $course_id = $_POST['course'];

    // Check if email already exists in student_courses for the same course
    // Check if email already exists in student_courses for the same course
$stmt_check = $conn->prepare("SELECT reg_id FROM student_courses 
    WHERE student_id = (SELECT id FROM studentsmanagementadmin WHERE email=?) 
    AND course = ?");
$stmt_check->bind_param("si", $email, $course_id);
$stmt_check->execute();
$res_check = $stmt_check->get_result();


    if ($res_check->num_rows > 0) {
        $message = "<p style='color:red;'>❌ You have already registered for this course!</p>";
    } else {
        // Check if student exists
        $stmt = $conn->prepare("SELECT id FROM studentsmanagementadmin WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows == 0) {
            $message = "<p style='color:red;'>❌ Student not found! Please register first in the system.</p>";
        } else {
            $student = $res->fetch_assoc();
            $student_id = $student['id'];

            // Insert into student_courses
            $stmt2 = $conn->prepare("INSERT INTO student_courses (student_id, course, status, created_at) 
            VALUES (?, ?, 'Pending', NOW())");
            $stmt2->bind_param("ii", $student_id, $course_id);

            if ($stmt2->execute()) {
                $message = "<p style='color:green;'>✅ Registration submitted! Waiting for admin approval.</p>";
            } else {
                $message = "<p style='color:red;'>❌ Error: " . $stmt2->error . "</p>";
            }
            $stmt2->close();
        }
        $stmt->close();
    }
    $stmt_check->close();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Course Registration - SkillPro</title>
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
/* === Header/Footer === */
body { font-family: Arial, sans-serif; margin: 0; min-height: 100vh; display: flex; flex-direction: column; background: #f4f4f9; }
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

.container {
    flex: 1;
    width: 100%;          /* full width for responsiveness */
    max-width: 515px;     /* limit the maximum width */
    margin: 40px auto;    /* center horizontally with some top/bottom spacing */
    background: #fff;
    padding: 20px;
    border: 2px solid #007bff;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1); /* optional nice shadow */
}
h1 { text-align: center; color: #007bff; margin: 20px 0; }
form { max-width: 500px; margin: auto; display: flex; flex-direction: column; gap: 10px; }
label { font-weight: bold; }
input, select, button { padding: 10px; border-radius: 5px; border: 1px solid #ccc; width: 100%; }
button { background: #28a745; color: #fff; border: none; font-weight: bold; cursor: pointer; transition: 0.3s; }
button:hover { background: #218838; }
.message { text-align: center; margin-bottom: 15px; font-weight: bold; }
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
.footer-center {
  display: flex;
  flex-direction: column;
  text-align: center;
}

.quicklinks-title {
  color: #FFC107;
  font-weight: 600;
  margin-bottom: 10px;
}

.quicklinks {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.quicklinks a {
  color: #fff;
  text-decoration: none;
  font-weight: 500;
}

.quicklinks a:hover { color: #FFC107; }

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

<div class="container">
    <h1>Student Course Registration</h1>

    <?php if($message) echo "<div class='message'>$message</div>"; ?>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="fullname" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Select Course</label>
        <select name="course" required>
            <option value="">-- Choose a Course --</option>
            <?php while($c = $courses->fetch_assoc()): ?>
                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['title']) ?></option>
            <?php endwhile; ?>
        </select>

        <button type="submit">Register</button>
    </form>
</div>

<footer class="footer">
  <div class="footer-logo-section">
    <img src="Gemini_Generated_Image_nirq6cnirq6cnirq.png" alt="SkillPro Logo">
    <div class="footer-info">
      <span class="footer-text">SkillPro Institute</span>
      <span class="footer-copyright">&copy; 2025 SkillPro. All rights reserved.</span>
    </div>
     <!-- Center: Quick Links -->
    <div class="footer-center">
      <h3 class="quicklinks-title">Quick Links</h3>
      <ul class="quicklinks">
        <li><a href="index.php">Home</a></li>
        <li><a href="aboutus.html">About Us</a></li>
        <li><a href="branch.html?branch=colombo">Branch</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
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
