<?php
$conn = new mysqli("localhost", "root", "", "skillpro");
if ($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$message = "";
if(isset($_POST['register'])){
   $fullname = trim($_POST['fullname']);
   $email = trim($_POST['email']);
   $phone = trim($_POST['phone']);
   $dob = $_POST['dob'];
   $gender = $_POST['gender'];
   $address = $_POST['address'];
   $password = $_POST['password'];
   $confirm_password = $_POST['confirm-password'];

   // ✅ Check confirm password
   if($password !== $confirm_password){
       $message = "❌ Passwords do not match!";
   } else {
       $hashed_password = password_hash($password, PASSWORD_DEFAULT);

       // ✅ Check duplicate email
       $check = $conn->prepare("SELECT id FROM studentsmanagementadmin WHERE email = ?");
       $check->bind_param("s", $email);
       $check->execute();
       $check->store_result();

       if($check->num_rows > 0){
           $message = "❌ Email already registered. Use another one.";
       } else {
          $stmt = $conn->prepare("INSERT INTO studentsmanagementadmin 
(fullname,email,phone,dob,gender,address,password,plain_password) 
VALUES (?,?,?,?,?,?,?,?)");

$stmt->bind_param("ssssssss", $fullname, $email, $phone, $dob, $gender, $address, $hashed_password, $password);

           if($stmt->execute()){
               $message = "✅ Your account created successfully!";
           } else {
               $message = "Error: " . $stmt->error;
           }
           $stmt->close();
       }
       $check->close();
   }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Account - SkillPro</title>
<style>
body {font-family: Arial, sans-serif; margin:0; background:#f8f9fa;}
/* ===== Header ===== */
.header {display:flex; justify-content:space-between; align-items:center; padding:10px 50px; background:#003366; box-shadow:0 4px 6px rgba(34,179,143,0.1); position:sticky; top:0; z-index:100;}
.logo {display:flex; align-items:center; gap:15px;}
.logo img { height: 50px; }
.logo-text {font-size:1.7em; font-weight:bold; color:#fff;}
.nav ul {list-style:none; display:flex; gap:30px; margin:0; padding:0;}
.nav a {font-weight:bold; transition:color 0.3s; display:block; padding:8px 12px; color:#fff; text-decoration:none;}
.nav a:hover { color:#228fc6ff; }
h1 {text-align:center; color:#003366; margin-bottom:20px; font-size:2em;}
/* ===== Dropdown ===== */
.dropdown-menu {display:none; position:absolute; top:100%; left:0; background:#fff; box-shadow:0 8px 16px rgba(0,0,0,0.2); border-radius:6px; min-width:200px; padding:8px 0; z-index:200; border-top:3px solid #007bff;}
.dropdown-menu a {padding:12px 20px; font-weight:400; color:#002D62; transition:background 0.2s, color 0.2s;}
.dropdown-menu a:hover {background:#007bff; color:#fff; font-weight:500;}
.dropdown:hover .dropdown-menu {display:block;}
/* ===== Main ===== */
.container {padding:30px; max-width:600px; margin:40px auto; background:#fff; border:2px solid #007bff; border-radius:12px;}
form {background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); margin-bottom:30px;}
label {display:block; margin-top:10px; font-weight:bold;}
input, select, textarea {width:100%; padding:8px; margin-bottom:10px; border-radius:6px; border:1px solid #ccc;}
textarea {resize:vertical;}
.form-buttons {margin-top:15px; display:flex; gap:10px;}
.register-btn, .reset-btn {padding:8px 15px; border:none; border-radius:5px; cursor:pointer;}
.register-btn {background:#11c143ff; color:#fff;}
.reset-btn {background:#c62828; color:#fff;}
.message {padding:10px; background:#28a745; color:#fff; border-radius:5px; margin-bottom:15px; text-align:center;}
.error {background:#dc3545;}
/* ===== Footer ===== */
.footer {background:#003366; color:#fff; padding:20px 50px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:20px; margin-top:40px;}
.footer-logo-section {display:flex; align-items:center; gap:15px;}
.footer-logo-section img { height:50px; }
.footer-info {display:flex; flex-direction:column;}
.footer-text {font-size:1.2em; font-weight:bold;}
.footer-center {display:flex; flex-direction:column; text-align:center;}
.quicklinks-title {color:#FFC107; font-weight:600; margin-bottom:10px;}
.quicklinks {list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:5px;}
.quicklinks a {color:#fff; text-decoration:none; font-weight:500;}
.quicklinks a:hover {color:#FFC107;}
.footer-copyright {font-size:0.9em; color:#ccc;}
.social-links img {width:35px; height:35px; margin-left:15px; border-radius:50%; object-fit:cover; transition:transform 0.3s;}
.social-links img:hover {transform:scale(1.2);}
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
        <a href="#">Branch ▾</a>
        <div class="dropdown-menu">
          <a href="branch.html?branch=colombo">Colombo Branch</a>
          <a href="branch.html?branch=kandy">Kandy Branch</a>
          <a href="branch.html?branch=matara">Matara Branch</a>
        </div>
      </li>
      <li><a href="public_courses.php">Courses</a></li>
      <li><a href="contact.php">Contact Us</a></li>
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
<!-- Main -->
<div class="container">
  <h1>Create Student Account</h1>
  <?php if($message!=""){ 
      $class = strpos($message,"❌")!==false ? "message error" : "message";
      echo "<div class='$class'>$message</div>"; 
  } ?>
  <form method="POST">
    <label for="fullname">Full Name</label>
    <input type="text" id="fullname" name="fullname" placeholder="Enter full name" required maxlength="100">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" placeholder="Enter email" required maxlength="100">
    <label for="phone">Phone Number</label>
    <input type="tel" id="phone" name="phone" placeholder="Enter phone number" maxlength="20">
    <label for="dob">Date of Birth</label>
    <input type="date" id="dob" name="dob">
    <label for="gender">Gender</label>
    <select id="gender" name="gender">
      <option value="">Select gender</option>
      <option value="Male">Male</option>
      <option value="Female">Female</option>
      <option value="Other">Other</option>
    </select>
    <label for="address">Address</label>
    <textarea id="address" name="address" placeholder="Enter address"></textarea>
    <label for="password">Password</label>
    <input type="password" id="password" name="password" placeholder="Enter password" required maxlength="225">
    <label for="confirm-password">Confirm Password</label>
    <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm password" required>
    <div class="form-buttons">
      <button type="submit" name="register" class="register-btn">Save</button>
      <button type="reset" class="reset-btn">Reset</button>
    </div>
  </form>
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
  <div class="social-links">
    <a href="#"><img src="10464408.png" alt="Facebook"></a>
    <a href="#"><img src="sl_z_072523_61700_01.jpg" alt="Twitter"></a>
    <a href="#"><img src="download.jpeg" alt="LinkedIn"></a>
  </div>
</footer>
</body>
</html>
