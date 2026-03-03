<?php
include("db.php");

// Fetch all instructors with their course names
$sql = "SELECT i.*, c.title AS course 
        FROM instructorsmanagementadmin i
        LEFT JOIN course c ON i.course_id = c.id
        ORDER BY i.id ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Instructors</title>
<link rel="stylesheet" href="courses-style.css">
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

/* General Page Styling */
body { 
    font-family: 'Segoe UI', Arial, sans-serif; 
    background: #f8f9fc; 
    margin: 0; 
    padding: 0;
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

.container { 
    width: 90%; 
    margin: 40px auto; 
}

/* Title */
h1 { 
    text-align: center; 
    color: #003366; 
    font-size: 2rem; 
    margin-bottom: 25px; 
}

/* Grid Layout */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

/* Instructor Card */
.card {
    background: #fff; 
    padding: 20px; 
    border: 1px solid #ddd;
    border-radius: 8px; 
    text-align: center;
    transition: border-color 0.2s ease, background 0.2s ease;
}
.card:hover {
    border-color: #003366;
    background: #fdfdfd;
}
.card img { 
    width: 110px; 
    height: 110px; 
    border-radius: 50%; 
    object-fit: cover; 
    margin-bottom: 12px; 
    border: 2px solid #ccc;
}
.card h2 { 
    color: #003366; 
    margin: 8px 0; 
    font-size: 1.2rem; 
}
.card p { 
    font-size: 0.95rem; 
    margin: 5px 0; 
    color: #444;
}
.card strong { color: #000; }

/* Back Button */
.back-btn {
    display:inline-block;
    padding:10px 18px;
    margin:35px auto 20px;
    background:#003366;
    color:#fff;
    border-radius:6px;
    text-decoration:none;
    font-weight: 500;
    transition: background 0.2s ease;
}
.back-btn:hover {
    background:#0055a5;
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
         <li><a href="adminportal.php">Dashboard</a></li>
          <li><a href="admin-login.html">Logout</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    <h1>All Instructors</h1>

    <?php if ($result->num_rows > 0): ?>
        <div class="grid">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card">
                <img src="<?= $row['image_url'] ?>" alt="Instructor">
                <h2><?= htmlspecialchars($row['name']) ?></h2>
                <p><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></p>
                <p><strong>Department:</strong> <?= htmlspecialchars($row['department']) ?></p>
                <p><strong>Subject:</strong> <?= htmlspecialchars($row['subject']) ?></p>
                <p><strong>Qualification:</strong> <?= htmlspecialchars($row['qualification']) ?></p>
                <p><strong>Employment Type:</strong> <?= htmlspecialchars($row['employment_type']) ?></p>
                <p><strong>Course Assigned:</strong> <?= $row['course'] ?: "—" ?></p>
            </div>
        <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p style="text-align:center; font-size:1.1rem;">No instructors found.</p>
    <?php endif; ?>

    <div style="text-align:center;">
        <a href="instructor-management.php" class="back-btn">⬅ Back to Instructor Management</a>
    </div>
</div>
<!-- Footer -->
  <footer class="footer">
    <div class="footer-logo-section">
      <img src="Gemini_Generated_Image_nirq6cnirq6cnirq.png" alt="SkillPro Institute">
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

</body>
</html>
