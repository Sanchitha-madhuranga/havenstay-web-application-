<?php
include 'db.php';
$booking_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $fullname = trim($_POST['fullname']);
  $email = trim($_POST['email']);
  $phone = trim($_POST['phone']);
  $room_type = trim($_POST['room-type']);
  $check_in = $_POST['check-in'];
  $check_out = $_POST['check-out'];
  $guests = intval($_POST['guests']);

  // Check if user is registered
  $user_check = $conn->prepare('SELECT id FROM users WHERE fullname = ? AND email = ?');
  $user_check->bind_param('ss', $fullname, $email);
  $user_check->execute();
  $user_check->store_result();
  if ($user_check->num_rows === 0) {
    // Not registered
    header('Location: booking-not-allowed.php');
    exit();
  }
  $user_check->close();

  $stmt = $conn->prepare('INSERT INTO bookings (fullname, email, phone, room_type, check_in, check_out, guests) VALUES (?, ?, ?, ?, ?, ?, ?)');
  $stmt->bind_param('ssssssi', $fullname, $email, $phone, $room_type, $check_in, $check_out, $guests);
  if ($stmt->execute()) {
    header('Location: booking-success.php');
    exit();
  } else {
    header('Location: booking-failed.php');
    exit();
  }
  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Book a Room - HavenStay</title>
  <link rel="stylesheet" href="style.css" />
  <script src="script.js" defer></script>
</head>
<body>

  <!-- Header Section -->
  <header>
    <h1>HavenStay</h1>
    <nav>
      <ul class="nav-calm">
        <li><a href="home.php">Home</a></li>
        <li><a href="rooms.php">Rooms</a></li>
        <li><a href="about us.php">About Us</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="logout.php">Logout</button></a></li>
      </ul>
    </nav>
  </header>

  <!-- Booking Form Section -->
  <main class="booking-main">
    <h2>Book a Room</h2>
  <form class="booking-form" action="booking.php" method="POST">
      <!-- Guest Information -->
      <fieldset>
        <legend>Guest Information</legend>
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
      </fieldset>

      <br/>

      <!-- Booking Details -->
      <fieldset>
        <legend>Booking Details</legend>
        <div>
          <label for="room-type">Room Type:</label><br/>
          <select id="room-type" name="room-type" required>
            <option value="">-- Select Room Type --</option>
            <option value="deluxe">Deluxe Room</option>
            <option value="suite">Executive Suite</option>
            <option value="single">Single Room</option>
          </select>
        </div>
        <br/>
        <div>
          <label for="check-in">Check-In Date:</label><br/>
          <input type="date" id="check-in" name="check-in" required />
        </div>
        <br/>
        <div>
          <label for="check-out">Check-Out Date:</label><br/>
          <input type="date" id="check-out" name="check-out" required />
        </div>
        <br/>
        <div>
          <label for="guests">Number of Guests:</label><br/>
          <input type="number" id="guests" name="guests" min="1" max="10" required />
        </div>
      </fieldset>

      <br/>

      <!-- Submit -->
      <div>
        <button type="submit">Confirm Booking</button>
      </div>

    </form>
  </main>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 HavenStay Hotel. All rights reserved.</p>
  </footer>

</body>
</html>
