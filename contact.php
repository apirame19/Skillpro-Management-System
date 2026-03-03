<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "skillpro");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
$replies = [];

// Save user message
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['send_message'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $msg = $conn->real_escape_string($_POST['message']);

    $conn->query("INSERT INTO contact_messages (name,email,subject,message) VALUES ('$name','$email','$subject','$msg')");
    $message = "✅ Your message has been sent successfully!";
}

// Fetch replies
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['check_email'])) {
    $email = $conn->real_escape_string($_POST['check_email']);
    $result = $conn->query("SELECT subject, reply, created_at FROM contact_messages 
                            WHERE email='$email' AND reply IS NOT NULL 
                            ORDER BY created_at DESC");
    while($row = $result->fetch_assoc()) {
        $replies[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - SkillPro Institute</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 0; background:#f4f6f9; color:#333; }
    a { text-decoration: none; color: #007bff; }

    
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

    /* Page Title */
    .page-title { text-align:center; padding:40px 20px; background:#e0f0ff; border-bottom:3px solid #007bff; }
    .page-title h1 { font-size:2.2em; color:#003366; margin:0; }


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

    /* Contact Section */
    .contact-container { max-width:1200px; margin:40px auto; padding:20px; display:flex; flex-wrap:wrap; gap:40px; }
    .contact-info, .contact-box { flex:1 1 400px; background:#fff; padding:20px; border-radius:12px; box-shadow:0 6px 12px rgba(0,0,0,0.1); }
    .contact-info h2, .contact-box h2 { color:#003366; margin-bottom:15px; }
    .contact-box label { display:block; margin:10px 0 5px; font-weight:bold; }
    .contact-box input, .contact-box textarea { width:100%; padding:10px; margin-bottom:15px; border-radius:8px; border:1px solid #ccc; }
    .contact-box button { background:#003366; color:#fff; padding:12px 20px; border:none; border-radius:8px; cursor:pointer; }
    .contact-box button:hover { background:#002244; }
    .message { background:#d4edda; color:#155724; padding:10px; border-radius:8px; margin-bottom:15px; text-align:center; }

    /* Replies */
    .reply-box { margin-top:25px; background:#f9fcff; padding:20px; border-radius:12px; border:1px solid #cce5ff; }
    .reply-item { margin-bottom:15px; padding:12px; border-left:5px solid #007bff; background:#fff; border-radius:8px; }

    /* Map */
    .map { width:90%; margin:40px auto; max-width:1200px; border-radius:12px; overflow:hidden; box-shadow:0 6px 12px rgba(0,0,0,0.2); }

    /* Footer */
    .footer { background:#003366; color:#fff; padding:10px 50px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:20px; margin-top:50px; }
    .footer-logo-section { display:flex; align-items:center; gap:15px; }
    .footer-logo-section img { height:50px; }
    .footer-text { font-size:1.2em; font-weight:bold; }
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

    .social-links img { width:35px; height:35px; margin-left:15px; border-radius:50%; transition:0.3s; }
    .social-links img:hover { transform:scale(1.2); }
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
<!-- Page Title -->
<section class="page-title">
  <h1>Contact Us</h1>
</section>

<!-- Contact Section -->
<section class="contact-container">
  <div class="contact-info">
    <h2>Get in Touch</h2>
    <p><strong>Address:</strong> 123 Main Street, Colombo 03, Sri Lanka</p>
    <p><strong>Phone:</strong> +94 11 234 5678</p>
    <p><strong>Email:</strong> info@skillpro.lk</p>
    <p><strong>Facebook:</strong> SkillProInstitute</p>
    <p><strong>Twitter:</strong> @SkillProEdu</p>
    <p><strong>LinkedIn:</strong> SkillPro</p>
    <img src="Gemini_Generated_Image_nirq6cnirq6cnirq.png" alt="SkillPro Institute">
  </div>

  <div class="contact-box">
    <h2>Send Us a Message</h2>
    <?php if($message): ?><p class="message"><?= $message ?></p><?php endif; ?>
    <form method="POST">
      <label>Full Name</label>
      <input type="text" name="name" required>
      <label>Email Address</label>
      <input type="email" name="email" required>
      <label>Subject</label>
      <input type="text" name="subject" required>
      <label>Message</label>
      <textarea name="message" rows="4" required></textarea>
      <button type="submit" name="send_message">Send Message</button>
    </form>

    <!-- Replies Section -->
    <div class="reply-box">
      <h2>Check Your Replies</h2>
      <form method="POST">
        <label for="check_email">Enter your Email:</label>
        <input type="email" name="check_email" required>
        <button type="submit">View Replies</button>
      </form>

      <?php if(!empty($replies)): ?>
        <?php foreach($replies as $r): ?>
          <div class="reply-item">
            <strong>Subject:</strong> <?= htmlspecialchars($r['subject']) ?><br>
            <strong>Admin Reply:</strong> <?= nl2br(htmlspecialchars($r['reply'])) ?>
          </div>
        <?php endforeach; ?>
      <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['check_email'])): ?>
        <p>No replies found for this email.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Map -->
<div class="map">
  <iframe
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3958.123456!2d79.8612!3d6.9271!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae25979abf7f1ff%3A0x123456789abcdef!2sSkillPro%20Institute!5e0!3m2!1sen!2slk!4v1700000000000!5m2!1sen!2slk"
  width="100%"
  height="450"
  style="border:0;"
  allowfullscreen=""
  loading="lazy"
  referrerpolicy="no-referrer-when-downgrade">
</iframe>

</div>

<!-- Footer -->
<footer class="footer">
  <div class="footer-logo-section">
    <img src="Gemini_Generated_Image_nirq6cnirq6cnirq.png" alt="SkillPro Institute">
    <div>
      <span class="footer-text">SkillPro Institute</span><br>
      <span>&copy; 2025 SkillPro. All rights reserved.</span>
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
