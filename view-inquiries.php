<?php
// Start session if needed
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "skillpro");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch inquiries
$inquiries = $conn->query("SELECT * FROM inquiries ORDER BY created_at DESC");

// Handle admin reply
if (isset($_POST['reply']) && !empty($_POST['inquiry_id'])) {
    $inquiry_id = intval($_POST['inquiry_id']);
    $admin_reply = trim($_POST['admin_reply'] ?? '');
    
    // Update inquiry with admin reply and mark status as Responded
    $stmt = $conn->prepare("UPDATE inquiries SET admin_reply = ?, status = 'Responded' WHERE inquiry_id = ?");
    $stmt->bind_param("si", $admin_reply, $inquiry_id);
    
    if ($stmt->execute()) {
        // Reload the page to show the updated reply
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        echo "Error updating reply: " . $stmt->error;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Inquiries - SkillPro</title>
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

body{font-family:Arial,sans-serif;background:#f0f2f5;}
.container{width:95%;max-width:1200px;margin:30px auto;background:#fff;padding:20px;border: 2px solid #007bff;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);}
h1{text-align:center;color:#007bff;margin-bottom:20px;}
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border:1px solid #ddd; padding: 10px; text-align: center; }
th { background: #003366; color: #fff; }
.status{padding:4px 8px;border-radius:5px;color:#fff;font-weight:bold;}
.Pending{background:#ffc107;color:#000;}
.Responded{background:#28a745;}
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
          <li><a href="admin-login.php">Logout</a></li>
        </ul>
    </nav>
</header>
<div class="container">
<h1>Student Inquiries</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Subject</th>
        <th>Message</th>
        <th>Admin Reply</th>
        <th>Status</th>
        <th>Date</th>
        <th>Action</th>
    </tr>
   <?php while($row = $inquiries->fetch_assoc()): ?>
<tr>
    <td><?= $row['inquiry_id']; ?></td>
    <td><?= htmlspecialchars($row['subject'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
    <td><?= htmlspecialchars($row['message'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
    <td>
        <?= !empty($row['admin_reply']) ? htmlspecialchars($row['admin_reply'], ENT_QUOTES, 'UTF-8') : '<em>No reply yet</em>'; ?>
    </td>
    <td><span class="status <?= htmlspecialchars($row['status'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($row['status'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span></td>
    <td><?= htmlspecialchars($row['created_at'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
    <td>
        <form method="POST">
            <input type="hidden" name="inquiry_id" value="<?= $row['inquiry_id']; ?>">
            <textarea name="admin_reply"><?= htmlspecialchars($row['admin_reply'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea><br>
            <button type="submit" name="reply">Reply</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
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
