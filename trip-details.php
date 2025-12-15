<?php
require_once 'db_config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid trip selected.');
}

$trip_id = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM trips WHERE trip_id = ?");
$stmt->execute([$trip_id]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$trip) {
    die('Trip not found.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= htmlspecialchars($trip['trip_name']) ?> - Details</title>
</head>

<body>

<!-- ===== HEADER (UNCHANGED) ===== -->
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

  <h1><?= htmlspecialchars($trip['trip_name']) ?></h1>
</header>
<!-- ===== END HEADER ===== -->

<main>

<!-- BASIC TRIP INFORMATION -->
<section>
  <p>
    <strong>Destination:</strong> <?= htmlspecialchars($trip['destination']) ?><br>
    <strong>Duration:</strong> <?= (int)$trip['duration_days'] ?> days<br>
    <strong>Price:</strong> $<?= number_format($trip['price'], 2) ?><br>
    <strong>Dates:</strong>
    <?= htmlspecialchars($trip['start_date']) ?> to
    <?= htmlspecialchars($trip['end_date']) ?><br>
    <strong>Available Seats:</strong> <?= (int)$trip['available_seats'] ?>
  </p>

  <?php if (!empty($trip['image_url'])): ?>
    <figure>
      <img
        src="<?= htmlspecialchars($trip['image_url']) ?>"
        alt="<?= htmlspecialchars($trip['trip_name']) ?>"
      >
      <figcaption><?= htmlspecialchars($trip['trip_name']) ?></figcaption>
    </figure>
  <?php endif; ?>

  <?php if (!empty($trip['description'])): ?>
    <p><?= htmlspecialchars($trip['description']) ?></p>
  <?php endif; ?>
</section>

<!-- 6. DAY-BY-DAY ITINERARY -->
<details>
  <summary>Day-by-Day Itinerary</summary>
  <ul>
    <?php
    if (!empty($trip['itinerary'])) {
        foreach (explode('|', $trip['itinerary']) as $item) {
            if (trim($item)) {
                echo '<li>' . htmlspecialchars($item) . '</li>';
            }
        }
    }
    ?>
  </ul>
</details>

<!-- 7. INCLUDED SERVICES -->
<details>
  <summary>Included Services</summary>
  <ul>
    <?php
    if (!empty($trip['inclusions'])) {
        foreach (explode('|', $trip['inclusions']) as $item) {
            if (trim($item)) {
                echo '<li>' . htmlspecialchars($item) . '</li>';
            }
        }
    }
    ?>
  </ul>
</details>

<!-- 8. NOT INCLUDED -->
<details>
  <summary>Not Included</summary>
  <ul>
    <?php
    if (!empty($trip['exclusions'])) {
        foreach (explode('|', $trip['exclusions']) as $item) {
            if (trim($item)) {
                echo '<li>' . htmlspecialchars($item) . '</li>';
            }
        }
    }
    ?>
  </ul>
</details>

<!-- 9. REQUIREMENTS -->
<details>
  <summary>Requirements</summary>
  <ul>
    <?php
    if (!empty($trip['requirements'])) {
        foreach (explode('|', $trip['requirements']) as $item) {
            if (trim($item)) {
                echo '<li>' . htmlspecialchars($item) . '</li>';
            }
        }
    }
    ?>
  </ul>
</details>
<br></br>

<!-- 10. BOOKING LINK -->
<form action="booking.php" method="get" target="_blank">
<input type="hidden" name="trip_id" value="<?= $trip['trip_id'] ?>">
<button type="submit">Book This Trip</button>
</form>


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
