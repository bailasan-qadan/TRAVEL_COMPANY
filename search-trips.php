<?php
require 'db_config.php';

// Fetch all unique destinations for the dropdown
$destinationsStmt = $pdo->query("SELECT DISTINCT destination FROM trips ORDER BY destination ASC");
$destinationsList = $destinationsStmt->fetchAll(PDO::FETCH_COLUMN);

// Base SQL
$sql = "SELECT * FROM trips WHERE 1=1";
$params = [];

// Filters
if (!empty($_GET['destination'])) {
    $sql .= " AND destination = ?";
    $params[] = $_GET['destination'];
}

if (!empty($_GET['min_price'])) {
    $sql .= " AND price >= ?";
    $params[] = $_GET['min_price'];
}

if (!empty($_GET['max_price'])) {
    $sql .= " AND price <= ?";
    $params[] = $_GET['max_price'];
}

if (!empty($_GET['start_date'])) {
    $sql .= " AND start_date >= ?";
    $params[] = $_GET['start_date'];
}

if (!empty($_GET['end_date'])) {
    $sql .= " AND end_date <= ?";
    $params[] = $_GET['end_date'];
}

if (!empty($_GET['min_duration'])) {
    $sql .= " AND duration_days >= ?";
    $params[] = $_GET['min_duration'];
}

// Execute query
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Palestina - Search</title>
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
</header>

<form method="get">
  Destination: 
  <select name="destination">
    <option value="">--All--</option>
    <?php foreach ($destinationsList as $dest): ?>
      <option value="<?= htmlspecialchars($dest) ?>" <?= (isset($_GET['destination']) && $_GET['destination'] === $dest) ? 'selected' : '' ?>>
        <?= htmlspecialchars($dest) ?>
      </option>
    <?php endforeach; ?>
  </select>
  
  Start Date: <input type="date" name="start_date" value="<?= $_GET['start_date'] ?? '' ?>">
  End Date: <input type="date" name="end_date" value="<?= $_GET['end_date'] ?? '' ?>">
  
  Min Price: <input type="number" name="min_price" value="<?= $_GET['min_price'] ?? '' ?>">
  Max Price: <input type="number" name="max_price" value="<?= $_GET['max_price'] ?? '' ?>">
  
  Min Duration (days): <input type="number" name="min_duration" value="<?= $_GET['min_duration'] ?? '' ?>">
  
  <input type="submit" value="Search">
</form>

<?php if ($results): ?>
<table>
<tr>
  <th>Trip Name</th>
  <th>Destination</th>
  <th>Duration (days)</th>
  <th>Price ($)</th>
  <th>Start Date</th>
</tr>
<?php foreach ($results as $trip): ?>
<tr>
  <td>
    <a href="trip-details.php?id=<?= $trip['trip_id'] ?>" target="_blank">
      <?= htmlspecialchars($trip['trip_name']) ?>
    </a>
  </td>
  <td><?= htmlspecialchars($trip['destination']) ?></td>
  <td><?= $trip['duration_days'] ?></td>
  <td><?= $trip['price'] ?></td>
  <td><?= $trip['start_date'] ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php else: ?>
<p>No trips found matching your criteria.</p>
<?php endif; ?>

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
