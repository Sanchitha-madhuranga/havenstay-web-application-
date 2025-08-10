<?php
include 'db.php';

// Registration logic
$register_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];

    if ($password !== $confirm_password) {
        $register_message = 'Passwords do not match!';
    } else {
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        // Check if email already exists
        $check = $conn->prepare('SELECT id FROM users WHERE email = ?');
        $check->bind_param('s', $email);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $register_message = 'Email already registered!';
        } else {
            $stmt = $conn->prepare('INSERT INTO users (fullname, email, phone, password) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('ssss', $fullname, $email, $phone, $hashed_password);
            if ($stmt->execute()) {
                $register_message = 'Registration successful! You can now <a href="login.php">login</a>.';
            } else {
                $register_message = 'Registration failed. Please try again.';
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register - HavenStay</title>
  <link rel="stylesheet" href="style.css" />
  <script src="script.js" defer></script>
</head>
<body>

  <!-- Header Section -->
  <header>
    <h1>HavenStay</h1>
    <nav></nav>
  </header>

  <!-- Registration Section -->
  <main class="register-main"><center>
    <h2>Create a New Account</h2>
    <form class="register-form" action="register.php" method="POST">
      <div>
        <label for="fullname">Full Name:</label><br/>
        <input type="text" id="fullname" name="fullname" required />
      </div>
      <br/>
      <div>
        <label for="email">Email:</label><br/>
        <input type="email" id="email" name="email" required />
      </div>
      <br/>
      <div>
        <label for="phone">Phone Number:</label><br/>
        <input type="tel" id="phone" name="phone" required />
      </div>
      <br/>
      <div>
        <label for="password">Password:</label><br/>
        <input type="password" id="password" name="password" required />
      </div>
      <br/>
      <div>
        <label for="confirm-password">Confirm Password:</label><br/>
        <input type="password" id="confirm-password" name="confirm-password" required />
      </div>
      <br/>
      <div>
        <button type="submit">Register</button>
      </div>
    </form>
    <?php if (!empty($register_message)) { echo '<p style="color:red;">' . $register_message . '</p>'; } ?>
    <p>Already have an account? <a href="login.php">Login here</a>.</p>
 </center> </main>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 HavenStay Hotel. All rights reserved.</p>
  </footer>

</body>
</html>
