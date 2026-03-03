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

* { 
    margin: 0; 
    padding: 0; 
    box-sizing: border-box; 
}

html, body {
    height: 100%;
}

body {
    font-family: 'Roboto', sans-serif;
    background: var(--background-light);
    color: var(--text-dark);
    display: flex;
    flex-direction: column;
}

a { 
    text-decoration: none; 
    color: var(--secondary-color);
}

.container {
    flex: 1; 
}

/* HEADER & NAVIGATION */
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

.logo {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo img { 
    height: 45px; 
    border-radius: 50%;
}

.logo-text {
    font-size: 1.6em;
    font-weight: 700;
    color: var(--text-light);
}

.nav ul {
    list-style: none;
    display: flex;
    gap: 25px;
}

.nav a {
    font-weight: 500;
    transition: color 0.3s;
    display: block;
    padding: 8px 10px;
    color: var(--text-light); 
    border-radius: var(--border-radius);
}

.nav a:hover { 
    color: var(--secondary-color); 
    background-color: rgba(255, 255, 255, 0.1);
}

.logout-btn { 
    background: var(--danger-color); 
    color: var(--text-light); 
    padding: 8px 16px; 
    border-radius: var(--border-radius); 
    font-weight: bold; 
    transition: background 0.3s; 
}

.logout-btn:hover { 
    background: #c0392b; 
}

/* PAGE TITLE */
.page-title { 
    text-align: center; 
    padding: 30px 20px; 
    background: linear-gradient(90deg, #d3e5f7, var(--background-light)); 
    border-bottom: 4px solid var(--secondary-color); 
}

.page-title h1 { 
    font-size: 2.8em; 
    color: var(--primary-color); 
    margin-bottom: 5px;
    font-weight: 700;
}

.welcome-message { 
    font-size: 1.1em; 
    color: var(--text-dark); 
    font-weight: 400;
}
/* MAIN DASHBOARD LAYOUT */
.main-container { 
    display: flex; 
    gap: 30px; 
    flex-wrap: wrap; 
    padding: 30px; 
    max-width: 1400px;
    margin: 0 auto;
    width: 100%;
}

/* Dashboard Left (Menu/Navigation) */
.dashboard { 
    flex: 0 0 320px;
    display: flex; 
    flex-direction: column; 
    gap: 15px; 
}

.dashboard-card { 
    background: #003366; 
    border: none;
    border-left: 5px solid var(--primary-color); 
    border-radius: var(--border-radius); 
    padding: 15px; 
    box-shadow: var(--shadow-subtle); 
    transition: all 0.3s ease; 
    overflow: hidden;
}

.dashboard-card:hover { 
    border-left: 5px solid var(--secondary-color);
}

.card-header { 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
    font-weight: 600; 
    font-size: 1.1em; 
    padding-bottom: 10px; 
    margin-bottom: 10px;
    color: #fff;
    cursor: pointer;
    border-bottom: 1px solid #eeeeee;
}

.card-header span { 
    transition: transform 0.25s; 
    color: #fff;
}

.card-content { 
    display: flex; 
    flex-direction: column; 
    gap: 5px; 
}

.card-content a { 
    padding: 10px 15px; 
    background: var(--background-light); 
    color: var(--text-dark); 
    border-radius: 5px; 
    font-weight: 400; 
    transition: background 0.3s, color 0.3s; 
    text-align: left;
    font-size: 0.95em;
    border: 1px solid #e0e0e0;
}

.card-content a:hover { 
    background: var(--secondary-color); 
    color: var(--text-light); 
    transform: none; 
}
/* Right Panel (Widgets/Content) */
.right-panel { 
    flex: 1; 
    display: flex; 
    flex-direction: column; 
    gap: 25px; 
    min-width: 600px;
}

/* Widget Cards */
.widget-card { 
    background: var(--card-bg); 
    border-radius: var(--border-radius); 
    padding: 8px; 
    border: 1px solid #003366;
    box-shadow: var(--shadow-subtle); 
}

.widget-card h3 { 
    font-size: 1.9em; 
    color: var(--primary-color); 
    border-bottom: 2px solid var(--secondary-color); 
    padding-bottom: 10px; 
    margin-bottom: 1px; 
    font-weight: 500;
}

/* STATS GRID */
.stats-grid { 
    display: grid; 
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); 
    gap: 20px; 
}

.stat-item { 
    background: #d3e5f7; 
    padding: 20px; 
    border-radius: var(--border-radius); 
    text-align: center; 
    box-shadow: 0 2px 8px rgba(0, 51, 102, 0.1); 
    transition: transform 0.3s;
}
.stat-item:hover {
    transform: translateY(-3px);
    background: #c6e0ff;
}

.stat-item h4 { 
    color: var(--primary-color); 
    margin-bottom: 5px; 
    font-size: 1em;
    font-weight: 500;
}

.stat-item p { 
    font-size: 2.2em; 
    font-weight: 700; 
    color: var(--secondary-color); 
}

/* NOTICES */
.notice { 
    border-bottom: 1px dashed #cccccc; 
    padding: 60px 0; 
    transition: background 0.2s;
}
.notice:last-child {
    border-bottom: none;
}
.notice:hover {
    background: rgba(0, 123, 255, 0.05);
}

.notice h4 { 
    color: var(--primary-color); 
    margin-bottom: 5px; 
    font-weight: 500;
}

.notice p { 
    margin: 4px 0; 
    color: var(--text-dark); 
    font-size: 0.9em;
}

.notice small { 
    font-size: 0.8em; 
    color: #777; 
    display: block;
}




/* Calendar Full Width */
.calendar-container { width:95%; max-width:1200px; margin:30px auto; background:#fff; border-radius:15px; padding:20px; box-shadow:0 6px 12px rgba(0,0,0,0.1); }
#calendar { width:100%; min-height:600px; }

/* Footer */
.footer { background-color:#003366; color:#fff; padding:10px 50px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:20px; margin-top:auto; }
.footer-logo-section { display:flex; align-items:center; gap:15px; }
.footer-logo-section img { height:50px; }
.footer-info { display:flex; flex-direction:column; }
.footer-text { font-size:1.2em; font-weight:bold; color:#fff; }
.footer-copyright { font-size:0.9em; color:#ccc; }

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

.social-links img { width:35px; height:35px; margin-left:15px; border-radius:50%; object-fit:cover; transition: transform 0.3s; }
.social-links img:hover { transform:scale(1.2); }

/* Responsive */
@media(max-width:900px){ .main-container { flex-direction:column; } .dashboard, .right-panel { flex-basis:100%; max-width:100%; } }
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
      <li><a href="instructor-login.php" class="logout-btn">Logout</a></li>
    </ul>
  </nav>
</header>

<!-- Page Title -->
<section class="page-title">
 <h1>Instructor Dashboard</h1>
 <p class="welcome-message">👋 Welcome back!</p>
</section>

<!-- Main Container -->
<section class="main-container">

 <!-- Left Dashboard Cards -->
 <section class="dashboard">
    <div class="dashboard-card">
      <div class="card-header"> Profile <span><i class="fas fa-users"></i></span></div>
      <div class="card-content">
        <a href="instructor-profile.php">View / Update Profile</a>
      </div>
    </div>
    <div class="dashboard-card">
      <div class="card-header">2. Course Management <span><i class="fas fa-book-open"></i></span></div>
      <div class="card-content">
        <a href="public_courses.php">Browse Courses</a>
        <a href="search-materials">Course Materials</a>
      </div>
    </div>
    <div class="dashboard-card">
      <div class="card-header">3. Course schedule <span><i class="fas fa-timetable"></i></span></div>
      <div class="card-content">
        <a href="admin-timetable.php">View</a>
      </div>
    </div>
    <div class="dashboard-card">
      <div class="card-header">4. Search programmes <span><i class="fas fa-search"></i></span></div>
      <div class="card-content">
        <a href="public_courses.php">Search</a>
      </div>
    </div>
      <div class="dashboard-card">
      <div class="card-header">5. Events <span><i class="fas fa-search"></i></span></div>
      <div class="card-content">
        <a href="ins-event-calander.php">View</a>
      </div>
    </div>
 </section>

 <!-- Right Panel -->
 <div class="right-panel">
   <div class="widget-card">
    <h3>Upcoming Events</h3>
    <?php
    // Fetch next 5 upcoming events from today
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

   <!-- Latest Notices -->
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
 </div>

</section> <!-- End Main Container -->

<!-- Full Width Calendar -->
<section class="calendar-container">
    <div id="calendar"></div>
</section>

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

<!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
  var calendarEl = document.getElementById('calendar');
  var calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,timeGridDay' },
    events: 'fetch-events.php', // Your event source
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
