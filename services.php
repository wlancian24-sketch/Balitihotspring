<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Services | Baliti Hot Spring Resort</title>
<link rel="stylesheet" href="style.css">
<style>
/* RESET */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: Arial, sans-serif;
}

/* Navbar styling (same as dashboard/my_account) */
nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background-color: #1e3a8a;
  padding: 15px 50px;
  color: white;
  width: 100%;
  position: fixed;
  top: 0;
  left: 0;
  z-index: 1000;
  box-shadow: 0 2px 10px rgba(0,0,0,0.2);
}

nav .logo a {
  color: white;
  text-decoration: none;
  font-size: 22px;
  font-weight: bold;
}

.nav-links {
  list-style: none;
  display: flex;
  gap: 25px;
}

.nav-links a {
  color: white;
  text-decoration: none;
  font-weight: bold;
  transition: color 0.3s;
}

.nav-links a:hover,
.nav-links a.active {
  color: #93c5fd;
}

.nav-right {
  display: flex;
  gap: 10px;
}

.account-btn, .logout-btn {
  padding: 8px 14px;
  border-radius: 6px;
  text-decoration: none;
  color: white;
  font-weight: bold;
}

.account-btn { background-color: #2563eb; }
.logout-btn { background-color: #dc2626; }

.account-btn:hover { background-color: #1d4ed8; }
.logout-btn:hover { background-color: #b91c1c; }

/* MAIN CONTENT */
.services-container {
  max-width: 1100px;
  margin: 120px auto 60px auto;
  background: white;
  border-radius: 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
  padding: 40px;
  color: #333;
  text-align: center;
}

/* HEADER */
.services-container h1 {
  color: #1e3a8a;
  margin-bottom: 10px;
}

.services-container p {
  color: #555;
  margin-bottom: 30px;
}

/* SERVICE GRID */
.service-grid {
  display: flex;
  flex-direction: column;
  gap: 25px;
  align-items: center;
}

/* SERVICE CARD */
.service-card {
  background: #f9fafb;
  padding: 25px;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.service-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.service-card img {
  width: 100%;
  height: 250px; /* make them taller for better clarity */
  object-fit: cover;
  border-radius: 10px;
  margin-bottom: 15px;
  filter: brightness(1.1) contrast(1.15) saturate(1.2);
  transition: transform 0.3s ease, filter 0.3s ease;
}

.service-card img:hover {
  transform: scale(1.03);
  filter: brightness(1.2) contrast(1.2) saturate(1.3);
}
.service-card h3 {
  color: #1e3a8a;
  margin-bottom: 10px;
}

.service-card p {
  font-size: 15px;
  color: #444;
  line-height: 1.6;
}

/* BACK BUTTON */
.back-btn {
  display: inline-block;
  margin-top: 30px;
  background-color: #2563eb;
  color: white;
  text-decoration: none;
  padding: 10px 15px;
  border-radius: 8px;
  transition: background-color 0.3s ease;
}

.back-btn:hover {
  background-color: #1d4ed8;
}
</style>
</head>
<body>

<!-- ✅ NAVBAR (same as dashboard/my_account) -->
<nav>
  <div class="logo">
    <a href="dashboard.php">BalitiHotSpring</a>
  </div>

  <ul class="nav-links">
    <li><a href="dashboard.php">Home</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="services.php" class="active">Services</a></li>
    <li><a href="contact.php">Contact</a></li>
  </ul>

  <div class="nav-right">
    <a href="my_account.php" class="account-btn">My Account</a>
    <a href="index.php?logout=1" class="logout-btn">Logout</a>
  </div>
</nav>

<!-- ✅ SERVICES SECTION -->
<div class="services-container">
  <h1>Our Services</h1>
  <p>Discover the relaxing amenities and activities we offer for your perfect getaway.</p>

  <div class="service-grid">
    <div class="service-card">
      <img src="hot1.jpg" alt="Hot Spring Pools">
      <h3>Natural Hot Spring Pools</h3>
      <p>Enjoy our therapeutic mineral pools that help relieve stress and promote relaxation. Perfect for families and couples.</p>
    </div>

    <div class="service-card">
      <img src="hot3.jpg" alt="Private Cottages">
      <h3>Private Cottages & Rooms</h3>
      <p>Comfortable and well-maintained cottages designed for your privacy and comfort during your stay.</p>
    </div>

    <div class="service-card">
      <img src="hot2.jpg" alt="Restaurant">
      <h3>Comfort Rooms & Shower Facilities</h3>
      <p>Our comfort rooms are designed with cleanliness, convenience, and comfort in mind. Each facility is regularly maintained to ensure a fresh and hygienic environment for all guests. Spacious showers with both hot and cold water provide the perfect way to refresh after a relaxing dip in our hot spring pools. Well-lit mirrors, changing areas, and modern amenities guarantee a pleasant experience for everyone.</p>
    </div>

    <div class="service-card">
      <img src="massage.jpg" alt="Massage Services">
      <h3>Massage & Wellness</h3>
      <p>Relax with our soothing massage and spa services, designed to rejuvenate your body and mind.</p>
    </div>
  </div>

  <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

</body>
</html>
