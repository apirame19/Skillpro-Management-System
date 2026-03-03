
<?php
include("db.php");

// Initialize variables
$editData = null;

// ===== Save Course (Add / Update) =====
if (isset($_POST['save'])) {
    $id = $_POST['id'] ?? '';
    $title = $_POST['title'];
    $description = $_POST['description'];
    $minidescription = $_POST['minidescription'];
    $category = $_POST['category'];
    $location = $_POST['location'];
    $mode = $_POST['mode'];
    $duration = $_POST['duration'];
    $fees = $_POST['fees'];
    $image_url = $_POST['image_url'];

    if ($id) {
        // Update existing course
        $stmt = $conn->prepare("UPDATE course 
                                SET title=?, description=?, minidescription=?, category=?, location=?, mode=?, duration=?, fees=?, image_url=? 
                                WHERE id=?");
        $stmt->bind_param("sssssssssi", $title, $description, $minidescription, $category, $location, $mode, $duration, $fees, $image_url, $id);
    } else {
        // Insert new course
        $stmt = $conn->prepare("INSERT INTO course 
                                (title, description, minidescription, category, location, mode, duration, fees, image_url) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssss", $title, $description, $minidescription, $category, $location, $mode, $duration, $fees, $image_url);
    }

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: coursesmanagement.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}

// ===== Edit Course =====
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM course WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $editData = $res->fetch_assoc();
    $stmt->close();
}

// ===== Delete Course =====
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM course WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: coursesmanagement.php");
    exit;
}

// ===== Fetch all courses =====
$result = $conn->query("SELECT * FROM course ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Course Management - SkillPro Institute</title>
  <link rel="stylesheet" href="courses-style.css">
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

    body {font-family: Arial, sans-serif; margin:0; background:#f8f9fa;}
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

    h1, h2 {text-align:center;color:#003366;margin-bottom:20px;font-size:2.2em;}

.container { width: 90%; margin: auto; padding: 20px; background: #fff; border: 2px solid #007bff; border-radius: 12px; }
    
    form {background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); margin-bottom:30px;}
    label {display:block; margin-top:10px; font-weight:bold;}
    input[type=text], input[type=number], textarea, select {
      width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:5px;
    }
    textarea {resize:vertical;}
    .form-buttons {margin-top:15px;}
    .save-btn, .reset-btn {
      padding:8px 15px; border:none; border-radius:5px; cursor:pointer;
    }
    .save-btn {background:#11c143ff; color:#fff;}
    .reset-btn {background:#c62828;}
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border:1px solid #ddd; padding: 10px; text-align: center; }
th { background: #003366; color: #fff; }
a.edit-btn { background:#28a745; color:#fff; padding:5px 10px; border-radius:6px; text-decoration:none; }
a.delete-btn { background:#dc3545; color:#fff; padding:5px 10px; border-radius:6px; text-decoration:none; }
a.edit-btn { background: #28a745; color: #fff; }
a.delete-btn { background: #dc3545; color: #fff; }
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

.social-links img:hover { transform: scale(1.2); }


  </style>
</head>
<body>

<!-- ===== Header ===== -->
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
<h2><?php echo $editData ? "Edit Course" : "Add Course"; ?></h2>
<div class="container">
  <!-- Course Form -->
  
  <form method="POST">
    <input type="hidden" name="id" value="<?php echo $editData['id'] ?? ''; ?>">

    <label>Title</label>
    <input type="text" name="title" required value="<?php echo $editData['title'] ?? ''; ?>">

    <label>Description</label>
    <textarea name="description" required><?php echo $editData['description'] ?? ''; ?></textarea>

    <label>Mini Description</label>
    <input type="text" name="minidescription" value="<?php echo $editData['minidescription'] ?? ''; ?>">

    <label>Category</label>
    <input type="text" name="category" required value="<?php echo $editData['category'] ?? ''; ?>">

    <label>Location</label>
    <input type="text" name="location" required value="<?php echo $editData['location'] ?? ''; ?>">

    <label>Mode</label>
    <select name="mode" required>
      <option value="on-site"  <?php if(($editData['mode'] ?? '')=="on-site") echo "selected"; ?>>On-site</option>
      <option value="online"   <?php if(($editData['mode'] ?? '')=="online") echo "selected"; ?>>Online</option>
      <option value="hybrid"   <?php if(($editData['mode'] ?? '')=="hybrid") echo "selected"; ?>>Hybrid</option>
    </select>

    <label>Duration</label>
    <input type="text" name="duration" required value="<?php echo $editData['duration'] ?? ''; ?>">

    <label>Fees (LKR)</label>
    <input type="text" name="fees" required value="<?php echo $editData['fees'] ?? ''; ?>">

    <label>Image URL</label>
    <input type="text" name="image_url" value="<?php echo $editData['image_url'] ?? ''; ?>">

    <div class="form-buttons">
      <button type="submit" name="save" class="save-btn">Save Course</button>
      <button type="reset" class="reset-btn">Reset</button>
    </div>
  </form>

  <!-- Course Table -->
  <h2>Course Records</h2>
  <table>
    <tr>
      <th>ID</th><th>Title</th><th>Category</th><th>Mode</th>
      <th>Duration</th><th>Fees</th><th>Location</th><th>Image</th><th>Action</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['title'] ?></td>
        <td><?= $row['category'] ?></td>
        <td><?= $row['mode'] ?></td>
        <td><?= $row['duration'] ?></td>
        <td><?= $row['fees'] ?></td>
        <td><?= $row['location'] ?></td>
        <td><img src="<?= $row['image_url'] ?>" alt="Course Image" style="width:80px;height:50px;"></td>
        <td>
          <a href="?edit=<?= $row['id'] ?>" class="edit-btn">Edit</a>
          <a href="?delete=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Delete this course?');">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>

<!-- ===== Footer ===== -->
<footer class="footer">
  <div class="footer-logo-section">
    <img src="Gemini_Generated_Image_nirq6cnirq6cnirq.png" alt="SkillPro Institute">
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

</body>
</html>
