<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Rooms - HavenStay</title>
  <link rel="stylesheet" href="style.css" />
  <!-- Swiper.js CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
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

  <!-- Room Listing Section -->
<main style="background:linear-gradient(135deg, #79b5c4, #a1dc5f);">
    <h3 class="room-category-heading">Suites & Luxury</h3>
    <div class="swiper suites-luxury-swiper" >
      <div class="swiper-wrapper">
        <!-- 1-6: Suites & Luxury -->
        <div class="swiper-slide">
          <article class="centered-room-card">
            <h3>Executive Suite</h3>
            <img src="images/Suite.jpg" alt="Executive Suite" width="300" />
            <p>Luxury suite with a separate living area, private lounge access, and Jacuzzi.</p>
            <p><strong>Price:</strong> $250 per night</p>
            <button class="book-now-btn" onclick="window.location.href='booking.php'">Book Now</button>
          </article>
        </div>
        <div class="swiper-slide">
          <article class="centered-room-card">
            <h3>Presidential Suite</h3>
            <img src="images/room-1.jpg" alt="Presidential Suite" width="300" />
            <p>Ultimate luxury, private terrace, and personal butler service.</p>
            <p><strong>Price:</strong> $500 per night</p>
            <button class="book-now-btn" onclick="window.location.href='booking.php'">Book Now</button>
          </article>
        </div>
        <div class="swiper-slide">
          <article class="centered-room-card">
            <h3>Luxury Suite</h3>
            <img src="images/room-2.jpg" alt="Luxury Suite" width="300" />
            <p>Elegant furnishings, spa bath, and private balcony.</p>
            <p><strong>Price:</strong> $350 per night</p>
            <button class="book-now-btn" onclick="window.location.href='booking.php'">Book Now</button>
          </article>
        </div>
        <div class="swiper-slide">
          <article class="centered-room-card">
            <h3>Panoramic Suite</h3>
            <img src="images/room-3.jpg" alt="Panoramic Suite" width="300" />
            <p>Floor-to-ceiling windows with city skyline views.</p>
            <p><strong>Price:</strong> $300 per night</p>
            <button class="book-now-btn" onclick="window.location.href='booking.php'">Book Now</button>
          </article>
        </div>
        <div class="swiper-slide">
          <article class="centered-room-card">
            <h3>Junior Suite</h3>
            <img src="images/room-4.jpg" alt="Junior Suite" width="300" />
            <p>Open-plan suite with lounge area and king bed.</p>
            <p><strong>Price:</strong> $180 per night</p>
            <button class="book-now-btn" onclick="window.location.href='booking.php'">Book Now</button>
          </article>
        </div>
        <div class="swiper-slide">
          <article class="centered-room-card">
            <h3>Family Suite</h3>
            <img src="images/room-5.jpg" alt="Family Suite" width="300" />
            <p>Spacious suite for families, two bedrooms and a living area.</p>
            <p><strong>Price:</strong> $200 per night</p>
            <button class="book-now-btn" onclick="window.location.href='booking.php'">Book Now</button>
          </article>
        </div>
      </div>
      <!-- Swiper navigation -->
      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>
      <div class="swiper-pagination"></div>
    </div>

    <h3 class="room-category-heading">Standard & Classic</h3>
    <div class="swiper standard-classic-swiper">
      <div class="swiper-wrapper">
        <!-- 7-12: Standard & Classic -->
        <div class="swiper-slide">
          <article class="centered-room-card">
            <h3>Deluxe Room</h3>
            <img src="images/Deluxe.jpeg" alt="Deluxe Room" width="300" />
            <p>Spacious room with king-size bed, balcony view, and modern amenities.</p>
            <p><strong>Price:</strong> $120 per night</p>
            <button class="book-now-btn" onclick="window.location.href='booking.php'">Book Now</button>
          </article>
        </div>
        <div class="swiper-slide">
          <article class="centered-room-card">
            <h3>Superior Room</h3>
            <img src="images/room-11.jpg" alt="Superior Room" width="300" />
            <p>Modern decor, city view, and complimentary minibar.</p>
            <p><strong>Price:</strong> $160 per night</p>
            <button class="book-now-btn" onclick="window.location.href='booking.php'">Book Now</button>
          </article>
        </div>
        <div class="swiper-slide">
          <article class="centered-room-card">
            <h3>Double Room</h3>
            <img src="images/room-7.jpg" alt="Double Room" width="300" />
            <p>Comfortable room with two double beds, ideal for friends.</p>
            <p><strong>Price:</strong> $140 per night</p>
            <button class="book-now-btn" onclick="window.location.href='booking.php'">Book Now</button>
          </article>
        </div>
        <div class="swiper-slide">
          <article class="centered-room-card">
            <h3>Classic Room</h3>
            <img src="images/room-8.jpg" alt="Classic Room" width="300" />
            <p>Timeless style, queen bed, and writing desk.</p>
            <p><strong>Price:</strong> $115 per night</p>
            <button class="book-now-btn" onclick="window.location.href='booking.php'">Book Now</button>
          </article>
        </div>
        <div class="swiper-slide">
          <article class="centered-room-card">
            <h3>Studio Room</h3>
            <img src="images/room-9.jpg" alt="Studio Room" width="300" />
            <p>Open-plan room with kitchenette and sofa bed.</p>
            <p><strong>Price:</strong> $100 per night</p>
            <button class="book-now-btn" onclick="window.location.href='booking.php'">Book Now</button>
          </article>
        </div>
        <div class="swiper-slide">
          <article class="centered-room-card">
            <h3>Budget Room</h3>
            <img src="images/room-10.jpg" alt="Budget Room" width="300" />
            <p>Affordable comfort, compact and efficient space.</p>
            <p><strong>Price:</strong> $60 per night</p>
            <button class="book-now-btn" onclick="window.location.href='booking.php'">Book Now</button>
          </article>
        </div>
      </div>
      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>
      <div class="swiper-pagination"></div>
    </div>

    <h3 class="room-category-heading">Solo & Accessible</h3>
    <div class="swiper solo-accessible-swiper">
      <div class="swiper-wrapper">
        <!-- 13-16: Solo & Accessible -->
        <div class="swiper-slide">
          <article class="centered-room-card">
            <h3>Single Room</h3>
            <img src="images/room-6.jpg" alt="Single Room" width="300" />
            <p>Perfect for solo travelers, includes workspace and complimentary breakfast.</p>
            <p><strong>Price:</strong> $80 per night</p>
            <button class="book-now-btn" onclick="window.location.href='booking.php'">Book Now</button>
          </article>
        </div>
        <div class="swiper-slide">
          <article class="centered-room-card">
            <h3>Garden View Room</h3>
            <img src="images/room-12.jpg" alt="Garden View Room" width="300" />
            <p>Relaxing views of the hotel gardens, queen bed.</p>
            <p><strong>Price:</strong> $130 per night</p>
            <button class="book-now-btn" onclick="window.location.href='booking.php'">Book Now</button>
          </article>
        </div>
        <div class="swiper-slide">
          <article class="centered-room-card">
            <h3>Accessible Room</h3>
            <img src="images/room-13.jpg" alt="Accessible Room" width="300" />
            <p>Fully accessible, roll-in shower, and support features.</p>
            <p><strong>Price:</strong> $110 per night</p>
            <button class="book-now-btn" onclick="window.location.href='booking.php'">Book Now</button>
          </article>
        </div>
        <div class="swiper-slide">
          <article class="centered-room-card">
            <h3>Business Suite</h3>
            <img src="images/room-14.jpg" alt="Business Suite" width="300" />
            <p>Work desk, high-speed Wi-Fi, and lounge access.</p>
            <p><strong>Price:</strong> $220 per night</p>
            <button class="book-now-btn" onclick="window.location.href='booking.php'">Book Now</button>
          </article>
        </div>
      </div>
      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>
      <div class="swiper-pagination"></div>
    </div>
  </main>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 HavenStay Hotel. All rights reserved.</p>
  </footer>

</body>
</html>
