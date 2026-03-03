<?php
$conn = new mysqli("localhost","root","","skillpro");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$message = "";
$title = $description = "";
$edit_id = 0;

// Handle notice deletion
if(isset($_GET['delete_id'])){
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM notices WHERE notice_id = ?");
    $stmt->bind_param("i", $delete_id);
    if($stmt->execute()){
        $message = "Notice deleted successfully!";
    } else {
        $message = "Error deleting notice: ".$stmt->error;
    }
    $stmt->close();
}

// Handle notice edit/update
if(isset($_GET['edit_id'])){
    $edit_id = intval($_GET['edit_id']);
    $stmt = $conn->prepare("SELECT * FROM notices WHERE notice_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if($row = $result->fetch_assoc()){
        $title = $row['title'];
        $description = $row['description'];
    }
    $stmt->close();
}

if(isset($_POST['publish_notice'])){
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $posted_by = "Admin"; // Can be dynamic if multiple admins

    if($title == "" || $description == ""){
        $message = "All fields are required!";
    } else {
        if(isset($_POST['edit_id']) && !empty($_POST['edit_id'])){
            // Update existing notice
            $edit_id = intval($_POST['edit_id']);
            $stmt = $conn->prepare("UPDATE notices SET title=?, description=? WHERE notice_id=?");
            $stmt->bind_param("ssi", $title, $description, $edit_id);
            if($stmt->execute()){
                $message = "Notice updated successfully!";
                $title = $description = "";
                $edit_id = 0;
            } else {
                $message = "Error updating notice: ".$stmt->error;
            }
            $stmt->close();
        } else {
            // Insert new notice
            $stmt = $conn->prepare("INSERT INTO notices (title, description, posted_by) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $title, $description, $posted_by);
            if($stmt->execute()){
                $message = "Notice published successfully!";
                $title = $description = "";
            } else {
                $message = "Error: ".$stmt->error;
            }
            $stmt->close();
        }
    }
}

// Fetch all notices
$notices = $conn->query("SELECT * FROM notices ORDER BY posted_on DESC");
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Notice Management - SkillPro</title>
<style>
/* Basic styling for header, container, form, notices, footer */
body {margin:0;font-family:Arial,sans-serif;background:#f0f2f5;}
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

.container {width:90%; max-width:900px; margin:30px auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
h1,h2 {color:#007bff;text-align:center;}
form {margin-bottom:25px;}
label {font-weight:bold;margin-bottom:5px;display:block;}
input[type="text"], textarea {width:100%; padding:8px;border:1.5px solid #007bff;border-radius:5px;margin-bottom:10px;}
textarea {resize:vertical;height:100px;}
.button {padding:8px 15px;background:#28a745;color:#fff;border:none;border-radius:5px;cursor:pointer;font-weight:bold;}
.button:hover {background:#218838;}
.message {padding:10px;background:#28a745;color:#fff;border-radius:5px;margin-bottom:15px;}
.notice {border-bottom:1px solid #ddd;padding:10px 0;}
.notice h3 {margin:0;color:#007bff;}
.notice p {margin:5px 0;}
.notice small {color:#555;}
.notice-actions {margin-top:5px;}
.notice-actions a {margin-right:10px;text-decoration:none;color:#dc3545;font-weight:bold;}
.notice-actions a:hover {text-decoration:underline;color:#a71d2a;}
.footer {background-color:#003366;color:#fff;padding:10px 50px;display:flex;justify-content:space-between;flex-wrap:wrap;gap:20px;margin-top:30px;}
.footer-logo-section {display:flex;align-items:center;gap:15px;}
.footer-logo-section img {height:50px;}
.footer-info {display:flex;flex-direction:column;}
.social-links img {width:35px;height:35px;border-radius:50%;object-fit:cover;margin-left:15px;transition: transform 0.3s;}
.social-links img:hover {transform:scale(1.2);}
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
        <li><a href="adminportal.php">Dashboard</a></li>
        <li><a href="admin-login.html">Logout</a></li>
      </ul>
    </nav>
</header>

<div class="container">
    <h1><?php echo $edit_id ? "Edit Notice" : "Publish New Notice"; ?></h1>
    <?php if($message!=""){ echo "<div class='message'>$message</div>"; } ?>
    <form method="POST">
        <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?>">
        <label for="title">Notice Title</label>
        <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($title); ?>" required>
        <label for="description">Description</label>
        <textarea name="description" id="description" required><?php echo htmlspecialchars($description); ?></textarea>
        <button type="submit" name="publish_notice" class="button"><?php echo $edit_id ? "Update Notice" : "Publish Notice"; ?>
    </button>
    </form>

    <h2>All Notices</h2>
    <?php if($notices->num_rows > 0): ?>
        <?php while($row = $notices->fetch_assoc()): ?>
            <div class="notice">
                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                <small>Posted by: <?php echo $row['posted_by']; ?> | On: <?php echo $row['posted_on']; ?></small>
                <div class="notice-actions">
                    <a href="?edit_id=<?php echo $row['notice_id']; ?>">Edit</a>
                    <a href="?delete_id=<?php echo $row['notice_id']; ?>" 
                    onclick="return confirm('Are you sure you want to delete  this notice?');">Delete</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No notices available.</p>
    <?php endif; ?>
</div>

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
