<?php
session_start();
$conn = new mysqli("localhost", "root", "", "skillpro");
if ($conn->connect_error) die("Connection failed: ".$conn->connect_error);

// -----------------------
// Handle Accept/Reject (POST safer)
// -----------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['reg_id'])) {
    $action = $_POST['action'];
    $reg_id = (int) $_POST['reg_id'];

    // Get student_id and course from student_courses
    $fetch = $conn->prepare("SELECT student_id, course FROM student_courses WHERE reg_id=?");
    $fetch->bind_param("i", $reg_id);
    $fetch->execute();
    $row = $fetch->get_result()->fetch_assoc();

    if ($row) {
        $student_id = $row['student_id'];
        $course_id  = $row['course'];

        if ($action === "accept") {
            // Update student_courses
            $update = $conn->prepare("UPDATE student_courses SET status='Accepted' WHERE reg_id=?");
            $update->bind_param("i", $reg_id);
            $update->execute();

            // Insert into enrollments (prevent duplicate with IGNORE)
            $insert = $conn->prepare("
                INSERT IGNORE INTO enrollments (student_id, course, enrolled_at) 
                VALUES (?, ?, NOW())
            ");
            $insert->bind_param("ii", $student_id, $course_id);
            $insert->execute();

        } elseif ($action === "reject") {
            $update = $conn->prepare("UPDATE student_courses SET status='Rejected' WHERE reg_id=?");
            $update->bind_param("i", $reg_id);
            $update->execute();
        }
    }

   
}

// -----------------------
// CSV export (Accepted only)
// -----------------------
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $stmt = $conn->prepare("
        SELECT sc.reg_id, s.id AS student_id, s.fullname, s.email, s.phone, c.title AS course_name, 
               COALESCE(sc.status,'Pending') AS status, COALESCE(sc.created_at,'') AS created_at
        FROM student_courses sc
        JOIN studentsmanagementadmin s ON sc.student_id = s.id
        JOIN course c ON sc.course = c.id
        WHERE sc.status='Accepted'
        ORDER BY sc.reg_id DESC
    ");
    $stmt->execute();
    $result = $stmt->get_result();

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=accepted_enrollments.csv');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Reg ID','Student ID','Full Name','Email','Phone','Course','Status','Registered At']);

    while ($r = $result->fetch_assoc()) {
        fputcsv($out, [
            $r['reg_id'], $r['student_id'], $r['fullname'], $r['email'],
            $r['phone'], $r['course_name'], $r['status'], $r['created_at']
        ]);
    }
    fclose($out);
    exit;
}

// -----------------------
// Fetch all registrations
// -----------------------
$sql = "
    SELECT sc.reg_id, s.id AS student_id, s.fullname, s.email, s.phone, c.title AS course_name,
           COALESCE(sc.status,'Pending') AS status, COALESCE(sc.created_at,'') AS created_at
    FROM student_courses sc
    JOIN studentsmanagementadmin s ON sc.student_id = s.id
    JOIN course c ON sc.course = c.id
    ORDER BY sc.reg_id DESC
";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Enrollments - SkillPro</title>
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

body { font-family: Arial,sans-serif; background:#f4f6f8; margin:0; padding:0; }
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

.container { width: 90%;max-width:1300px; margin:30px auto; background:#fff; padding:20px; border: 2px solid #007bff;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);}
h1 { color:#007BFF; margin-bottom:12px; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border:1px solid #ddd; padding: 10px; text-align: center; }
th { background: #003366; color: #fff; }
form { display:inline; }
button { padding:6px 10px; border-radius:6px; font-weight:600; border:none; cursor:pointer; }
.accept { background:#28a745; color:#fff; }
.reject { background:#dc3545; color:#fff; }
a.export { background:#007BFF; color:#fff; padding:6px 10px; border-radius:6px; text-decoration:none; }
.status { padding:4px 8px; border-radius:6px; font-weight:700; }
.status.Accepted { background:#d4f5d8; color:#1b7a2a; }
.status.Rejected { background:#f8d7da; color:#842029; }
.status.Pending { background:#fff3cd; color:#664d03; }
tr:hover td { background:#fbfdff; }
.no-data { padding:20px; text-align:center; color:#666; }
.topbar { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:10px; align-items:center; }
input[type="search"]{ padding:6px 10px; border-radius:6px; border:1px solid #cde0ff; width:220px;}
button.primary{ background:#007BFF; color:#fff; border:none; cursor:pointer; border-radius:6px; padding:6px 10px; }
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
</head>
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



<body>
<div class="container">
    <h1>All Enrollments (Admin)</h1>

    <div class="topbar">
        <form method="get" style="margin:0;">
            <input type="search" name="search" placeholder="Search by student or course">
            <button type="submit" class="primary">Search</button>
        </form>
        <a href="?export=csv" class="export">Export Accepted CSV</a>
    </div>

    <?php if($result->num_rows === 0): ?>
        <div class="no-data">No enrollments found.</div>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Reg ID</th>
                <th>Student</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Course</th>
                <th>Status</th>
                <th>Registered At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($r = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $r['reg_id'] ?></td>
                <td><?= htmlspecialchars($r['fullname']) ?> (ID: <?= $r['student_id'] ?>)</td>
                <td><?= htmlspecialchars($r['email']) ?></td>
                <td><?= htmlspecialchars($r['phone']) ?></td>
                <td><?= htmlspecialchars($r['course_name']) ?></td>
                <td><span class="status <?= $r['status'] ?>"><?= $r['status'] ?></span></td>
                <td><?= $r['created_at'] ?></td>
                <td>
                    <?php if($r['status'] === 'Pending'): ?>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="reg_id" value="<?= $r['reg_id'] ?>">
                            <button type="submit" name="action" value="accept" class="accept">Accept</button>
                            <button type="submit" name="action" value="reject" class="reject">Reject</button>
                        </form>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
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
<?php
$conn->close();
?>
