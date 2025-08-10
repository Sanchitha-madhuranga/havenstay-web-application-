<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About Us - HavenStay</title>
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

  <!-- About Us Content -->
<main style="background: url('images/hotel-banner.jpg') no-repeat center center fixed; background-size: cover;">
    <center><h2 style="color: #f8f8f8;">welcome to HavenStay</h2></center>
    <div style="display:flex; gap: 32px;padding-bottom: 20px;padding-left: 20px;padding-right: 20px;">
  <div style="flex: 1 1 0; min-width: 320px; max-width: 600px; background:linear-gradient(135deg, #79b5c4, #a1dc5f); padding: 24px 18px; border-radius: 12px; box-shadow: 0 2px 8px rgba(30,41,59,0.06);min-height: 350px;">
        <h3 style="text-align:center; color:#003366;">Our Story</h3>
        <p style="font-family: 'Georgia', 'Times New Roman', serif; text-align:center; color:#003366;">HavenStay was born from a simple dream to create a place where travelers could feel at home, no matter how far they’d come.<br> What started as a small family run guesthouse in the heart of Badulla has grown into a welcoming haven for guests from around the world.<br>
Inspired by the beauty of our surroundings and the warmth of our community, we built HavenStay on the belief that comfort should always come with a personal touch.<br> Over the years, we’ve blended modern amenities with timeless hospitality, ensuring every guest experiences both luxury and genuine care.<br>
Today, HavenStay stands as more than just a hotel it’s a place where stories are shared, memories are made, and every stay feels like coming home.<br> Whether you’re here for business, leisure, or simply to escape the everyday, we’re here to make your stay truly unforgettable.</p>
      </div>
      <div style="flex: 1 1 0; min-width: 320px; max-width: 600px; background:linear-gradient(135deg, #79b5c4, #a1dc5f); padding: 24px 18px; border-radius: 12px; box-shadow: 0 2px 8px rgba(30,41,59,0.06);min-height: 350px;">
        <h2 style="text-align:center; color:#003366;">&nbsp;</h2>
        <h3 style="text-align:center; color:#003366;">Our Mission</h3>
        <p style="font-family: 'Georgia', 'Times New Roman', serif; text-align:center; color:#003366;">At HavenStay, our mission is to create a sanctuary where every guest feels valued, cared for, and inspired. We strive to blend the warmth of genuine hospitality with the comfort of modern luxury, offering an experience that goes beyond just a place to stay. From the moment you arrive to the time you depart, we are committed to making every detail of your journey memorable ensuring that HavenStay is not just where you stay, but where you truly belong.</p>
      </div>
    </div>

  
      <!-- Facilities & Services Section -->
<section style="padding: 40px;background:linear-gradient(135deg, #69f5de, #a1dc5f); font-family: Arial, sans-serif;">
  <h2 style="text-align: center; font-size: 2rem; margin-bottom: 30px; color: #333;">Facilities & Services</h2>
  
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; max-width: 1100px; margin: auto;">
    
    <div style="background:linear-gradient(135deg, #f3f366, #a1dc5f); padding: 20px; border-radius: 8px; text-align: center; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
      🏨 <h3>Luxury Rooms & Suites</h3>
      <p>Our rooms and suites are designed with elegant interiors, modern amenities, and cozy bedding to ensure you experience both comfort and style. Choose from a variety of options that suit your needs, from romantic getaways to family vacations.</p>
    </div>
    
    <div style="background:linear-gradient(135deg, #f3f366, #a1dc5f); padding: 20px; border-radius: 8px; text-align: center; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
      🏊 <h3>Swimming Pool</h3>
      <p>Take a refreshing dip in our crystal-clear swimming pool or simply relax on the sun loungers while enjoying a cool drink. Perfect for a leisurely afternoon or a morning swim to start your day.</p>
    </div>
    
    <div style="background:linear-gradient(135deg, #f3f366, #a1dc5f); padding: 20px; border-radius: 8px; text-align: center; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
      🍽 <h3>Multi-Cuisine Restaurant</h3>
      <p>Indulge in a variety of local and international dishes prepared by our skilled chefs. Whether you prefer a hearty breakfast, a light lunch, or a romantic dinner, our restaurant offers something to delight every palate.</p>
    </div>
    
    <div style="background: linear-gradient(135deg, #f3f366, #a1dc5f); padding: 20px; border-radius: 8px; text-align: center; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
      💪 <h3>Fitness Center</h3>
      <p>Stay active during your stay with our fully equipped gym. We also offer yoga and wellness spaces to help you rejuvenate your mind and body while traveling.</p>
    </div>
    
    <div style="background: linear-gradient(135deg, #f3f366, #a1dc5f); padding: 20px; border-radius: 8px; text-align: center; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
      🚗 <h3>Airport Pickup & Drop</h3>
      <p>We offer convenient airport transfer services to ensure your arrival and departure are as smooth as possible. Simply let us know your travel details, and we’ll handle the rest.</p>
    </div>
    
    <div style="background: linear-gradient(135deg, #f3f366, #a1dc5f); padding: 20px; border-radius: 8px; text-align: center; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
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
  </main>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 HavenStay Hotel. All rights reserved.</p>
  </footer>

</body>
</html>
