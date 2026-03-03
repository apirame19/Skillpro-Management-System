<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "skillpro";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT c.id, c.title, c.minidescription, c.description, c.category, 
               c.location, c.mode, c.duration, c.fees, c.image_url, 
               GROUP_CONCAT(i.name SEPARATOR ', ') AS instructor_name
        FROM course c
        LEFT JOIN instructorsmanagementadmin i ON c.id = i.course_id
        GROUP BY c.id
        ORDER BY c.id ASC";


$result = $conn->query($sql);
$courses = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
}

// Fetch distinct instructors for filter dropdown
$inst_sql = "SELECT DISTINCT name FROM instructorsmanagementadmin ORDER BY name ASC";
$inst_result = $conn->query($inst_sql);
$instructors = [];
if ($inst_result && $inst_result->num_rows > 0) {
    while ($row = $inst_result->fetch_assoc()) {
        if(!empty($row['name'])){
            $instructors[] = $row['name'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Browse Courses - SkillPro Institute</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
/* ----- same CSS as before ----- */
body { font-family:'Poppins',sans-serif; margin:0; padding:0; background:#f4f7f6; color:#333; }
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

    .logo img {
      height: 50px;
    }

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

    .nav li {
      position: relative;
    }

    .nav a {
      font-weight: bold;
      transition: color 0.3s;
      display: block;
      padding: 8px 12px;
      color: #fff;
    }

    .nav a:hover {
      color: #fff;
    }

    /* ===== Dropdown Styles ===== */
    .dropdown {
      position: relative;
    }

    .dropdown-menu {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      background: #fff;
      box-shadow: 0 4px 8px rgba(0,0,0,0.15);
      border-radius: 8px;
      min-width: 180px;
      z-index: 200;
    }

    .dropdown-menu a {
      padding: 10px 15px;
      font-weight: normal;
      color: #003366;
    }

    .dropdown-menu a:hover {
      background: #003366;
      color: #fff;
    }

    .dropdown:hover .dropdown-menu {
      display: block;
    }

/* logout-btn removed */
.course-page-container { padding:40px 5%; max-width:1400px; margin:auto; }
h1 { text-align:center; color:#003366; margin-bottom:30px; }
/* ---- rest same as before ---- */
.search-and-filter-bar { display:flex; flex-wrap:wrap; justify-content:space-between; background:#fff; padding:20px; border-radius:8px; margin-bottom:30px; box-shadow:0 2px 5px rgba(0,0,0,0.05); }
.search-box { display:flex; flex:1; max-width:400px; margin-bottom:15px; }
.search-box input { width:100%; padding:12px; border:1px solid #ddd; border-radius:25px 0 0 25px; outline:none; font-size:1em; }
.search-box button { background:#007bff; color:#fff; border:none; padding:12px 18px; border-radius:0 25px 25px 0; cursor:pointer; font-size:1em; }
.filter-group { margin:0 10px 15px 0; display:flex; align-items:center; }
.filter-group label { font-weight:600; margin-right:8px; color:#555; }
.filter-group select { padding:10px; border:1px solid #ddd; border-radius:8px; font-size:1em; }
.course-list-container { display:grid; grid-template-columns:repeat(auto-fit,minmax(350px,1fr)); gap:30px; }
.course-card { background:#fff; border-radius:15px; box-shadow:0 6px 18px rgba(0,0,0,0.1); overflow:hidden; transition:transform 0.3s ease; min-height:480px; display:flex; flex-direction:column; }
.course-card:hover { transform:translateY(-12px); }
.course-card-image { width:100%; height:250px; object-fit:cover; background:#e9ecef; }
.course-card-content { padding:25px; flex:1; display:flex; flex-direction:column; }
.course-card-content h3 { margin-top:0; color:#003366; font-size:1.4em; margin-bottom:12px; }
.course-card-content p { font-size:1em; color:#555; line-height:1.6; flex-grow:1; }
.course-meta { display:grid; grid-template-columns:1fr 1fr; gap:8px; font-size:0.9em; color:#666; margin-top:15px; }
.course-meta span { display:flex; align-items:center; }
.course-meta i { margin-right:6px; color:#007bff; }
.course-card-link { display:block; text-align:center; text-decoration:none; background:#003366; color:#fff; padding:14px; margin-top:20px; border-radius:25px; transition:0.3s; font-weight:600; }
.course-card-link:hover { background:#0056b3; }
.footer { background-color:#003366; color:#fff; padding:20px 50px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:20px; margin-top:40px; }
.footer-logo-section { display:flex; align-items:center; gap:15px; }
.footer-info { display:flex; flex-direction:column; }
.footer-text { font-size:1.3em; font-weight:bold; color:#fff; }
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

.social-links img { width:40px; height:40px; margin-left:15px; border-radius:50%; object-fit:cover; transition: transform 0.3s; }
.social-links img:hover { transform:scale(1.2); }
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
          <a href="#">Branch <span style="font-size:0.8em;">&#9662;</span></a> <div class="dropdown-menu">
            <a href="branch.html?branch=colombo">Colombo Branch</a>
            <a href="branch.html?branch=kandy">Kandy Branch</a>
            <a href="branch.html?branch=matara">Matara Branch</a>
          </div>
        </li>

      <li><a href="public_courses.php">Courses</a></li>
      <li><a href="contact.php">Contact Us</a></li>

      <li class="dropdown">
        <a href="#">Login <span style="font-size:0.8em;">&#9662;</span></a>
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


<main class="course-page-container">
<h1>Our Training Programs</h1>

<div class="search-and-filter-bar">
    <div class="search-box">
        <input type="text" id="course-search" placeholder="Search courses or instructors...">
        <button><i class="fas fa-search"></i></button>
    </div>

    <div class="filter-group">
        <label>Category:</label>
        <select id="category-filter">
            <option value="all">All</option>
            <option value="ict">ICT</option>
            <option value="plumbing">Plumbing</option>
            <option value="welding">Welding</option>
            <option value="hotel-management">Hotel Management</option>
            <option value="workshop">Workshop</option>
        </select>
    </div>

    <div class="filter-group">
        <label>Location:</label>
        <select id="location-filter">
            <option value="all">All</option>
            <option value="colombo">Colombo</option>
            <option value="kandy">Kandy</option>
            <option value="matara">Matara</option>
            <option value="online">Online</option>
        </select>
    </div>

    <div class="filter-group">
        <label>Duration:</label>
        <select id="duration-filter">
            <option value="all">All</option>
            <option value="3 months">3 Months</option>
            <option value="4 months">4 Months</option>
            <option value="5 months">5 Months</option>
            <option value="6 months">6 Months</option>
            <option value="1 year">1 Year</option>
        </select>
    </div>

    <div class="filter-group">
        <label>Instructor:</label>
        <select id="instructor-filter">
            <option value="all">All</option>
            <?php foreach($instructors as $inst): ?>
                <option value="<?= strtolower($inst) ?>"><?= htmlspecialchars($inst) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<section class="course-list-container" id="course-list-container"></section>
</main>

<footer class="footer">
  <div class="footer-logo-section">
    <div class="footer-info">
      <span class="footer-text">SkillPro Institute</span>
      <span class="footer-copyright">&copy; 2025 SkillPro. All rights reserved.</span>
    </div>    <!-- Center: Quick Links -->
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

<script>
document.addEventListener('DOMContentLoaded', () => {
    const courses = <?php echo json_encode($courses); ?>;
    const courseListContainer = document.getElementById('course-list-container');
    const searchInput = document.getElementById('course-search');
    const categoryFilter = document.getElementById('category-filter');
    const locationFilter = document.getElementById('location-filter');
    const durationFilter = document.getElementById('duration-filter');
    const instructorFilter = document.getElementById('instructor-filter');

    function renderCourses(courseArray) {
        courseListContainer.innerHTML = '';
        if(courseArray.length === 0){
            courseListContainer.innerHTML = '<p>No courses found matching your criteria.</p>';
            return;
        }
        courseArray.forEach(course => {
            const card = document.createElement('div');
            card.classList.add('course-card');
            card.innerHTML = `
<img src="${course.image_url || 'images/default-course.jpg'}" alt="${course.title}" class="course-card-image">                
<div class="course-card-content">
    <h3>${course.title}</h3>
    <p>${course.description ? course.description.substring(0, 120)+'...' : ''}</p>
    <div class="course-meta">
        <span><i class="fas fa-clock"></i> ${course.duration}</span>
        <span><i class="fas fa-money-bill-wave"></i> ${course.fees}</span>
        <span><i class="fas fa-map-marker-alt"></i> ${course.location.replace('-', ' ').toUpperCase()}</span>
        <span><i class="fas fa-laptop-code"></i> ${course.mode.toUpperCase()}</span>
    </div>
    <a href="coursedetails.php?id=${course.id}" class="course-card-link">View Details</a>
</div>`;
            courseListContainer.appendChild(card);
        });
    }

    function filterCourses(){
        const searchTerm = searchInput.value.toLowerCase();
        const catVal = categoryFilter.value;
        const locVal = locationFilter.value;
        const durVal = durationFilter.value;
        const instVal = instructorFilter.value;

        const filtered = courses.filter(c => {
            const matchesSearch = c.title.toLowerCase().includes(searchTerm) || (c.instructor_name && c.instructor_name.toLowerCase().includes(searchTerm));
            const matchesCategory = catVal==='all' || c.category===catVal;
            const matchesLocation = locVal==='all' || c.location===locVal;
            const matchesDuration = durVal==='all' || c.duration===durVal;
const matchesInstructor = instVal==='all' || (c.instructor_name && c.instructor_name.toLowerCase().includes(instVal));
            return matchesSearch && matchesCategory && matchesLocation && matchesDuration && matchesInstructor;
        });

        renderCourses(filtered);
    }

    searchInput.addEventListener('input', filterCourses);
    categoryFilter.addEventListener('change', filterCourses);
    locationFilter.addEventListener('change', filterCourses);
    durationFilter.addEventListener('change', filterCourses);
    instructorFilter.addEventListener('change', filterCourses);

    renderCourses(courses);
});
</script>
</body>
</html>
