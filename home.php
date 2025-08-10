<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>HavenStay - Home</title>
  <link rel="stylesheet" href="style.css" />
  <script src="script.js" defer></script>
   <style>
    
  </style>
</head>
<body>
<main style="background: linear-gradient(135deg, #90e3b0, #7eb2f1);">
  <!-- Header Section -->
  <header>
    <h1>HavenStay</h1>
    <nav>
      <ul class="nav-calm">
        <li><a href="#" onclick="location.reload(); return false;">Home</a></li>
        <li><a href="rooms.php">Rooms</a></li>
        <li><a href="about us.php">About Us</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="logout.php">Logout</button></a></li>
      </ul>
    </nav>
  </header>

  <!--Hero Section -->
  
    <div class="hero-overlay">
     <h1>Welcome to HavenStay</h1>
      <strong><p>Experience comfort, elegance, and personalized hospitality.</p></strong>
    </div>
  <!-- Room Highlights-->
  <section style="background: url('images/hotel-banner2.jpg');">
    <h2>Our Rooms</h2>
    <div class="home-room-highlights">
     <a href="rooms.php#suites-luxury">
    <article>
        <h3>Deluxe Room</h3>
        <pS>Spacious room with modern</br> amenities.</p>
    </article>
</a>
      <a href="rooms.php#standard-classic">
        <article>
          <h3>Suite</h3>
          <p>Luxury suite with separate living area.</p>
        </article>
      </a>
      <a href="rooms.php#solo-accessible">
        <article>
          <h3>Single Room</h3>
          <p>Cozy and affordable for solo travelers.</p>
        </article>
      </a>
    </div></section>

  <center><p><a href="rooms.php"> View All Rooms</a></p></center>

  <!-- About Section -->
  <section>
    <h2>About HavenStay</h2>
    <p style="font-size:large;font-weight: 500;">HavenStay is your perfect getaway nestled in the heart of Badulla. We pride ourselves on blending modern luxury with genuine hospitality, offering guests a comfortable and memorable stay. Whether you're traveling for business or leisure, our thoughtfully designed rooms, personalized services, and serene ambiance create a welcoming haven where you can relax, recharge, and feel truly at home. At HavenStay, every detail is crafted to ensure your experience is nothing short of exceptional.</p>
  

  <!-- Contact Section Preview -->
  
    <h2>Need Help?</h2>
    <p style="font-size:large;font-weight: 500;">Contact our support team anytime.</p>
    <a href="contact.html">Contact Us</a>
  </section>
  <!-- Footer -->
  <footer>
    <p>&copy; 2025 HavenStay Hotel. All rights reserved.</p>
  </footer>
</main>
</body>
</html>
