<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us - HavenStay</title>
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
        <li><a href="contact.php">Contact</a></li>
        <li><a href="logout.php">Logout</button></a></li>
      </ul>
    </nav>
  </header>

  <!-- Contact Form Section -->
  <main class="contact-main"><center>
    <h2>Contact Us</h2>
    <p>If you have any questions, feedback, or need assistance, feel free to reach out!</p>

    <form class="contact-form" action="/submit-contact" method="POST">
      <div>
        <label for="name">Your Name:</label><br/>
        <input type="text" id="name" name="name" required />
      </div>
      <br/>
      <div>
        <label for="email">Your Email:</label><br/>
        <input type="email" id="email" name="email" required />
      </div>
      <br/>
      <div>
        <label for="subject">Subject:</label><br/>
        <input type="text" id="subject" name="subject" required />
      </div>
      <br/>
      <div>
        <label for="message">Message:</label><br/>
        <textarea id="message" name="message" rows="6" required></textarea>
      </div>
      <br/>
      <div>
        <button type="submit">Send Message</button>
      </div>
    </form>

    <br/>

    <!-- Contact Details -->
    <section>
      <h3>Our Contact Information</h3>
      <p><strong>Address:</strong> 123 Ocean View Road, Colombo, Sri Lanka</p>
      <p><strong>Phone:</strong> +94 77 123 4567</p>
      <p><strong>Email:</strong> contact@havenstay.com</p>
      <p><strong>Working Hours:</strong> 24/7 Customer Support</p>
    </section>

    <!-- Optional: Google Map Embed -->
    <section>
      <h3>Find Us on the Map</h3>
      <iframe 
        src="https://www.google.com/maps?q=colombo&output=embed" 
        width="100%" 
        height="300" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy">
      </iframe>
    </section>
  </center></main>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 HavenStay Hotel. All rights reserved.</p>
  </footer>

</body>
</html>
