<?php
session_start();

$conn = new mysqli("localhost","root","","skillpro");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

// Handle admin replies
if(isset($_POST['reply'])){
    $inquiry_id = $_POST['inquiry_id'];
    $admin_reply = trim($_POST['admin_reply']);

    $stmt = $conn->prepare("UPDATE inquiries SET admin_reply=?, status='Responded' WHERE inquiry_id=?");
    $stmt->bind_param("si", $admin_reply, $inquiry_id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin-inquiries.php"); 
    exit;
}

// Fetch all inquiries
$inquiries = $conn->query("SELECT * FROM inquiries ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Student Inquiries</title>
<style>
    /* Add to your CSS, at the top or bottom */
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

body{font-family:Arial,sans-serif;background:#f4f6f8;margin:0;padding:0;}
/* ===== Header ===== */
.header{display:flex;justify-content:space-between;align-items:center;padding:10px 50px;background:#003366;position:sticky;top:0;z-index:100;}
.logo{display:flex;align-items:center;gap:15px;}
.logo img{height:50px;}
.logo-text{font-size:1.7em;font-weight:bold;color:#fff;}
.nav ul{list-style:none;display:flex;gap:30px;margin:0;padding:0;}
.nav a{font-weight:bold;color:#fff;text-decoration:none;transition:.3s;}
.nav a:hover{color:#ffcc00;}
/* ===== Container ===== */
.container{width:95%;max-width:1200px;margin:30px auto;background:#fff;padding:20px;border-radius:10px;box-shadow:0 6px 18px rgba(0,0,0,0.08);}
h1{text-align:center;color:#003366;margin-bottom:20px;}
/* Table */
table{width:100%;border-collapse:collapse;}
th,td{padding:10px;border:1px solid #ccc;vertical-align:top;text-align:left;}
th{background:#003366;color:#fff;}
textarea { width:100%; padding:5px; border-radius:5px; border:1px solid #003366; }
.button{padding:5px 10px;background:#28a745;color:#fff;border:none;border-radius:5px;cursor:pointer;}
.button:hover{background:#218838;}

textarea{width:100%;padding:5px;border-radius:5px;border:1px solid #003366;}
.button{padding:5px 12px;background:#28a745;color:#fff;border:none;border-radius:5px;cursor:pointer;}
.button:hover{background:#218838;}
.status{padding:4px 8px;border-radius:5px;font-weight:bold;}
.Pending{background:#ffc107;color:#000;}
.Responded{background:#28a745;color:#fff;}
/* ===== Footer ===== */
.footer{background:#003366;color:#fff;padding:10px 50px;display:flex;justify-content:space-between;flex-wrap:wrap;gap:20px;margin-top:50px;}
.footer-logo-section{display:flex;align-items:center;gap:15px;}
.footer-logo-section img{height:50px;}
.footer-info{display:flex;flex-direction:column;}
.footer-text{font-size:1.2em;font-weight:bold;}
.footer-copyright{font-size:.9em;color:#ccc;}
.social-links img{width:35px;height:35px;margin-left:15px;border-radius:50%;transition:.3s;}
.social-links img:hover{transform:scale(1.2);}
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

<!-- Container -->
<div class="container">
  <h1>📨 Student Inquiries</h1>
  <table>
    <tr>
      <th>ID</th>
      <th>Student</th>
      <th>Email</th>
      <th>Subject</th>
      <th>Message</th>
      <th>Admin Reply</th>
      <th>Status</th>
      <th>Date</th>
    </tr>
    <?php if($inquiries->num_rows > 0): ?>
      <?php while($row = $inquiries->fetch_assoc()): ?>
        <tr>
          <td><?= $row['inquiry_id']; ?></td>
          <td><?= htmlspecialchars($row['student_name']); ?></td>
          <td><?= htmlspecialchars($row['email']); ?></td>
          <td><?= htmlspecialchars($row['subject']); ?></td>
          <td><?= nl2br(htmlspecialchars($row['message'])); ?></td>
          <td>
            <?php if(empty($row['admin_reply'])): ?>
              <form method="POST">
                <input type="hidden" name="inquiry_id" value="<?= $row['inquiry_id']; ?>">
                <textarea name="admin_reply" placeholder="Write reply..."></textarea>
                <button type="submit" name="reply" class="button">Send</button>
              </form>
            <?php else: ?>
              <div style="background:#eefbe9;padding:6px;border-radius:6px;"><?= nl2br(htmlspecialchars($row['admin_reply'])); ?></div>
            <?php endif; ?>
          </td>
          <td><span class="status <?= $row['status']; ?>"><?= $row['status']; ?></span></td>
          <td><?= $row['created_at']; ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="8" style="text-align:center;">No inquiries found.</td></tr>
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
