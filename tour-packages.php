<?php
require_once 'db_config.php';
$stmt = $pdo->prepare("SELECT * FROM trips");
$stmt->execute();
$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Palestina - Tour Packages</title>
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
  <h1>Available Tour Packages</h1>
</header>


<main>
<section aria-labelledby="packages-heading">
<h3 id="packages-heading">Available Tour Packages</h3>


<table>
<caption>Available Tour Packages</caption>
<thead>
<tr>
<th>Package Name</th>
<th>Duration (days)</th>
<th>Price (USD)</th>
<th>Destinations Covered</th>
<th>Available Seats</th>
</tr>
</thead>
<tbody>


<?php foreach ($trips as $trip): ?>
<tr>
<td>
<a href="trip-details.php?id=<?= $trip['trip_id'] ?>">
<?= htmlspecialchars($trip['trip_name']) ?>
</a>
</td>
<td><?= $trip['duration_days'] ?> days</td>
<td>$<?= $trip['price'] ?></td>
<td><?= htmlspecialchars($trip['destination']) ?></td>
<td><?= $trip['available_seats'] ?></td>
</tr>
<?php endforeach; ?>


</tbody>
</table>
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