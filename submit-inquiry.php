<?php
session_start();
$conn = new mysqli("localhost","root","","skillpro");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$message = "";

// Example: student info from session (replace with actual login)
$student_id = 1;
$student_name = "John Doe";
$student_email = "johndoe@example.com";

// Handle new inquiry submission
if(isset($_POST['submit_inquiry'])){
    $subject = trim($_POST['subject']);
    $msg = trim($_POST['message']);

    if($subject != "" && $msg != ""){
        $stmt = $conn->prepare("INSERT INTO inquiries (student_id, student_name, email, subject, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $student_id, $student_name, $student_email, $subject, $msg);
        if($stmt->execute()){
            $message = "✅ Inquiry submitted successfully!";
            $subject = $msg = ""; // Clear form
        } else {
            $message = "❌ Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $message = "⚠️ Please fill all fields.";
    }
}

// Fetch all inquiries for this student
$inquiries = $conn->query("SELECT * FROM inquiries WHERE student_id=$student_id ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Inquiries - SkillPro</title>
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

body{font-family:Arial,sans-serif;background:#f0f2f5;margin:0;padding:0;}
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

.container{max-width:800px;margin:30px auto;background:#fff;padding:20px; border: 2px solid #007bff;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);}
h1{text-align:center;color:#007bff;margin-bottom:20px;}
input, textarea{width:100%;padding:8px;margin-bottom:10px;border:1px solid #007bff;border-radius:5px;box-sizing:border-box;}
textarea{resize: vertical;height:100px;}
.button{background:#28a745;color:#fff;padding:10px 15px;border:none;border-radius:5px;cursor:pointer;}
.button:hover{background:#218838;}
.message{padding:10px;margin-bottom:15px;border-radius:5px;}
.success{background:#28a745;color:#fff;}
.error{background:#dc3545;color:#fff;}
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border:1px solid #ddd; padding: 10px; text-align: center; }
th { background: #003366; color: #fff; }
.status{padding:4px 8px;border-radius:5px;font-weight:bold;}
.Pending{background:#ffc107;color:#000;}
.Responded{background:#28a745;color:#fff;}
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
         <li><a href="student-portal.php">Dashboard</a></li>
          <li><a href="student-login.php">Logout</a></li>
        </ul>
    </nav>
</header>

<body>
<div class="container">
<h1>My Inquiries</h1>

<!-- Display messages -->
<?php if($message!=""): ?>
    <div class="message <?php echo strpos($message,'✅')!==false?'success':'error'; ?>">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<!-- Inquiry submission form -->
<form method="POST">
    <input type="text" name="subject" placeholder="Subject" value="<?php echo htmlspecialchars($subject ?? ''); ?>" required>
    
    <textarea name="message" placeholder="Your message" required><?php echo htmlspecialchars($msg ?? ''); ?></textarea>
    
    <button type="submit" name="submit_inquiry" class="button">Submit Inquiry</button>
</form>


<!-- Table of all inquiries and admin replies -->
<table>
<tr><th>Subject</th><th>Message</th><th>Admin Reply</th><th>Status</th><th>Date</th></tr>
<?php if($inquiries->num_rows > 0): ?>
    <?php while($row = $inquiries->fetch_assoc()): ?>
<tr>
<td><?php echo htmlspecialchars($row['subject'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($row['message'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($row['admin_reply'] ?? ''); ?></td>

<td><span class="status <?php echo $row['status']; ?>"><?php echo $row['status']; ?></span></td>
<td><?php echo $row['created_at']; ?></td>
</tr>
    <?php endwhile; ?>
<?php else: ?>
<tr><td colspan="5" style="text-align:center;">No inquiries found.</td></tr>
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
