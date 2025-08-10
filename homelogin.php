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
        <?php if (!empty($register_message)) { echo '<p style="color:red;">' . $register_message . '</p>'; } ?>
    <p>Already have an account? or register <a href="login.php">here</a>.</p>
      </ul>
    </nav>
  </header>

  <!--Hero Section -->
    <div class="hero-overlay">
     <h1>Welcome to HavenStay</h1>
      <strong><p>Experience comfort, elegance, and personalized hospitality.</p></strong>
    </div>

          <!-- Facilities & Services Section -->
<section style="padding: 40px;background:url('images/hotel-banner.jpg') no-repeat center center; background-size: cover;">
  <h2 style="text-align: center; font-size: 2rem; margin-bottom: 30px; color: #333;">Facilities & Services</h2>
  
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; max-width: 1100px; margin: auto;">
    
    <div style="background:linear-gradient(135deg, #74d7e7ff, #1b7ec0ff); padding: 20px; border-radius: 8px; text-align: center; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
      🏨 <h3>Luxury Rooms & Suites</h3>
      <p>Our rooms and suites are designed with elegant interiors, modern amenities, and cozy bedding to ensure you experience both comfort and style. Choose from a variety of options that suit your needs, from romantic getaways to family vacations.</p>
    </div>
    
    <div style="background:linear-gradient(135deg, #74d7e7ff, #1b7ec0ff); padding: 20px; border-radius: 8px; text-align: center; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
      🏊 <h3>Swimming Pool</h3>
      <p>Take a refreshing dip in our crystal-clear swimming pool or simply relax on the sun loungers while enjoying a cool drink. Perfect for a leisurely afternoon or a morning swim to start your day.</p>
    </div>
    
    <div style="background:linear-gradient(135deg, #74d7e7ff, #1b7ec0ff); padding: 20px; border-radius: 8px; text-align: center; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
      🍽 <h3>Multi-Cuisine Restaurant</h3>
      <p>Indulge in a variety of local and international dishes prepared by our skilled chefs. Whether you prefer a hearty breakfast, a light lunch, or a romantic dinner, our restaurant offers something to delight every palate.</p>
    </div>
    
    <div style="background: linear-gradient(135deg, #74d7e7ff, #1b7ec0ff); padding: 20px; border-radius: 8px; text-align: center; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
      💪 <h3>Fitness Center</h3>
      <p>Stay active during your stay with our fully equipped gym. We also offer yoga and wellness spaces to help you rejuvenate your mind and body while traveling.</p>
    </div>
    
    <div style="background: linear-gradient(135deg, #74d7e7ff, #1b7ec0ff); padding: 20px; border-radius: 8px; text-align: center; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
      🚗 <h3>Airport Pickup & Drop</h3>
      <p>We offer convenient airport transfer services to ensure your arrival and departure are as smooth as possible. Simply let us know your travel details, and we’ll handle the rest.</p>
    </div>
    
    <div style="background: linear-gradient(135deg, #74d7e7ff, #1b7ec0ff); padding: 20px; border-radius: 8px; text-align: center; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
      🎉 <h3>Banquet & Conference Halls</h3>
      <p>Our spacious halls are ideal for weddings, celebrations, and corporate events. Equipped with modern facilities and professional support, we make your special occasions truly unforgettable.</p>
    </div>

  </div>
</section>
    <!-- Optional Team Section -->
    <section style="background-color: #f8f8f8;">
      <h3>Meet Our Team</h3>
      <p>Our dedicated team of hospitality professionals is here to make your stay exceptional. From front desk to housekeeping to chefs — every member is passionate about your comfort.</p>
    </section>
  <!-- Footer -->
  <footer>
    <p>&copy; 2025 HavenStay Hotel. All rights reserved.</p>
  </footer>
</main>
</body>
</html>
