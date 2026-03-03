<?php
$conn = new mysqli("localhost", "root", "", "skillpro");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$editData = null;

// === ADD OR UPDATE STUDENT ===
if (isset($_POST['save'])) {
    $id = $_POST['id'] ?? '';
    $fullname = $_POST['name'];
    $email = $_POST['email'];
    $course_id = $_POST['course'];
    $mode = $_POST['mode'];

    if ($id) {
        // Update existing
        $stmt = $conn->prepare("UPDATE studentsmanagementadmin SET fullname=?, email=?, course_id=?, mode=? WHERE id=?");
        $stmt->bind_param("ssisi", $fullname, $email, $course_id, $mode, $id);
        $stmt->execute();
    } else {
        // Insert new
        $stmt = $conn->prepare("INSERT INTO studentsmanagementadmin (fullname,email,course_id,mode) VALUES (?,?,?,?)");
        $stmt->bind_param("ssis", $fullname, $email, $course_id, $mode);
        $stmt->execute();
    }
}

// === DELETE STUDENT ===
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM studentsmanagementadmin WHERE id=$id");
}

// === FETCH EDIT DATA ===
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $res = $conn->query("SELECT * FROM studentsmanagementadmin WHERE id=$id");
    $editData = $res->fetch_assoc();
}

// === FETCH STUDENTS ===
$result = $conn->query("
    SELECT s.id, s.fullname, s.email, s.mode, c.title AS course 
    FROM studentsmanagementadmin s 
    LEFT JOIN course c ON s.course_id = c.id
    ORDER BY s.id DESC
");

// === FETCH COURSES FOR DROPDOWN ===
$courses = $conn->query("SELECT id, title FROM course");
?>


