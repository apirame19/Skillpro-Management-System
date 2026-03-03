<?php
session_start();
$conn = new mysqli("localhost", "root", "", "skillpro");
if ($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$student_id = $_SESSION['student_id'] ?? 1; // Replace with actual login

// Fetch all registrations + status
$sql = "
    SELECT sc.reg_id, c.title AS course_name, 
           COALESCE(sc.status,'Pending') AS status, 
           COALESCE(sc.created_at,'') AS registered_at
    FROM student_courses sc
    JOIN course c ON sc.course = c.id
    WHERE sc.student_id = ?
    ORDER BY sc.reg_id DESC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Enrollments - SkillPro</title>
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

body {margin:0;font-family:Arial,sans-serif;background:#f0f2f5;}
.container {width:90%;max-width:900px;margin:30px auto;background:#fff;padding:20px;border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);}
h1 {text-align:center;margin-bottom:20px;color:#003366;}
table {width:100%; border-collapse:collapse; background:#fff;}
    th, td {padding:10px; border:1px solid #ddd; text-align:left;}
    th {background:#003366; color:#fff;}
.status { padding:4px 8px; border-radius:6px; font-weight:600; }
.status.Accepted { background:#d4f5d8; color:#1b7a2a; }
.status.Rejected { background:#f8d7da; color:#842029; }
.status.Pending { background:#fff3cd; color:#664d03; }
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
    <h1>My Course Registrations</h1>
    <table>
        <tr>
            <th>Course</th>
            <th>Registered On</th>
            <th>Status</th>
        </tr>
        <?php if($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['course_name']) ?></td>
                <td><?= $row['registered_at'] ?></td>
                <td><span class="status <?= $row['status'] ?>"><?= $row['status'] ?></span></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="3" style="text-align:center;">No registrations found.</td></tr>
        <?php endif; ?>
    </table>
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
<?php
$conn->close();
?>
