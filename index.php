<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tours_travels";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['contact_submit'])) {
  $name = $_POST['username'];
  $email = $_POST['email'];
  $message = $_POST['message'];

  $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $name, $email, $message);
  if ($stmt->execute()) {
    echo "<script>alert('Message sent successfully!');</script>";
  } else {
    echo "<script>alert('Error sending message!');</script>";
  }
  $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['booking_submit'])) {
  $fullname = $_POST['fullname'];
  $destination = $_POST['destination'];
  $travelDate = $_POST['travelDate'];
  $people = $_POST['people'];

  $stmt = $conn->prepare("INSERT INTO bookings (fullname, destination, travel_date, people) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("sssi", $fullname, $destination, $travelDate, $people);
  if ($stmt->execute()) {
    echo "<script>alert('Booking successful!');</script>";
  } else {
    echo "<script>alert('Error booking trip!');</script>";
  }
  $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tours and Travels</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>Tours and Travels</h1>
    <nav>
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#destinations">Destinations</a></li>
        <li><a href="#about">About Us</a></li>
        <li><a href="#contact">Contact</a></li>
        <li><a href="#booking">Booking</a></li>
      </ul>
    </nav>
  </header>

  <section class="banner" style="background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');">
    <div>
      <h1>Ready for Adventure?</h1>
      <p>Explore the best destinations with us and create unforgettable memories!</p>
    </div>
  </section>

  <section id="about" class="about">
    <h1>About Us</h1>
    <p>
      We are a trusted tours and travels company helping you explore the best destinations across India.
      From breathtaking mountains to serene beaches, we ensure unforgettable travel experiences tailored to your needs.
    </p>
  </section>


  <section id="destinations" class="destinations">
    <h1>Featured Destinations</h1>
    <div class="gallery">
      <div class="destination-card">
        <img src="goa.jpg" alt="Goa">
        <h3>Goa</h3>
        <p>Golden beaches, vibrant nightlife, and Portuguese heritage in India's coastal paradise.</p>
      </div>
      <div class="destination-card">
        <img src="manali.jpg" alt="Manali">
        <h3>Manali</h3>
        <p>Snow-capped mountains, adventure sports, and serene valleys in Himachal Pradesh.</p>
      </div>
      <div class="destination-card">
        <img src="jaipur.jpg" alt="Jaipur">
        <h3>Jaipur</h3>
        <p>Royal palaces, colorful markets, and rich Rajasthani culture in the Pink City.</p>
      </div>
      <div class="destination-card">
        <img src="ker.jpg" alt="Kerala">
        <h3>Kerala</h3>
        <p>Tranquil backwaters, lush green hills, and pristine beaches in “God’s Own Country.”</p>
      </div>
      <div class="destination-card">
        <img src="delhi.jpg" alt="Delhi">
        <h3>Delhi</h3>
        <p>Ancient history meets modern life in India’s bustling capital city.</p>
      </div>
    </div>
  </section>

  
  <section id="contact" class="contact">
    <h1>Contact Form</h1>
    <form method="POST" action="#contact">
      <label for="username">Name:</label>
      <input type="text" id="username" name="username" required>

      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required>

      <label for="message">Message:</label>
      <textarea id="message" name="message" rows="4" required></textarea>

      <button type="submit" name="contact_submit">Send Message</button>
    </form>
  </section>

  <!-- Booking Form -->
  <section id="booking" class="contact">
    <h1>Book Your Trip</h1>
    <form method="POST" action="#booking">
      <label for="fullname">Full Name:</label>
      <input type="text" id="fullname" name="fullname" required>

      <label for="destination">Destination:</label>
      <select id="destination" name="destination" required>
        <option value="">-- Select Destination --</option>
        <option value="Goa">Goa</option>
        <option value="Manali">Manali</option>
        <option value="Jaipur">Jaipur</option>
        <option value="Kerala">Kerala</option>
        <option value="Delhi">Delhi</option>
      </select>

      <label for="travelDate">Travel Date:</label>
      <input type="date" id="travelDate" name="travelDate" required>

      <label for="people">No. of Travelers:</label>
      <input type="number" id="people" name="people" min="1" required>

      <button type="submit" name="booking_submit">Book Now</button>
    </form>
  </section>

  <!-- Footer -->
  <footer>
    &copy; 2025 Tours and Travels. All rights reserved.
  </footer>

</body>
</html>
