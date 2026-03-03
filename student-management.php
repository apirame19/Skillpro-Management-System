<?php
$conn = new mysqli("localhost", "root", "", "skillpro");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$editData = null;
$message = "";

// SAVE STUDENT
if (isset($_POST['save'])) {
    $id = $_POST['id'] ?? '';
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $password = $_POST['password'] ? password_hash($_POST['password'], PASSWORD_DEFAULT) : '';

    // Check duplicate email
    if ($id) {
        $check = $conn->prepare("SELECT id FROM studentsmanagementadmin WHERE email=? AND id!=?");
        $check->bind_param("si", $email, $id);
    } else {
        $check = $conn->prepare("SELECT id FROM studentsmanagementadmin WHERE email=?");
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
                $stmt = $conn->prepare("UPDATE studentsmanagementadmin 
                    SET fullname=?, email=?, phone=?, dob=?, gender=?, address=?, password=? 
                    WHERE id=?");
                $stmt->bind_param("sssssssi", $fullname, $email, $phone, $dob, $gender, $address, $password, $id);
            } else {
                $stmt = $conn->prepare("UPDATE studentsmanagementadmin 
                    SET fullname=?, email=?, phone=?, dob=?, gender=?, address=? 
                    WHERE id=?");
                $stmt->bind_param("ssssssi", $fullname, $email, $phone, $dob, $gender, $address, $id);
            }
            $stmt->execute();
        } else {
            $stmt = $conn->prepare("INSERT INTO studentsmanagementadmin 
                (fullname, email, phone, dob, gender, address, password) 
                VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $fullname, $email, $phone, $dob, $gender, $address, $password);
            $stmt->execute();
        }
    }

    $check->close();
    if (isset($stmt)) $stmt->close();

    if (empty($message)) {
        header("Location: student-management.php");
        exit;
    }
}

// DELETE STUDENT
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM studentsmanagementadmin WHERE id=$id");
    header("Location: student-management.php");
    exit;
}

// FETCH EDIT DATA
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $res = $conn->query("SELECT * FROM studentsmanagementadmin WHERE id=$id");
    $editData = $res->fetch_assoc();
}

// FETCH STUDENTS
$result = $conn->query("SELECT id, fullname, email, phone, dob, gender, address FROM studentsmanagementadmin ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Management - SkillPro Institute</title>
<style>
body { font-family: Arial, sans-serif; margin:0; background:#f4f4f9; display:flex; flex-direction:column; min-height:100vh;}
.header { display:flex; justify-content:space-between; align-items:center; padding:10px 50px; background:#003366; color:#fff;}
.header .logo-text { font-size:1.7em; font-weight:bold;}
.nav ul { list-style:none; display:flex; gap:30px; margin:0; padding:0;}
.nav a { color:#fff; text-decoration:none; font-weight:bold; padding:8px 12px;}
.nav a:hover { color:#228fc6ff;}
.container { flex:1; width:90%; max-width:800px; margin:20px auto; background:#fff; padding:20px; border:2px solid #007bff; border-radius:12px;}
h1 { text-align:center; color:#003366;}
.form-section { margin:20px 0; padding:20px; border:1px solid #ddd; border-radius:8px;}
label { display:block; margin-bottom:6px; font-weight:bold;}
input, select { width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:6px;}
.form-buttons { display:flex; gap:10px;}
.form-buttons button { flex:1; padding:12px 0; border:none; border-radius:8px; font-weight:bold; cursor:pointer;}
.save-btn { background:#28a745; color:#fff;}
.save-btn:hover { background:#218838;}
.reset-btn { background:#dc3545; color:#fff;}
.reset-btn:hover { background:#c82333;}
table { width:100%; border-collapse:collapse; margin-top:20px;}
th, td { border:1px solid #ddd; padding:10px; text-align:center;}
th { background:#003366; color:#fff;}
a.edit-btn { background:#28a745; color:#fff; padding:5px 10px; border-radius:6px; text-decoration:none;}
a.delete-btn { background:#dc3545; color:#fff; padding:5px 10px; border-radius:6px; text-decoration:none;}
.footer { background:#003366; color:#fff; padding:10px 50px; display:flex; justify-content:space-between; flex-wrap:wrap; margin-top:auto;}
</style>
</head>
<body>

<header class="header">
<div class="logo"><span class="logo-text">SkillPro Institute</span></div>
<nav class="nav">
  <ul>
    <li><a href="index.php">Home</a></li>
    <li><a href="adminportal.php">Dashboard</a></li>
    <li><a href="admin-login.html">Logout</a></li>
  </ul>
</nav>
</header>

<div class="container">
<h1>Student Management</h1>

<div class="form-section">
<h2><?= $editData ? "Edit Student" : "Add Student" ?></h2>
<?php if(!empty($message)) echo "<div style='color:red; font-weight:bold; margin-bottom:15px;'>$message</div>"; ?>

<form method="POST">
<input type="hidden" name="id" value="<?= $editData['id'] ?? ''; ?>">

<label>Full Name</label>
<input type="text" name="fullname" required value="<?= $_POST['fullname'] ?? $editData['fullname'] ?? ''; ?>">

<label>Email</label>
<input type="email" name="email" required value="<?= $_POST['email'] ?? $editData['email'] ?? ''; ?>">

<label>Phone</label>
<input type="text" name="phone" required value="<?= $_POST['phone'] ?? $editData['phone'] ?? ''; ?>">

<label>Date of Birth</label>
<input type="date" name="dob" required value="<?= $_POST['dob'] ?? $editData['dob'] ?? ''; ?>">

<label>Gender</label>
<select name="gender" required>
<option value="">-- Select Gender --</option>
<option value="Male" <?= (($_POST['gender'] ?? $editData['gender'] ?? '')=="Male")?"selected":""; ?>>Male</option>
<option value="Female" <?= (($_POST['gender'] ?? $editData['gender'] ?? '')=="Female")?"selected":""; ?>>Female</option>
</select>

<label>Address</label>
<input type="text" name="address" required value="<?= $_POST['address'] ?? $editData['address'] ?? ''; ?>">

<label>Password <?= $editData ? "(leave blank to keep current)" : ""; ?></label>
<input type="password" name="password">

<div class="form-buttons">
<button type="submit" name="save" class="save-btn">Save Student</button>
<button type="reset" class="reset-btn">Reset</button>
</div>
</form>
</div>

<h2>Student Records</h2>
<table>
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>DOB</th><th>Gender</th><th>Address</th><th>Action</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['fullname']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>
<td><?= htmlspecialchars($row['phone']) ?></td>
<td><?= htmlspecialchars($row['dob']) ?></td>
<td><?= htmlspecialchars($row['gender']) ?></td>
<td><?= htmlspecialchars($row['address']) ?></td>
<td>
<a href="?edit=<?= $row['id'] ?>" class="edit-btn">Edit</a>
<a href="?delete=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>

<footer class="footer">
<span>&copy; 2025 SkillPro Institute. All rights reserved.</span>
</footer>

</body>
</html>
