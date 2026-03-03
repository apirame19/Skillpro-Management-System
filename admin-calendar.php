<?php
$conn = new mysqli("localhost","root","","skillpro");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$message = "";
$event_id = 0;
$title = $description = $event_date = $event_type = "";

// Handle Add/Update Event
if(isset($_POST['save_event'])){
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $event_date = $_POST['event_date'];
    $event_type = $_POST['event_type'];
    $event_id = intval($_POST['event_id'] ?? 0);

    if($title && $event_date && $event_type){
        if($event_id > 0){
            // Update existing event
            $stmt = $conn->prepare("UPDATE events SET title=?, description=?, event_date=?, event_type=? WHERE event_id=?");
            $stmt->bind_param("ssssi",$title,$description,$event_date,$event_type,$event_id);
            if($stmt->execute()){
                $message = "Event updated successfully!";
            } else {
                $message = "Error updating event: ".$stmt->error;
            }
        } else {
            // Add new event
            $stmt = $conn->prepare("INSERT INTO events (title, description, event_date, event_type) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss",$title,$description,$event_date,$event_type);
            if($stmt->execute()){
                $message = "Event added successfully!";
            } else {
                $message = "Error adding event: ".$stmt->error;
            }
        }
        $stmt->close();
        $title = $description = $event_date = $event_type = "";
        $event_id = 0;
    } else {
        $message = "Please fill all required fields.";
    }
}

// Handle Delete Event
if(isset($_GET['delete_event_id'])){
    $delete_id = intval($_GET['delete_event_id']);
    $stmt = $conn->prepare("DELETE FROM events WHERE event_id = ?");
    $stmt->bind_param("i",$delete_id);
    if($stmt->execute()){
        $message = "Event deleted successfully!";
    } else {
        $message = "Error deleting event: ".$stmt->error;
    }
    $stmt->close();
}

