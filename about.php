<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About | Baliti Hot Spring Resort</title>
<link rel="stylesheet" href="style.css">
<style>
/* RESET */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: Arial, sans-serif;
}

/* Navbar styling same as dashboard/my_account */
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
  color: #93c5fd; /* light blue highlight */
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

/* PAGE CONTAINER */
.about-container {
  max-width: 900px;
  margin: 120px auto 60px auto; /* space from top for navbar */
  background: white;
  border-radius: 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
  padding: 40px;
  line-height: 1.8;
  color: #333;
}

/* HEADING */
.about-container h1 {
  text-align: center;
  color: #1e3a8a;
  margin-bottom: 20px;
}

/* PARAGRAPH */
.about-container p {
  font-size: 16px;
  margin-bottom: 20px;
}

/* IMAGE BANNER */
.about-banner {
  width: 100%;
  height: 300px;
  background: url('mainit3.jpg') center/cover no-repeat;
  border-radius: 10px;
  margin-bottom: 30px;
}

/* BACK BUTTON */
.back-btn {
  display: inline-block;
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

<!-- ✅ NAVBAR (Fixed + Centered) -->
<nav>
  <div class="logo">
    <a href="dashboard.php">BalitiHotSpring</a>
  </div>

  <ul class="nav-links">
    <li><a href="dashboard.php">Home</a></li>
    <li><a href="about.php" class="active">About</a></li>
    <li><a href="services.php">Services</a></li>
    <li><a href="contact.php">Contact</a></li>
  </ul>

  <div class="nav-right">
    <a href="my_account.php" class="account-btn">My Account</a>
    <a href="index.php?logout=1" class="logout-btn">Logout</a>
  </div>
</nav>

<!-- ✅ ABOUT CONTENT -->
<div class="about-container">
  <div class="about-banner"></div>
  <h1>About Baliti Hot Spring Resort</h1>
  <p>
    Welcome to <strong>Baliti Hot Spring Resort</strong>, your ideal destination for rest and relaxation. 
    Nestled in a serene natural setting, our resort offers warm mineral pools, comfortable rooms, 
    and breathtaking scenery that provides a perfect escape from the hustle of daily life.
  </p>

  <p>
    We take pride in delivering excellent customer service and creating memorable experiences for 
    all our guests. Whether you’re visiting for a family vacation, a romantic getaway, or a 
    refreshing day tour, Baliti Hot Spring Resort is designed to make you feel at home.
  </p>

  <p>
    Come and experience the tranquility, enjoy our facilities, and discover why Baliti Hot Spring 
    is one of the most loved destinations for relaxation and rejuvenation.
  </p>

  <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

</body>
</html>
