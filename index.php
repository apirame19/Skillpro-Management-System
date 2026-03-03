<?php
// index.php
include("db.php"); // Make sure db.php contains your DB connection

// Fetch upcoming events (future events only, ordered by date)
$events = $conn->query("SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SkillPro Institute - Empowering Future Careers</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    /* ================================================
    Your existing CSS (unchanged) 
    ================================================ */
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Poppins', sans-serif; background-color: #f4f7fc; color: #333; line-height: 1.6; display: flex; flex-direction: column; min-height: 100vh; overflow-x: hidden; }
    a { text-decoration: none; color: inherit; }
    .header { display: flex; justify-content: space-between; align-items: center; padding: 18px 60px; background: linear-gradient(90deg, #002D62, #004D8A); position: sticky; top: 0; z-index: 1000; box-shadow: 0 4px 15px rgba(0,0,0,0.25); }
    .logo { display: flex; align-items: center; gap: 15px; }
    .logo img { height: 45px; }
    .logo-text { font-size: 1.8em; font-weight: 700; color: #fff; letter-spacing: 0.5px; }
    .nav ul { list-style: none; display: flex; gap: 30px; }
    .nav li { position: relative; }
    .nav a { font-weight: 500; color: #fff; padding: 10px 0; transition: all 0.3s ease; display: block; }
    .nav a::after { content: ""; position: absolute; width: 0%; height: 3px; bottom: -8px; left: 0; background: #FFC107; transition: width 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94); border-radius: 2px; }
    .nav a:hover::after { width: 100%; }
    .nav a:hover { color: #FFC107; }
    .dropdown-menu { display: none; position: absolute; top: 100%; left: 0; background: #fff; box-shadow: 0 8px 16px rgba(0,0,0,0.2); border-radius: 6px; min-width: 200px; padding: 8px 0; z-index: 200; overflow: hidden; border-top: 3px solid #007bff; }
    .dropdown-menu a { padding: 12px 20px; font-weight: 400; color: #002D62; transition: background 0.2s, color 0.2s; }
    .dropdown-menu a:hover { background: #007bff; color: #fff; font-weight: 500; }
    .dropdown:hover .dropdown-menu { display: block; }
    /* (Other CSS sections unchanged, including .gov-section, .hero-section, .stats-section, .events-section, .portals-section, .footer, responsive media queries) */
  /* ===== TVEC + Gov Section ===== */
    .gov-section {
      background: #e9efff; /* Lighter, more airy background */
      border-bottom: 1px solid #d0e7ff;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 50px; /* Increased gap */
      padding: 15px 20px; /* Reduced vertical padding for compactness */
      flex-wrap: wrap;
    }
    .gov-item {
      display: flex;
      align-items: center;
      gap: 15px;
      background: #fff;
      padding: 10px 20px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08); /* Refined shadow */
      transition: transform 0.3s ease;
    }
    .gov-item:hover { transform: translateY(-3px); box-shadow: 0 6px 15px rgba(0,0,0,0.12); }
    .gov-item img { height: 40px; border-radius: 4px; object-fit: contain; }
    .gov-text {
      font-size: 0.95em;
      font-weight: 600;
      color: #002D62; /* Deep Navy */
      line-height: 1.4;
    }
    .gov-text small {
      display: block;
      font-size: 0.8em;
      color: #777;
    }

    /* ===== Hero Section ===== */
    .hero-section {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 40px;
      padding: 100px 80px; /* Increased padding */
      max-width: 1300px; /* Wider max-width */
      margin: 40px auto;
      border-radius: 20px;
      background: #ffffff; /* Solid white background */
      box-shadow: 0 15px 40px rgba(0,0,0,0.1); /* Deeper, softer shadow */
    }
    .hero-text {
      flex: 1 1 500px;
      text-align: left; /* Aligned text left for standard readability */
      max-width: 600px;
    }
    .hero-text h1 {
      font-family: 'Poppins', sans-serif;
      font-size: 3.5em; /* Larger, more impactful heading */
      font-weight: 800; /* Extra bold */
      color: #002D62;
      margin-bottom: 25px;
      line-height: 1.2;
    }
    .hero-text p {
      font-size: 1.35em; /* Slightly larger text */
      color: #555;
      margin-bottom: 40px;
      font-weight: 300;
    }
    .cta-button {
      padding: 16px 45px;
      /* Modern, soft gradient using new blue */
      background: linear-gradient(45deg, #007bff, #0056b3);
      color: #fff;
      font-weight: 600;
      font-size: 1.1em;
      border-radius: 50px; /* Pill shape button */
      transition: all 0.3s ease;
      box-shadow: 0 8px 20px rgba(0,123,255,0.4);
      display: inline-block;
    }
    .cta-button:hover {
      background: linear-gradient(45deg, #0056b3, #007bff);
      transform: translateY(-5px);
      box-shadow: 0 12px 25px rgba(0,123,255,0.5);
    }
    .hero-image {
        flex: 1 1 400px;
        display: flex;
        justify-content: flex-end;
    }
    .hero-image img {
      width: 100%;
      max-width: 450px;
      border-radius: 18px;
      border: none; /* Removed thick border */
      box-shadow: 0 15px 35px rgba(0,0,0,0.15); /* More refined shadow */
      transition: transform 0.4s ease;
    }
    .hero-image img:hover { transform: scale(1.02); }

    /* ===== Stats Section ===== */
    .stats-section {
      display: flex;
      justify-content: center;
      gap: 30px;
      flex-wrap: wrap;
      padding: 60px 40px;
      background: #f0f6ff;
      border-top: 1px solid #dce9ff;
      border-bottom: 1px solid #dce9ff;
    }

    .stat-box {
      background: #fff;
      padding: 30px 20px;
      border-radius: 18px;
      text-align: center;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      flex: 1 1 200px;
      min-width: 180px;
      border-left: 5px solid #FFC107; /* Accent line */
    }

    .stat-box h2 {
      font-size: 2.8em; /* Bolder numbers */
      font-weight: 700;
      color: #007bff; /* Vibrant Blue for emphasis */
      margin-bottom: 5px;
    }

    .stat-box p {
      font-size: 1em;
      color: #555;
      font-weight: 500;
    }

    .stat-box:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }

    /* ===== Upcoming Events Section ===== */
    .events-section, .portals-section {
      padding: 90px 40px; /* Increased vertical padding */
      text-align: center;
    }

    .section-title {
      font-size: 2.5em;
      font-weight: 700;
      color: #002D62;
      margin-bottom: 50px;
      position: relative;
    }

    .section-title::after {
      content: "";
      display: block;
      width: 100px;
      height: 4px;
      background: #FFC107;
      margin: 15px auto 0;
      border-radius: 2px;
    }

    .events-container {
      display: flex;
      justify-content: center;
      gap: 40px;
      flex-wrap: wrap;
    }

    .event-card {
      background: #fff;
      padding: 30px;
      border-radius: 18px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
      max-width: 350px;
      transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.3s ease; /* Fun hover effect */
      border-bottom: 5px solid #007bff; /* Accent border */
    }

    .event-card h3 {
      font-size: 1.5em;
      color: #002D62;
      margin-bottom: 10px;
      font-weight: 600;
    }

    .event-date {
      font-weight: 700;
      color: #FFC107;
      margin-bottom: 15px;
      font-size: 1.1em;
      display: block;
    }

    .event-desc {
      font-size: 1em;
      color: #666;
    }

    .event-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    /* ===== Portals Section ===== */
    .portals-section {
      background: #f8faff;
      border-top: 1px solid #e9efff;
    }

    .portals-container {
      display: flex;
      justify-content: center;
      gap: 40px;
      flex-wrap: wrap;
      margin-top: 50px;
    }

    .portal-card {
      background: #fff;
      padding: 30px;
      border-radius: 18px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
      max-width: 320px;
      flex: 1 1 280px;
      transition: all 0.3s ease;
      border: 1px solid #eee;
    }

    .portal-card h3 {
      font-size: 1.6em;
      color: #002D62;
      margin-bottom: 15px;
      font-weight: 700;
    }

    .portal-card p {
      font-size: 1em;
      color: #666;
      margin-bottom: 25px;
    }

    .portal-btn {
      display: inline-block;
      padding: 14px 30px;
      background: #007bff; /* Solid vibrant blue */
      color: #fff;
      font-weight: 600;
      border-radius: 50px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 10px rgba(0,123,255,0.3);
    }

    .portal-btn:hover {
      background: #0056b3;
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(0,123,255,0.4);
    }

    .portal-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.15);
      border-color: #007bff;
    }


    /* ===== Footer ===== */
    .footer {
      /* Deep Navy background */
      background: linear-gradient(90deg, #002D62, #004D8A); 
      color: #fff;
      padding: 30px 60px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 20px;
      margin-top: auto;
      border-top: 3px solid #FFC107; /* Gold accent line */
    }
    .footer-logo-section {
      display: flex;
      align-items: center;
      gap: 15px;
    }
    .footer-logo-section img { height: 45px; }
    .footer-info { display: flex; flex-direction: column; }
    .footer-text { font-size: 1.4em; font-weight: 700; }
    .footer-copyright { font-size: 0.9em; color: #b3cde0; }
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

    .social-links a {
      margin-left: 20px;
      display: inline-block;
      transition: transform 0.3s;
    }
    .social-links img {
      width: 35px; height: 35px;
      border-radius: 50%;
      background: #fff; /* White background for icons */
      padding: 3px;
    }
    .social-links a:hover { transform: translateY(-5px) scale(1.1); }

    /* Responsive */
    @media(max-width: 1024px) {
        .header { padding: 15px 30px; }
        .nav ul { gap: 20px; }
        .hero-section { padding: 80px 40px; }
        .hero-text h1 { font-size: 2.8em; }
    }

    @media(max-width: 768px){
      .header { flex-direction: column; padding: 20px; gap: 15px; }
      .logo-text { font-size: 1.5em; }
      .nav ul { 
        flex-direction: column; 
        gap: 10px; 
        text-align: center; 
        width: 100%;
      }
      .nav a::after { display: none; } /* Remove underline on mobile for cleaner look */
      .nav a:hover { color: #FFC107; background: rgba(255, 255, 255, 0.1); border-radius: 4px; }

      .gov-section { flex-direction: column; gap: 15px; }
      .gov-item { width: 90%; justify-content: flex-start; }

      .hero-section { 
        flex-direction: column; 
        padding: 50px 20px; 
        text-align: center;
        margin: 30px auto;
      }
      .hero-text { text-align: center; }
      .hero-text h1 { font-size: 2.5em; }
      .hero-text p { font-size: 1.2em; }
      .hero-image img { max-width: 90%; }
      .stats-section, .events-section, .portals-section { padding: 60px 20px; }
      .footer { flex-direction: column; text-align: center; padding: 30px 20px; }
      .social-links { margin-top: 15px; }
      .social-links a { margin: 0 10px; }
    }
  </style>
</head>
<body>

<header class="header">
  <div class="logo">
    <img src="Gemini_Generated_Image_nirq6cnirq6cnirq.png" alt="SkillPro Logo">
    <span class="logo-text">SkillPro Institute</span>
  </div>
  <nav class="nav">
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="aboutus.html">About Us</a></li>
      <li class="dropdown">
        <a href="#">Branch &#9662;</a>
        <div class="dropdown-menu">
          <a href="branch.html?branch=colombo">Colombo Branch</a>
          <a href="branch.html?branch=kandy">Kandy Branch</a>
          <a href="branch.html?branch=matara">Matara Branch</a>
        </div>
      </li>
<li><a href="public_courses.php">Courses</a></li>
      <li><a href="contact.php">Contact Us</a></li>
      <li class="dropdown">
        <a href="#">Login &#9662;</a>
        <div class="dropdown-menu">
          <a href="admin-login.html">Admin</a>
          <a href="instructor-login.php">Instructor</a>
          <a href="student-login.html">Student</a>
        </div>
      </li>
      <li><a href="create-account-students.php">Sign Up</a></li>
    </ul>
  </nav>
</header>

<section class="gov-section">
  <div class="gov-item">
    <img src="downloadsrilanka.jpg" alt="Sri Lankan Govt">
    <div class="gov-text">
      Government of Sri Lanka <br>
      <small>இலங்கை அரசு | ශ්‍රී ලංකා රජය</small>
    </div>
  </div>
  <div class="gov-item">
    <img src="downloadtvet.png" alt="TVEC">
    <div class="gov-text">
      Tertiary and Vocational Education Commission (TVEC) <br>
      <small>இலங்கை உயர் & தொழிற்பயிற்சி ஆணையம் | තෘතීයික හා වෘත්තීය අධ්‍යාපන කොමිෂන් සභාව</small>
    </div>
  </div>
</section>

<main>
  <div class="hero-section">
    <div class="hero-text">
     <h1>Empowering **Skills** for Future **Careers**</h1>
        <p>Your journey starts here. Learn, grow, and innovate with our **TVEC-certified** programs, expert instructors, and modern facilities.</p>
      <a href="public_courses.php" class="cta-button">Explore Courses Today</a>
    </div>
    <div class="hero-image">
      <img src="WhatsApp Image 2025-09-27 at 23.07.51_8416e37b.jpg" alt="SkillPro Hero">
    </div>
  </div>
</main>

<hr style="border: 0; height: 1px; background: #ddd; max-width: 1200px; margin: 0 auto;">

<section class="stats-section">
  <div class="stat-box">
    <h2>5,000+</h2>
    <p>Students Enrolled</p>
  </div>
  <div class="stat-box">
    <h2>25+</h2>
    <p>Certified Programs</p>
  </div>
  <div class="stat-box">
    <h2>15 Years</h2>
    <p>Of Educational Excellence</p>
  </div>
  <div class="stat-box">
    <h2>120+</h2>
    <p>Available Course Modules</p>
  </div>
</section>

<section class="events-section">
  <h2 class="section-title">Upcoming Events</h2>
  <div class="events-container">
    <?php
    if($events->num_rows > 0) {
      while($row = $events->fetch_assoc()) {
        echo '<div class="event-card">';
        echo '<h3>'.htmlspecialchars($row['title']).'</h3>';
        echo '<p class="event-date">📅 '.date("F j, Y", strtotime($row['event_date'])).'</p>';
        echo '<p class="event-desc">'.htmlspecialchars($row['description']).'</p>';
        echo '</div>';
      }
    } else {
      echo '<p>No upcoming events at the moment. Stay tuned!</p>';
    }
    ?>
  </div>
</section>

<section class="portals-section">
  <h2 class="section-title">Access Our Dedicated Portals</h2>
  <div class="portals-container">
    <div class="portal-card">
      <h3>Admin Portal</h3>
      <p>Full control to manage courses, instructors, and student data efficiently.</p>
      <a href="admin-login.html" class="portal-btn">Admin Login</a>
    </div>
    <div class="portal-card">
      <h3>Instructor Portal</h3>
      <p>Access teaching materials, manage classes, and track student progress easily.</p>
      <a href="instructor-login.php" class="portal-btn">Instructor Login</a>
    </div>
    <div class="portal-card">
      <h3>Student Portal</h3>
      <p>View course schedules, track progress, access e-learning resources, and connect with faculty.</p>
      <a href="student-login.php" class="portal-btn">Student Login</a>
    </div>
  </div>
</section>

<footer class="footer">
  <div class="footer-logo-section">
    <img src="Gemini_Generated_Image_nirq6cnirq6cnirq.png" alt="SkillPro Logo">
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