// Handle Edit Event
if(isset($_GET['edit_event_id'])){
    $event_id = intval($_GET['edit_event_id']);
    $stmt = $conn->prepare("SELECT * FROM events WHERE event_id=?");
    $stmt->bind_param("i",$event_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows == 1){
        $row = $result->fetch_assoc();
        $title = $row['title'];
        $description = $row['description'];
        $event_date = $row['event_date'];
        $event_type = $row['event_type'];
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SkillPro Event Calendar</title>
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />
<style>
body {font-family: Arial, sans-serif; background:#f0f2f5; margin:0; padding:0;}
.header {display:flex; justify-content:space-between; align-items:center; padding:10px 50px; background-color:#003366; box-shadow:0 4px 6px rgba(34,179,143,0.1); position:sticky; top:0; z-index:100;}
.logo {display:flex; align-items:center; gap:15px;}
.logo img {height:50px;}
.logo-text {font-size:1.7em; font-weight:bold; color:#fff;}
.nav ul {list-style:none; display:flex; gap:30px; margin:0; padding:0;}
.nav li {position:relative;}
.nav a {font-weight:bold; transition:color 0.3s; display:block; padding:8px 12px; color:#fff; text-decoration:none;}
.nav a:hover {color:#228fc6ff;}
.container {width:90%; max-width:1200px; margin:30px auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
h1{text-align:center;color:#003366;margin-bottom:20px;}
form {margin-bottom:20px;}
label{font-weight:bold;margin-bottom:5px;display:block;}
input, select, textarea{width:100%;padding:8px;margin-bottom:10px;border-radius:5px;border:1.5px solid #007bff;box-sizing:border-box;}
textarea{resize:vertical;height:80px;}
.button{background:#28a745;color:#fff;padding:8px 15px;border:none;border-radius:5px;cursor:pointer;font-weight:bold;}
.button:hover{background:#218838;}
.message{padding:10px;background:#28a745;color:#fff;border-radius:5px;margin-bottom:15px;}
#calendar{margin-top:20px;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{padding:8px;text-align:left;border:1px solid #ddd;}
th{background:#007bff;color:#fff;}
a.delete-link{color:red;text-decoration:none;}
a.delete-link:hover{text-decoration:underline;}
a.edit-link{color:green;text-decoration:none;margin-right:10px;}
a.edit-link:hover{text-decoration:underline;}
.footer{background-color:#003366;color:#fff;padding:10px 50px;display:flex;justify-content:space-between;flex-wrap:wrap;gap:20px;margin-top:50px;}
.footer-logo-section{display:flex;align-items:center;gap:15px;}
.footer-logo-section img{height:50px;}
.footer-info{display:flex;flex-direction:column;}
.footer-text{font-size:1.2em;font-weight:bold;color:#fff;}
.footer-copyright{font-size:0.9em;color:#ccc;}
.social-links img{width:35px;height:35px;margin-left:15px;border-radius:50%;object-fit:cover;transition: transform 0.3s;}
.social-links img:hover{transform:scale(1.2);}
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
<h1>Admin Event Calendar</h1>

<?php if($message!=""){ echo "<div class='message'>$message</div>"; } ?>

<!-- Add/Edit Event Form -->
<form method="POST">
    <label>Event Title</label>
    <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>" required>

    <label>Description</label>
    <textarea name="description"><?php echo htmlspecialchars($description); ?></textarea>

    <label>Event Date</label>
    <input type="date" name="event_date" value="<?php echo htmlspecialchars($event_date); ?>" required>

    <label>Event Type</label>
    <select name="event_type" required>
        <option value="">Select Type</option>
        <option value="Course Start" <?php if($event_type=="Course Start") echo "selected"; ?>>Course Start</option>
        <option value="Exam" <?php if($event_type=="Exam") echo "selected"; ?>>Exam</option>
        <option value="Workshop" <?php if($event_type=="Workshop") echo "selected"; ?>>Workshop</option>
        <option value="Seminar" <?php if($event_type=="Seminar") echo "selected"; ?>>Seminar</option>
        <option value="Holiday" <?php if($event_type=="Holiday") echo "selected"; ?>>Holiday</option>
        <option value="Job Fair" <?php if($event_type=="Job Fair") echo "selected"; ?>>Job Fair</option>
        <option value="Functions" <?php if($event_type=="Functions") echo "selected"; ?>>Functions</option>
    </select>

    <!-- Hidden input for event_id -->
    <input type="hidden" name="event_id" value="<?php echo $event_id; ?>">

    <button type="submit" name="save_event" class="button">
        <?php echo ($event_id > 0) ? 'Update Event' : 'Add Event'; ?>
    </button>
</form>

<!-- Calendar -->
<div id="calendar"></div>

<?php
// Fetch all events for list
$events_list = $conn->query("SELECT * FROM events ORDER BY event_date DESC");
if($events_list->num_rows > 0):
?>
<h2>All Events</h2>
<table>
    <tr>
        <th>Title</th>
        <th>Date</th>
        <th>Type</th>
        <th>Action</th>
    </tr>
    <?php while($row = $events_list->fetch_assoc()): ?>
    <tr>
        <td><?php echo htmlspecialchars($row['title']); ?></td>
        <td><?php echo $row['event_date']; ?></td>
        <td><?php echo $row['event_type']; ?></td>
        <td>
            <a class="edit-link" href="?edit_event_id=<?php echo $row['event_id']; ?>">Edit</a>
            <a class="delete-link" href="?delete_event_id=<?php echo $row['event_id']; ?>" 
               onclick="return confirm('Are you sure you want to delete this event?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: 'fetch-events.php',
        eventColor: '#007bff',
        eventDisplay: 'block',
        eventMouseEnter: function(info) { info.el.style.cursor = 'pointer'; },
        eventClick: function(info) {
            alert(info.event.title + "\n\n" + info.event.extendedProps.description);
        }
    });
    calendar.render();
});
</script>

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
