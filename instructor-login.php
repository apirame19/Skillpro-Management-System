<?php
session_start();
$conn = new mysqli("localhost", "root", "", "skillpro");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$message = ""; // initialize

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password, plain_password, name FROM instructorsmanagementadmin WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if($stmt->num_rows > 0){
        $stmt->bind_result($id, $hashed_password, $plain_password, $name);
        $stmt->fetch();

        // Check password
        if(password_verify($password, $hashed_password) || $password == $plain_password){
            $_SESSION['instructor_id'] = $id;
            $_SESSION['instructor_name'] = $name;
            header("Location: instructor-portal.php");
            exit;
        } else {
            $message = "❌ Invalid password!"; // wrong password message
        }
    } else {
        $message = "❌ Email not found!"; // email not found message
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Instructor Login Portal - SkillPro Institute</title>
<style>
/* ... (Your existing CSS code here) ... */
body {
  margin: 0;
  font-family: Arial, sans-serif;
  background: linear-gradient(135deg, #007bff, #00aaff);
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}
.container {
  display: flex;
  width: 800px;
  height: 500px;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
  background: #fff;
}
.image-section {
  flex: 1;
  background: url('Gemini_Generated_Image_s9y7mms9y7mms9y7.png') center center/cover no-repeat;
}
.login-section {
  flex: 1;
  background: #fff;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 30px;
}
.login-container {
  width: 100%;
  max-width: 350px;
}
.header {
  display: flex;
  align-items: center;
  margin-bottom: 20px;
}
.header img {
  width: 50px;
  height: 50px;
  margin-right: 10px;
}
.header h2 {
  margin: 0;
  color: #007bff;
  font-size: 1.2em;
}
h1 {
  text-align: center;
  color: #333;
  margin-bottom: 25px;
  font-size: 1.4em;
}
.form-group { margin-bottom: 15px; }
label { font-weight: bold; color: #333; display: block; margin-bottom: 5px; }
input[type="email"], input[type="password"] {
  width: 100%;
  padding: 10px;
  border: 2px solid #007bff;
  border-radius: 8px;
  font-size: 1em;
  outline: none;
  transition: border-color 0.3s;
}
input[type="email"]:focus, input[type="password"]:focus { border-color: #0056b3; }
.show-password { display: flex; align-items: center; margin-top: 8px; font-size: 0.9em; color: #555; }
.show-password input { margin-right: 8px; }
.login-btn {
  width: 100%;
  padding: 12px;
  background: #34bb1cff;
  border: none;
  border-radius: 8px;
  color: white;
  font-size: 1em;
  font-weight: bold;
  cursor: pointer;
  transition: background 0.3s, transform 0.3s;
}
.login-btn:hover { background: #00b35cff; transform: scale(1.03); }
.extra-links { margin-top: 15px; text-align: center; }
.extra-links a { color: #007bff; text-decoration: none; font-weight: bold; }
.extra-links a:hover { text-decoration: underline; }

@media(max-width: 850px) {
  .container { flex-direction: column; width: 90%; height: auto; }
  .image-section { height: 200px; }
}
</style>
</head>
<body>
<div class="container">
  <div class="image-section"></div>
  <div class="login-section">
    <div class="login-container">
      <div class="header">
        <img src="Gemini_Generated_Image_nirq6cnirq6cnirq.png" alt="SkillPro Logo">
        <h2>SkillPro Institute</h2>
      </div>
      <h1>Instructor Login Portal</h1>

<?php if($message != ''): ?>
    <p style="color:red; text-align:center; font-weight:bold;"><?= $message ?></p>
<?php endif; ?>

      <form action="instructor-login.php" method="POST">
        <div class="form-group">
          <label for="email">Instructor Email</label>
          <input type="email" id="email" name="email" placeholder="Enter your instructor email" required>
        </div>
        <div class="form-group">
          <label for="password">Instructor Password</label>
          <input type="password" id="password" name="password" placeholder="Enter your password" required>
          <div class="show-password">
            <input type="checkbox" id="togglePassword">
            <label for="togglePassword">Show Password</label>
          </div>
        </div>
<button type="submit" name="login" class="login-btn">Login</button>
        <div class="extra-links">
          <a href="index.php">← Back to Home</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
const togglePassword = document.getElementById("togglePassword");
const passwordField = document.getElementById("password");
togglePassword.addEventListener("change", function() {
  passwordField.type = this.checked ? "text" : "password";
});
</script>
</body>
</html>