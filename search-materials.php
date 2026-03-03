<?php
include("db.php");

// Fetch all courses
$courses = [];
$course_sql = "SELECT id, title FROM course ORDER BY id ASC";
$course_result = $conn->query($course_sql);

if ($course_result->num_rows > 0) {
    while ($course = $course_result->fetch_assoc()) {
        $course_id = $course['id'];
        $course_title = $course['title'];

        // Fetch unique modules for each course
        $modules_sql = "SELECT title, file 
                        FROM materials 
                        WHERE course_id = $course_id 
                        GROUP BY title, file 
                        ORDER BY id ASC";
        $modules_result = $conn->query($modules_sql);

        $modules = [];
        if ($modules_result->num_rows > 0) {
            $seen = []; // to avoid duplicate titles in PHP side also
            while ($module = $modules_result->fetch_assoc()) {
                if (!in_array($module['title'], $seen)) {
                    $modules[] = [
                        'title' => $module['title'],
                        'file'  => 'uploads/' . $module['file'] // ensure correct path
                    ];
                    $seen[] = $module['title'];
                }
            }
        }

        // Push to courses array only if course has modules
        if (!empty($modules)) {
            $courses[] = [
                'id' => $course_id,
                'title' => $course_title,
                'modules' => $modules
            ];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Course Materials - SkillPro Institute</title>

<style>
    html, body { height:100%; margin:0; font-family:'Poppins', sans-serif; background:#f4f7f6; color:#333; }
    body { display:flex; flex-direction:column; }
    .container { flex:1; }
    .footer { flex-shrink:0; }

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

    /* ===== Footer ===== */
    .footer { background:#003366; color:#fff; padding:10px 50px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:20px; margin-top:auto; }
    .footer-logo-section { display:flex; align-items:center; gap:15px; }
    .footer-logo-section img { height:50px; }
    .footer-info { display:flex; flex-direction:column; }
    .footer-text { font-size:1.2em; font-weight:bold; }
    .footer-copyright { font-size:0.9em; color:#ccc; }
    .social-links img { width:35px; height:35px; margin-left:15px; border-radius:50%; object-fit:cover; transition:0.3s; }
    .social-links img:hover { transform:scale(1.2); }

    /* ===== Courses ===== */
    .course-container { padding:50px; }
    h1 { text-align:center; color:#003366; margin-bottom:30px; }
    .search-box { display:flex; margin-bottom:25px; }
    .search-box input { flex:1; padding:10px 15px; border:1px solid #ddd; border-radius:20px 0 0 20px; outline:none; }
    .search-box button { background:#007bff; color:#fff; border:none; padding:10px 20px; border-radius:0 20px 20px 0; cursor:pointer; }
    .course-card { margin-bottom:30px; }
    .course-card h2 { color:#003366; margin-bottom:15px; border-bottom:2px solid #ff1e00; padding-bottom:5px; }
    .material-list { display:grid; grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); gap:20px; }
    .material-card { background:#f9f9f9; padding:15px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.05); }
    .material-card h4 { margin:0 0 10px 0; color:#28a745; }
    .material-actions a { text-decoration:none; margin-right:10px; padding:6px 12px; border-radius:8px; font-size:0.9em; color:#fff; transition:0.3s; }
    .material-actions a.view { background:#28a745; }
    .material-actions a.download { background:#007bff; }
    .material-actions a:hover { opacity:0.85; }
    @media(max-width:700px){.search-box{flex-direction:column;} .search-box input, .search-box button{width:100%; margin:5px 0;}}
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

<main class="course-container">
  <h1>Course Materials</h1>
  <div class="search-box">
      <input type="text" id="material-search" placeholder="Search by course or material...">
      <button><i class="fas fa-search"></i></button>
  </div>
  <div id="course-list"></div>
</main>

<script>
const courses = <?php echo json_encode($courses); ?>;
const courseList = document.getElementById('course-list');
const searchInput = document.getElementById('material-search');

function renderCourses(coursesToRender){
    courseList.innerHTML = '';
    if(coursesToRender.length === 0){
        courseList.innerHTML = '<p>No courses or materials found.</p>';
        return;
    }
    coursesToRender.forEach(course => {
        const courseCard = document.createElement('div');
        courseCard.classList.add('course-card');

        let modulesHTML = '';
        course.modules.forEach(module => {
            modulesHTML += `
                <div class="material-card">
                    <h4>${module.title}</h4>
                    <div class="material-actions">
                        <a href="${module.file}" target="_blank" class="view">View</a>
                        <a href="${module.file}" download class="download">Download</a>
                    </div>
                </div>
            `;
        });

        courseCard.innerHTML = `
            <h2>${course.title}</h2>
            <div class="material-list">${modulesHTML}</div>
        `;

        courseList.appendChild(courseCard);
    });
}

function filterCourses(){
    const term = searchInput.value.toLowerCase();
    let filteredCourses = [];

    courses.forEach(course => {
        let filteredModules = course.modules.filter(module => 
            module.title.toLowerCase().includes(term)
        );
        if(course.title.toLowerCase().includes(term) || filteredModules.length > 0){
            filteredCourses.push({
                title: course.title,
                modules: filteredModules.length > 0 ? filteredModules : course.modules
            });
        }
    });

    renderCourses(filteredCourses);
}

searchInput.addEventListener('input', filterCourses);
renderCourses(courses);
</script>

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