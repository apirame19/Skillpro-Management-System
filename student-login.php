<?php
session_start();
$conn = new mysqli("localhost", "root", "", "skillpro");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$message = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

$stmt = $conn->prepare("SELECT id, fullname, plain_password FROM studentsmanagementadmin WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
if ($row['plain_password'] === $password) {
    $_SESSION['student_id'] = $row['id'];
    $_SESSION['student_name'] = $row['fullname'];
    header("Location: student-portal.php");
    exit;
} else {
    $message = "❌ Invalid password!";
}


    } else {
        $message = "❌ No account found with that email!";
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
  <title>Student Login Portal - SkillPro Institute</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f4f4f9;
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
    }

    .image-section {
      flex: 1;
      background: url('Gemini_Generated_Image_xlp3v0xlp3v0xlp3.png') center center/cover no-repeat;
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
      margin-bottom: 15px;
      font-size: 1.4em;
    }

    .form-group { margin-bottom: 15px; }
    label { font-weight: bold; color: #333; display: block; margin-bottom: 5px; }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      border: 2px solid #007bff;
      border-radius: 8px;
      font-size: 1em;
      outline: none;
      transition: border-color 0.3s;
    }

    input[type="email"]:focus,
    input[type="password"]:focus { border-color: #0056b3; }

    .show-password {
      display: flex;
      align-items: center;
      margin-top: 8px;
      font-size: 0.9em;
      color: #555;
    }

    .show-password input { margin-right: 8px; }

    .login-btn {
      width: 100%;
      padding: 12px;
      background: #007bff;
      border: none;
      border-radius: 8px;
      color: white;
      font-size: 1em;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s, transform 0.3s;
    }

    .login-btn:hover { background: #0056b3; transform: scale(1.03); }

    .extra-links { margin-top: 15px; text-align: center; font-size: 0.95em; }
    .extra-links a { color: #007bff; text-decoration: none; font-weight: bold; margin: 0 5px; }
    .extra-links a:hover { text-decoration: underline; }
    .extra-links .create-account { color: #28a745; }

    .message {
      text-align:center;
      margin-bottom: 15px;
      font-weight: bold;
      color: red;
    }

    @media(max-width: 850px) {
      .container {
        flex-direction: column;
        width: 90%;
        height: auto;
      }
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
        <h1>Student Login Portal</h1>

        <?php if($message!=""){ echo "<div class='message'>$message</div>"; } ?>

        <form method="POST">
          <div class="form-group">
            <label for="email">Student Email</label>
            <input type="email" id="email" name="email" placeholder="Enter your student email" required>
          </div>
          <div class="form-group">
            <label for="password">Student Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
            <div class="show-password">
              <input type="checkbox" id="togglePassword">
              <label for="togglePassword">Show Password</label>
            </div>
          </div>
          <button type="submit" name="login" class="login-btn">Login</button>
          <div class="extra-links">
            <p>Don’t have an account? 
              <a href="create-account-students.php" class="create-account">Create an Account</a>
            </p>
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
