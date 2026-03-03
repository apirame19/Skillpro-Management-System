<?php
session_start(); 

$conn = new mysqli("localhost", "root", "", "skillpro");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

// Handle admin reply submission
if(isset($_POST['reply'])) {
    $message_id = $_POST['message_id'];
    $admin_reply = trim($_POST['admin_reply']);
    
    if($message_id && $admin_reply) {
        $stmt = $conn->prepare("UPDATE contact_messages SET reply = ? WHERE id = ?");
        $stmt->bind_param("si", $admin_reply, $message_id);
        $stmt->execute();
        $stmt->close();
    }
}

// Fetch all user messages (always, even on first page load)
$messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - User Messages</title>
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

body { font-family: Arial, sans-serif; margin:0; background:#f4f6f9; color:#333; }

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
      margin-top: 50px;
    }

    .footer-logo-section {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .footer-logo-section img {
      height: 50px;
    }

    .footer-info {
      display: flex;
      flex-direction: column;
    }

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

    .social-links img:hover {
      transform: scale(1.2);
    }
/* Container */
.container {width:90%;max-width:1200px;margin:30px auto;background:#fff;padding:20px;border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);}h1{text-align:center;color:#003366;margin-bottom:20px;}

/* Table */
table{width:100%;border-collapse:collapse;}
th,td{padding:10px;border:1px solid #ccc;vertical-align:top;text-align:left;}
th{background:#003366;color:#fff;}
textarea { width:100%; padding:5px; border-radius:5px; border:1px solid #003366; }
.button{padding:5px 10px;background:#28a745;color:#fff;border:none;border-radius:5px;cursor:pointer;}
.button:hover{background:#218838;}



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
<h1>User Messages</h1>
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Subject</th>
<th>Message</th>
<th>Admin Reply</th>
<th>Sent At</th>
<th>Reply</th>

</tr>

<?php if($messages->num_rows > 0): ?>
    <?php while($row = $messages->fetch_assoc()): ?>
<tr>
<td><?= $row['id']; ?></td>
<td><?= htmlspecialchars($row['name']); ?></td>
<td><?= htmlspecialchars($row['email']); ?></td>
<td><?= htmlspecialchars($row['subject']); ?></td>
<td><?= nl2br(htmlspecialchars($row['message'])); ?></td>
<td><?= $row['reply'] ? nl2br(htmlspecialchars($row['reply'])) : '<em>No reply yet</em>'; ?></td>
<td><?= $row['created_at']; ?></td>

<td>
<?php if(!$row['reply']): ?>
<form method="POST">
<input type="hidden" name="message_id" value="<?= $row['id']; ?>">
<textarea name="admin_reply" placeholder="" required></textarea><br>
<button type="submit" name="reply" class="button">Send Reply</button>
</form>
<?php else: ?>
<em>Replied</em>
<?php endif; ?>
</td>
</tr>
    <?php endwhile; ?>
<?php else: ?>
<tr><td colspan="9" style="text-align:center;">No messages found.</td></tr>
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
