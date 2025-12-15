<?php
require 'db_config.php';

/* Allow only POST */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request");
}

/* Required user-submitted fields */
$required = ['trip_id', 'name', 'email', 'phone', 'travelers', 'payment_method'];

foreach ($required as $field) {
    if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
        die("Missing required field: $field");
    }
}

/* Sanitize & cast */
$trip_id   = (int)$_POST['trip_id'];
$travelers = (int)$_POST['travelers'];
$name      = trim($_POST['name']);
$email     = trim($_POST['email']);
$phone     = trim($_POST['phone']);
$payment   = trim($_POST['payment_method']);
$card      = $_POST['card_number'] ?? null;
$card_name = $_POST['card_name'] ?? null;
$expiry    = $_POST['expiry_date'] ?? null;
$requests  = $_POST['special_requests'] ?? null;

/* Validate travelers */
if ($travelers <= 0) {
    die("Invalid number of travelers");
}

/* Validate email format */
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format");
}

/* Validate card details if payment is card */
if (in_array($payment, ['Visa', 'Master'])) {
    if (!preg_match('/^\d{16}$/', $card)) {
        die("Card number must be 16 digits");
    }
    if (!preg_match('/^[A-Za-z ]+$/', $card_name)) {
        die("Cardholder name must contain only letters and spaces");
    }
   if (!preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', $expiry, $matches)) {
    die("Invalid expiry date");
}

$year  = $matches[1];
$month = $matches[2];

$expiryFormatted = $month . '/' . $year;
}

/* Fetch trip (source of truth) */
$stmt = $pdo->prepare(
    "SELECT trip_name, destination, price, available_seats
     FROM trips
     WHERE trip_id = ?"
);
$stmt->execute([$trip_id]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$trip) {
    die("Trip not found");
}

/* Check seats */
if ($travelers > $trip['available_seats']) {
    die("Not enough seats available");
}

/* Calculate total */
$total = (float)$trip['price'] * $travelers;

/* Insert booking */
$insert = $pdo->prepare(
    "INSERT INTO bookings
    (trip_id, customer_name, customer_email, customer_phone,
     num_travelers, total_amount, payment_method, card_number, special_requests)
    VALUES (?,?,?,?,?,?,?,?,?)"
);

if (!$insert->execute([
    $trip_id,
    $name,
    $email,
    $phone,
    $travelers,
    $total,
    $payment,
    $card,
    $requests
])) {
    die("Booking insert failed");
}

/* Get booking ID immediately */
$booking_id = $pdo->lastInsertId();

/* Update seats */
$update = $pdo->prepare(
    "UPDATE trips
     SET available_seats = available_seats - ?
     WHERE trip_id = ?"
);
$update->execute([$travelers, $trip_id]);

/* Confirmation */
echo "<h2>Booking Confirmed</h2>";
echo "<p><strong>Booking ID:</strong> " . htmlspecialchars($booking_id) . "</p>";
echo "<p><strong>Customer:</strong> " . htmlspecialchars($name) . "</p>";
echo "<p><strong>Trip:</strong> " . htmlspecialchars($trip['trip_name']) . 
     " (" . htmlspecialchars($trip['destination']) . ")</p>";
echo "<p><strong>Number of Travelers:</strong> " . $travelers . "</p>";
echo "<p><strong>Price per traveler:</strong> $" . number_format($trip['price'], 2) . "</p>";
echo "<p><strong>Total Paid:</strong> $" . number_format($total, 2) . "</p>";
?>
