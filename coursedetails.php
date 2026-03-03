<?php
include("db.php");

$course_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $conn->prepare("SELECT c.*, i.name AS instructor_name
                        FROM course c
                        LEFT JOIN instructorsmanagementadmin i ON c.id = i.course_id
                        WHERE c.id = ?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("<h2 style='text-align:center; margin-top:50px;'>Course not found!</h2>");
}

$course = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($course['title']) ?> - SkillPro Institute</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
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

body { font-family:'Poppins',sans-serif; margin:0; padding:0; background:#f4f7f6; color:#333; }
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
/* ===== Dropdown Styles ===== */
    .dropdown-menu {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      background: #fff;
      box-shadow: 0 8px 16px rgba(0,0,0,0.2); /* Stronger shadow */
      border-radius: 6px;
      min-width: 200px;
      padding: 8px 0;
      z-index: 200;
      overflow: hidden;
      border-top: 3px solid #007bff; /* Accent border */
    }

    .dropdown-menu a {
      padding: 12px 20px;
      font-weight: 400;
      color: #002D62; /* Deep Navy text */
      transition: background 0.2s, color 0.2s;
    }

    .dropdown-menu a:hover {
      background: #007bff; /* Vibrant Blue background */
      color: #fff;
      font-weight: 500;
    }

    .dropdown:hover .dropdown-menu {
      display: block;
    }

.course-container { max-width:900px; margin:50px auto; background:#fff; padding:30px; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,0.1); }
.course-container img { width:100%; max-height:450px; object-fit:cover; border-radius:12px; transition:0.3s; }
.course-container img:hover { transform:scale(1.02); }
.course-info { margin-top:25px; }
.course-info h2 { color:#007bff; font-weight:700; margin-bottom:15px; font-size:2em; }
.course-info p { line-height:1.8; color:#555; font-size:1em; margin-bottom:25px; }
.course-meta { display:flex; flex-wrap:wrap; gap:15px; margin-bottom:30px; }
.course-meta div { background:#f1f1f1; padding:12px 18px; border-radius:10px; font-weight:600; display:flex; align-items:center; gap:8px; font-size:0.95em; color:#555; }
.course-meta div i { color:#007bff; }
.login-btn {
      width: 50%;
      padding: 12px;
      background: #11c143ff;
      border: none;
      border-radius: 8px;
      color: white;
      font-size: 1em;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s, transform 0.3s;
    }

    .login-btn:hover {
      background: #2fad4aff;
      transform: scale(1.03);
    }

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

@media(max-width:768px){.main-nav ul{flex-direction:column;}.main-nav ul li{margin:8px 0;}.course-meta{flex-direction:column;}}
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
      <li><a href="aboutus.html">About Us</a></li>

     <!-- Dropdown Menu for Branches -->
        <li class="dropdown">
          <a href="#">Branch ▾</a>
          <div class="dropdown-menu">
            <a href="branch.html?branch=colombo">Colombo Branch</a>
            <a href="branch.html?branch=kandy">Kandy Branch</a>
            <a href="branch.html?branch=matara">Matara Branch</a>
          </div>
        </li>

<li><a href="public_courses.php">Courses</a></li>
      <li><a href="contact.php">Contact Us</a></li>

      <!-- Login Dropdown -->
      <li class="dropdown">
        <a href="#">Login ▾</a>
        <div class="dropdown-menu">
          <a href="admin-login.html">Admin</a>
          <a href="instructor-login.php">Instructor</a>
          <a href="student-login.php">Student</a>
        </div>
      </li>

      <li><a href="create-account-students.php">Sign Up</a></li>
    </ul>
  </nav>
</header>




<main class="course-container">
<img src="<?= $course['image_url'] ?>" alt="<?= htmlspecialchars($course['title']) ?>">
<div class="course-info">
<h2><?= htmlspecialchars($course['title']) ?></h2>
<p><?= htmlspecialchars($course['description']) ?></p>

<div class="course-meta">
<div><i class="fas fa-clock"></i> <?= htmlspecialchars($course['duration']) ?></div>
<div><i class="fas fa-money-bill-wave"></i> <?= htmlspecialchars($course['fees']) ?></div>
<div><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($course['location']) ?></div>
<div><i class="fas fa-user"></i> <?= htmlspecialchars($course['instructor_name'] ?? 'TBA') ?></div>
<div><i class="fas fa-laptop-code"></i> <?= htmlspecialchars($course['mode']) ?></div>
</div>
</div>

<button type="button" class="login-btn" onclick="window.location.href='student-register.php'">
    Register
</button>
</main>


<!-- Footer -->
  <footer class="footer">
    <div class="footer-logo-section">
      <img src="Gemini_Generated_Image_nirq6cnirq6cnirq.png" alt="SkillPro Institute">
      <div class="footer-info">
        <span class="footer-text">SkillPro Institute</span>
        <span class="footer-copyright">&copy; 2025 SkillPro. All rights reserved.</span>
      </div>    <!-- Center: Quick Links -->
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

</body>
</html>
