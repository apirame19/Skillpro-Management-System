<?php
session_start();
include("db.php");

// Optional: get user name from session
$user_name = $_SESSION['instructor_name'] ?? $_SESSION['student_name'] ?? 'User';

// Fetch timetable with course
$timetable = $conn->query("
    SELECT t.*, c.title AS course 
    FROM timetable t 
    JOIN course c ON t.course_id = c.id
    ORDER BY c.title, FIELD(t.day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), t.time_slot
");

// Organize by course
$data = [];
while($row = $timetable->fetch_assoc()){
    $data[$row['course']][] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Course Timetable</title>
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

body { font-family: Arial, sans-serif; margin:0; background:#f4f4f9; color:#333; }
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

.container { width: 90%;  margin:40px auto; background:#fff; padding:25px; border: 2px solid #007bff;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);}
h1{text-align:center;color:#007bff;margin-bottom:20px;}
.search-box { margin-bottom:20px; }
.search-box input { width:100%; padding:10px; border-radius:6px; border:1px solid #ccc; font-size:1em; }
.course-block { margin-bottom:30px; }
.course-block h3 {max-width:300px; background:#003366; padding:10px 15px; border-radius:6px; color:#fff; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border:1px solid #ddd; padding: 10px; text-align: center; }
th { background: #2ecbdcff; color: #fff; }
tr:nth-child(even) { background:#f9f9f9; }
.hidden { display:none; }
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
function searchTimetable() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    let rows = document.querySelectorAll("table tbody tr");
    rows.forEach(row => {
        let subject = row.querySelector("td:nth-child(1)").innerText.toLowerCase();
        if(subject.includes(input)){
            row.classList.remove("hidden");
        } else {
            row.classList.add("hidden");
        }
    });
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
<h2>Course Timetable</h2>

<div class="search-box">
<input type="text" id="searchInput" onkeyup="searchTimetable()" placeholder="Search by subject...">
</div>

<?php if(!empty($data)): ?>
    <?php foreach($data as $course => $rows): ?>
        <div class="course-block">
            <h3><?php echo htmlspecialchars($course); ?></h3>
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Day</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($rows as $r): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($r['subject']); ?></td>
                            <td><?php echo htmlspecialchars($r['day']); ?></td>
                            <td><?php echo htmlspecialchars($r['time_slot']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>No timetable available.</p>
<?php endif; ?>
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
