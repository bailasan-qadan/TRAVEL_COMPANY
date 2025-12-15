<?php
require 'db_config.php';

$selected_trip_id = isset($_GET['trip_id']) ? (int)$_GET['trip_id'] : 0;

if (!$selected_trip_id) {
    die("Invalid or missing trip ID.");
}

/* Fetch the selected trip details */
$stmt = $pdo->prepare("SELECT * FROM trips WHERE trip_id = ?");
$stmt->execute([$selected_trip_id]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$trip) {
    die("Trip not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Booking - Palestine Travel Company</title>
</head>
<body>
<header>
  <table>
    <tr>
      <td><img src="images/logo.png" alt="Palestine Travel Company logo" width="30"></td>
      <td><h1>Palestina</h1></td>
    </tr>
  </table>

  <nav>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="../ass1/destinations.html">Destinations</a></li>
      <li><a href="tour-packages.php">Tour Packages</a></li>
      <li><a href="search-trips.php">Search</a></li>
    </ul>
  </nav>
  <h1>Booking & Contact</h1>
</header>

<main>
<section>
<h2>Book a Tour</h2>

<!-- Display pre-filled trip information -->
<h3>Trip Information</h3>
<p><strong>Trip Name:</strong> <?= htmlspecialchars($trip['trip_name']) ?></p>
<p><strong>Destination:</strong> <?= htmlspecialchars($trip['destination']) ?></p>
<p><strong>Start Date:</strong> <?= $trip['start_date'] ?></p>
<p><strong>End Date:</strong> <?= $trip['end_date'] ?></p>
<p><strong>Duration:</strong> <?= $trip['duration_days'] ?> days</p>
<p><strong>Price per person:</strong> $<?= number_format($trip['price'], 2) ?></p>
<p><strong>Available seats:</strong> <?= $trip['available_seats'] ?></p>

<form action="process-booking.php" method="post">
<!-- Hidden fields for trip info -->
<input type="hidden" name="trip_id" value="<?= $trip['trip_id'] ?>">
<input type="hidden" name="trip_name" value="<?= htmlspecialchars($trip['trip_name']) ?>">
<input type="hidden" name="trip_price" value="<?= $trip['price'] ?>">

<fieldset>
<legend>Personal Information</legend>
<label for="name">Full Name</label><br>
<input type="text" id="name" name="name" required><br><br>

<label for="email">Email</label><br>
<input type="email" id="email" name="email" required><br><br>

<label for="phone">Phone</label><br>
<input type="tel" id="phone" name="phone" required>
</fieldset>

<fieldset>
<legend>Booking Details</legend>
<label for="travelers">Number of Travelers</label><br>
<input type="number" id="travelers" name="travelers" min="1" required>
</fieldset>

<fieldset>
<legend>Payment Information</legend>
<p>Payment Method:</p>
<input type="radio" name="payment_method" value="Visa" required> Visa<br>
<input type="radio" name="payment_method" value="Master" required> Master<br><br>

<label for="card_number">Card Number (16 digits)</label><br>
<input type="text" id="card_number" name="card_number" pattern="[0-9]{16}" required><br><br>

<label for="card_name">Cardholder Name</label><br>
<input type="text" id="card_name" name="card_name" pattern="[A-Za-z ]+" required><br><br>

<label for="expiry">Expiry Date (MM/YYYY)</label><br>
<input type="month" id="expiry" name="expiry_date" required>
</fieldset>

<fieldset>
<legend>Special Requests</legend>
<textarea name="special_requests" rows="5"></textarea>
</fieldset>

<button type="submit">Submit Booking</button>
<button type="reset">Reset</button>
</form>
</section>
</main>

<footer>
  <h3>Contact</h3>
  <ul>
    <li>Palestine Travel Company</li>
    <li>Address: Ramallah, Palestine</li>
    <li>Phone: +970-568-756-532</li>
    <li>Email: <a href="mailto:palestinetravel@gmail.com">palestinetravel@gmail.com</a></li>
  </ul>

  <nav>
    <ul>
      <li><a href="../ass1/about.html">About Us</a></li>
      <li><a href="../ass1/gallery.html">Gallery</a></li>
      <li><a href="../ass1/faq.html">FAQ</a></li>
    </ul>
  </nav>

  <p>&copy; 2025 Palestine Travel Company</p>
</footer>
</body>
</html>
