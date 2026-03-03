<?php
include("db.php"); // DB connection
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Instructor Dashboard - SkillPro Institute</title>

<!-- FullCalendar CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />

<style>
  :root {
    --primary-color: #003366;
    --secondary-color: #007bff;
    --background-light: #f5f8fb;
    --text-dark: #333333;
    --text-light: #ffffff;
    --card-bg: #ffffff;
    --danger-color: #e74c3c;
    --border-radius: 8px;
    --shadow-subtle: 0 4px 12px rgba(0, 51, 102, 0.1);
}

* { margin: 0; padding: 0; box-sizing: border-box; }
html, body { height: 100%; }

body {
    font-family: 'Roboto', sans-serif;
    background: var(--background-light);
    color: var(--text-dark);
    display: flex;
    flex-direction: column;
}

a { text-decoration: none; color: var(--secondary-color); }
.container { flex: 1; }

/* HEADER */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 50px;
    background-color: var(--primary-color);
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    position: sticky;
    top: 0;
    z-index: 100;
}
.logo { display: flex; align-items: center; gap: 10px; }
.logo img { height: 45px; border-radius: 50%; }
.logo-text { font-size: 1.6em; font-weight: 700; color: var(--text-light); }
.nav ul { list-style: none; display: flex; gap: 25px; }
.nav a { font-weight: 500; display: block; padding: 8px 10px; color: var(--text-light); border-radius: var(--border-radius); }
.nav a:hover { color: var(--secondary-color); background-color: rgba(255, 255, 255, 0.1); }
.logout-btn { background: var(--danger-color); color: #fff; padding: 8px 16px; border-radius: var(--border-radius); font-weight: bold; }
.logout-btn:hover { background: #c0392b; }

/* PAGE TITLE */
.page-title { text-align: center; padding: 30px 20px; background: linear-gradient(90deg, #d3e5f7, var(--background-light)); border-bottom: 4px solid var(--secondary-color); }
.page-title h1 { font-size: 2.8em; color: var(--primary-color); margin-bottom: 5px; font-weight: 700; }
.welcome-message { font-size: 1.1em; color: var(--text-dark); }

/* MAIN CONTAINER */
.main-container { display: flex; gap: 30px; padding: 30px; max-width: 1400px; margin: 0 auto; width: 100%; }

/* LEFT MENU */
.dashboard { flex: 0 0 320px; display: flex; flex-direction: column; gap: 15px; }
.dashboard-card { background: #003366; border-radius: var(--border-radius); padding: 15px; box-shadow: var(--shadow-subtle); }
.card-header { color: #fff; font-weight: 600; margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
.card-content a { display: block; padding: 10px; background: var(--background-light); margin: 5px 0; border-radius: 5px; color: var(--text-dark); }
.card-content a:hover { background: var(--secondary-color); color: #fff; }

/* RIGHT PANEL */
.right-panel { flex: 1; display: flex; flex-direction: column; gap: 25px; }

/* EVENTS + NOTICES SIDE BY SIDE */
.widget-row { display: flex; gap: 25px; flex-wrap: wrap; }
.widget-card {
    flex: 1;
    min-width: 300px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0px 2px 6px rgba(0,0,0,0.1);
    padding: 20px;
}
.widget-card h3 {
    font-size: 1.6em;
    color: var(--primary-color);
    border-bottom: 2px solid var(--secondary-color);
    padding-bottom: 10px;
    margin-bottom: 15px;
}
.notice { border-bottom: 1px dashed #ccc; padding: 10px 0; }
.notice:last-child { border-bottom: none; }

/* CALENDAR */
.calendar-container { width:95%; max-width:1200px; margin:30px auto; background:#fff; border-radius:15px; padding:20px; box-shadow:0 6px 12px rgba(0,0,0,0.1); }
#calendar { width:100%; min-height:600px; }

/* FOOTER */
.footer { background: #003366; color: #fff; padding: 10px 50px; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 20px; margin-top: auto; }
.footer-logo-section { display: flex; align-items: center; gap: 15px; }
.footer-logo-section img { height: 50px; }
.footer-text { font-size: 1.2em; font-weight: bold; }
.footer-copyright { font-size: 0.9em; color: #ccc; }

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

.social-links img { width: 35px; height: 35px; border-radius: 50%; margin-left: 15px; transition: transform 0.3s; }
.social-links img:hover { transform: scale(1.2); }

/* RESPONSIVE */
@media(max-width:900px){ .main-container { flex-direction:column; } .dashboard, .right-panel { width: 100%; } }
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
      <li><a href="aboutus.html">About us</a></li>
      <li><a href="student-login.php" class="logout-btn">Logout</a></li>
    </ul>
  </nav>
</header>

<!-- Page Title -->
<section class="page-title">
 <h1>Student Dashboard</h1>
 <p class="welcome-message">👋 Welcome back!</p>
</section>

<!-- Main Container -->
<section class="main-container">

  <!-- Left Dashboard Cards -->
  <section class="dashboard">
    <div class="dashboard-card">
      <div class="card-header"> Profile <span>▾</span></div>
      <div class="card-content">
        <a href="student-profile.php">View / Update Profile</a>
      </div>
    </div>
    <div class="dashboard-card">
      <div class="card-header">2. Course Management <span>▾</span></div>
      <div class="card-content">
        <a href="public_courses.php">Browse Courses</a>
        <a href="search-materials.php">Course Materials</a>
      </div>
    </div>
    <div class="dashboard-card">
      <div class="card-header">3. Course schedule <span>▾</span></div>
      <div class="card-content">
        <a href="timetable.php">View</a>
      </div>
    </div>
    <div class="dashboard-card">
      <div class="card-header">4. Search programmes <span>▾</span></div>
      <div class="card-content">
        <a href="public_courses.php">Search</a>
      </div>
    </div>
    <div class="dashboard-card">
      <div class="card-header">5. Enrollments <span>▾</span></div>
      <div class="card-content">
        <a href="my_enrollments.php">View enrollment status</a>
      </div>
    </div>
    <div class="dashboard-card">
      <div class="card-header">6. inquiries <span>▾</span></div>
      <div class="card-content">
        <a href="submit-inquiry.php">submit</a>
      </div>
    </div>
     <div class="dashboard-card">
      <div class="card-header">7. event calander <span>▾</span></div>
      <div class="card-content">
        <a href="student-event-calendar.php">view</a>
      </div>
    </div>
  </section>

  <!-- Right Side Widgets -->
  <section class="right-panel">

    <!-- Upcoming Events -->
    <div class="widget-card">
      <h3>Upcoming Events</h3>
      <?php
      $today = date('Y-m-d');
      $upcoming = $conn->query("SELECT * FROM events WHERE event_date >= '$today' ORDER BY event_date ASC LIMIT 5");
      if($upcoming->num_rows > 0){
          while($event = $upcoming->fetch_assoc()){
              echo '<div class="notice">';
              echo '<h4>'.htmlspecialchars($event['title']).'</h4>';
              echo '<p>📅 '.date('F j, Y', strtotime($event['event_date'])).'</p>';
              if(!empty($event['description'])){
                  echo '<small>'.nl2br(htmlspecialchars($event['description'])).'</small>';
              }
              echo '</div>';
          }
      } else {
          echo '<p>No upcoming events.</p>';
      }
      ?>
    </div>

    <!-- Latest Notices (directly below Upcoming Events) -->
    <div class="widget-card">
      <h3>Latest Notices</h3>
      <?php
      $notices = $conn->query("SELECT * FROM notices ORDER BY posted_on DESC LIMIT 5");
      if($notices->num_rows>0){
        while($row=$notices->fetch_assoc()){
          echo '<div class="notice"><h4>'.htmlspecialchars($row['title']).'</h4>';
          echo '<p>'.nl2br(htmlspecialchars($row['description'])).'</p>';
          echo '<small>Posted by: '.$row['posted_by'].' | On: '.$row['posted_on'].'</small></div>';
        }
      } else { echo '<p>No notices available.</p>'; }
      ?>
    </div>

  </section>
</section>


<!-- Calendar -->
<section class="calendar-container">
    <div id="calendar"></div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="footer-logo-section">
    <img src="Gemini_Generated_Image_nirq6cnirq6cnirq.png" alt="SkillPro Institute">
    <div>
      <span class="footer-text">SkillPro Institute</span><br>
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

<!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
  var calendarEl = document.getElementById('calendar');
  var calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,timeGridDay' },
    events: 'fetch-events.php',
    eventColor: '#007bff',
    eventDisplay: 'block',
     height: 500,
    eventClick: function(info){
        alert(info.event.title + "\n\n" + info.event.extendedProps.description);
    }
  });
  calendar.render();
});
</script>

</body>
</html>
