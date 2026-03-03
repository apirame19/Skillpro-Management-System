<?php
include("db.php");

// Initialize variables
$editData = null;
$message = ""; // Initialize message

if (isset($_POST['save'])) {
    $id = $_POST['id'] ?? '';
    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];
    $subject = $_POST['subject'];
    $qualification = $_POST['qualification'];
    $employment_type = $_POST['employment_type'];
    $course_id = $_POST['course_id'];
    $password = $_POST['password'] ?? '';
    $image_url = $_POST['image_url'] ?? '';

    // Hash password if provided
    $hashed_password = $password ? password_hash($password, PASSWORD_DEFAULT) : '';

    // === DUPLICATE EMAIL CHECK ===
    if ($id) {
        $check = $conn->prepare("SELECT id FROM instructorsmanagementadmin WHERE email=? AND id!=?");
        $check->bind_param("si", $email, $id);
    } else {
        $check = $conn->prepare("SELECT id FROM instructorsmanagementadmin WHERE email=?");
        $check->bind_param("s", $email);
    }
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = "❌ Email already registered. Use another one.";
    } else {
        // Insert or update
        if ($id) {
            if ($password) {
                $stmt = $conn->prepare("UPDATE instructorsmanagementadmin 
                    SET name=?, email=?, department=?, subject=?, qualification=?, image_url=?, employment_type=?, 
                    course_id=?, password=? 
                    WHERE id=?");
                $stmt->bind_param("ssssssissi", $name, $email, $department, $subject, $qualification, $image_url, 
                $employment_type, $course_id, $hashed_password, $id);
            } else {
                $stmt = $conn->prepare("UPDATE instructorsmanagementadmin 
                    SET name=?, email=?, department=?, subject=?, qualification=?, image_url=?, employment_type=?, course_id=? 
                    WHERE id=?");
                $stmt->bind_param("ssssssisi", $name, $email, $department, $subject, $qualification, $image_url,
                 $employment_type, $course_id, $id);
            }
            $stmt->execute();
            $stmt->close();
        } else {
            $stmt = $conn->prepare("INSERT INTO instructorsmanagementadmin 
                (name, email, department, subject, qualification, image_url, employment_type, course_id, password) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssssis", $name, $email, $department, $subject, $qualification, $image_url,
             $employment_type, $course_id, $hashed_password);
            $stmt->execute();
            $stmt->close();
        }
        header("Location: instructor-management.php");
        exit;
    }
    $check->close();
}

// Edit Instructor
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM instructorsmanagementadmin WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $editData = $res->fetch_assoc();
    $stmt->close();
}

// Delete Instructor
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM instructorsmanagementadmin WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: instructor-management.php");
    exit;
}

// Fetch all instructors
$result = $conn->query("SELECT i.*, c.title AS course FROM instructorsmanagementadmin i LEFT JOIN course c ON i.course_id=c.id");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Instructor Management</title>
<link rel="stylesheet" href="courses-style.css">
<style>html, body {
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

html, body { height: 100%; margin: 0; }
body { display: flex; flex-direction: column; font-family: Arial; background: #f4f4f9; }
.container { width: 90%; margin: auto; padding: 20px; background: #fff; border: 2px solid #007bff; border-radius: 12px; flex:1; }
form { background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); margin-bottom:30px; }
label {display:block; margin-top:10px; font-weight:bold;}
input, select, textarea { width: 100%; padding: 8px; margin-bottom: 10px; border-radius: 6px; border: 1px solid #ccc; }
button { padding: 10px 15px; border: none; border-radius: 6px; cursor: pointer; }
.save-btn { background: #28a745; color: #fff; }
.reset-btn { background: #dc3545; color: #fff; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border:1px solid #ddd; padding: 10px; text-align: center; }
th { background: #003366; color: #fff; }
a.edit-btn { background: #28a745; color: #fff; padding:5px 10px; border-radius:6px; text-decoration:none; }
a.delete-btn { background: #dc3545; color: #fff; padding:5px 10px; border-radius:6px; text-decoration:none; }
img { border-radius: 50%; object-fit: cover; }
h2 {text-align:center;color:#003366;margin-bottom:20px;font-size:2.2em;}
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

<h2><?php echo $editData ? "Edit Instructor" : "Add Instructor"; ?></h2>

<div class="container">

<!-- Display duplicate email message -->
<?php if(!empty($message)): ?>
    <div style="color: red; font-weight: bold; margin-bottom: 15px;">
        <?= $message ?>
    </div>
<?php endif; ?>

<form method="POST">
<input type="hidden" name="id" value="<?php echo $editData['id'] ?? ''; ?>">

<label>Full Name</label>
<input type="text" name="name" required value="<?php echo $_POST['name'] ?? $editData['name'] ?? ''; ?>">

<label>Email</label>
<input type="email" name="email" required value="<?php echo $_POST['email'] ?? $editData['email'] ?? ''; ?>">

<label>Password</label>
<input type="password" name="password" <?php if(!$editData) echo 'required'; ?>>
<?php if($editData): ?><small>Leave blank to keep current password</small><?php endif; ?>

<label>Department</label>
<input type="text" name="department" required value="<?php echo $_POST['department'] ?? $editData['department'] ?? ''; ?>">

<label>Subject</label>
<input type="text" name="subject" required value="<?php echo $_POST['subject'] ?? $editData['subject'] ?? ''; ?>">

<label>Qualification</label>
<input type="text" name="qualification" required value="<?php echo $_POST['qualification'] ?? $editData['qualification'] ?? ''; ?>">

<label>Profile Image URL</label>
<input type="text" name="image_url" value="<?php echo $_POST['image_url'] ?? $editData['image_url'] ?? ''; ?>">

<label>Employment Type</label>
<select name="employment_type" required>
<option value="Full-time" <?php if(($_POST['employment_type'] ?? $editData['employment_type'] ?? '')=="Full-time") echo "selected"; ?>>Full-time</option>
<option value="Part-time" <?php if(($_POST['employment_type'] ?? $editData['employment_type'] ?? '')=="Part-time") echo "selected"; ?>>Part-time</option>
</select>

<label>Course</label>
<select name="course_id" required>
<option value="">Select Course</option>
<?php
$courseRes = $conn->query("SELECT * FROM course");
while($cRow = $courseRes->fetch_assoc()):
?>
<option value="<?= $cRow['id'] ?>" <?php if(($_POST['course_id'] ?? $editData['course_id'] ?? '')==$cRow['id']) echo "selected"; ?>><?= $cRow['title'] ?></option>
<?php endwhile; ?>
</select>

<button type="submit" name="save" class="save-btn">Save Instructor</button>
<button type="reset" class="reset-btn">Reset</button>
</form>

<h2>Instructor Records</h2>
<table>
<tr>
<th>ID</th><th>Image</th><th>Name</th><th>Email</th><th>Department</th><th>Subject</th><th>Qualification</th><th>Employment</th><th>Course</th><th>Action</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><img src="<?= $row['image_url'] ?>" alt="Instructor" width="50" height="50"></td>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['department'] ?></td>
<td><?= $row['subject'] ?></td>
<td><?= $row['qualification'] ?></td>
<td><?= $row['employment_type'] ?></td>
<td><?= $row['course'] ?: '—' ?></td>
<td>
<a href="?edit=<?= $row['id'] ?>" class="edit-btn">Edit</a>
<a href="?delete=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>

<!-- Footer -->
<footer class="footer">
<!-- Your footer code unchanged -->
</footer>
</body>
</html>