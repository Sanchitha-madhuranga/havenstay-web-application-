<?php
include 'db.php';

// Login logic
$login_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $stmt = $conn->prepare('SELECT id, password FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed_password);
        $stmt->fetch();
    if (password_verify($password, $hashed_password)) {
      // Successful login
      // You can set session variables here
      header('Location: home.php');
      exit();
    } else {
      $login_message = 'Invalid password!';
    }
    } else {
        $login_message = 'No account found with that email!';
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - HavenStay</title>
  <link rel="stylesheet" href="style.css" />
  <script src="script.js" defer></script>
</head>
<body>

  <!-- Header Section -->
  <header>
    <h1>HavenStay</h1>
    <nav>
    </nav>
  </header>

  <!-- Login Section -->
  <main class="login-main"><center>
    <h2>Login to Your Account</h2>
    <form class="login-form" action="login.php" method="POST">
      <div>
        <label for="email">Email:</label><br/>
        <input type="email" id="email" name="email" required />
      </div>
      <br/>
      <div>
        <label for="password">Password:</label><br/>
        <input type="password" id="password" name="password" required />
      </div>
      <br/>
      <div>
        <button type="submit">Login</button>
      </div>
    </form>
    <?php if (!empty($login_message)) { echo '<p style="color:red;">' . $login_message . '</p>'; } ?>
    <p>Don't have an account? <a href="register.php">Register here</a>.</p></center>
  </main>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 HavenStay Hotel. All rights reserved.</p>
  </footer>

</body>
</html>
