<?php
// Restaurant reservation handler: saves reservations to the database.
require_once __DIR__ . '/config.php';

$errors = [];
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    // Reuse arrival/departure fields from the form as date/time
    $reservationDate = trim($_POST['arrival'] ?? '');
    $reservationTime = trim($_POST['departure'] ?? '');
    $guests          = trim($_POST['guests'] ?? '2');
    $notes           = trim($_POST['notes'] ?? '');

    if ($name === '') {
        $errors[] = 'Please enter your full name.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($reservationDate === '') {
        $errors[] = 'Please select a reservation date.';
    }
    if ($reservationTime === '') {
        $errors[] = 'Please select a reservation time.';
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare('
            INSERT INTO restaurant_reservations
                (name, email, phone, reservation_date, reservation_time, guests, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ');

        if ($stmt) {
            $stmt->bind_param(
                'sssssis',
                $name,
                $email,
                $phone,
                $reservationDate,
                $reservationTime,
                $guests,
                $notes
            );
            if ($stmt->execute()) {
                $successMessage = 'Thank you, ' . htmlspecialchars($name) .
                    '! Your restaurant reservation request has been saved. We will confirm shortly.';
            } else {
                $errors[] = 'We were unable to save your reservation. Please try again later.';
            }
            $stmt->close();
        } else {
            $errors[] = 'We were unable to process your reservation at this time.';
        }
    }
}

include 'partials/header.php';
?>

<main class="section">
    <div class="container booking-layout">
        <div>
            <h1>Restaurant Reservation</h1>
            <p>Thank you for choosing Ember &amp; Vine. Use the form below to request a table.</p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if ($successMessage): ?>
                <div class="alert alert-success">
                    <?php echo $successMessage; ?>
                </div>
            <?php endif; ?>

            <form action="restaurant_reserve.php" method="post" class="booking-form">
                <div class="form-row">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                </div>
                <div class="form-grid">
                    <div class="form-row">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                    <div class="form-row">
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-row">
                        <label for="arrival">Date</label>
                        <input type="date" id="arrival" name="arrival" required value="<?php echo htmlspecialchars($_POST['arrival'] ?? ''); ?>">
                    </div>
                    <div class="form-row">
                        <label for="departure">Time</label>
                        <input type="time" id="departure" name="departure" required value="<?php echo htmlspecialchars($_POST['departure'] ?? ''); ?>">
                    </div>
                </div>
                <div class="form-row">
                    <label for="guests">Guests</label>
                    <select id="guests" name="guests">
                        <?php
                        $guestsValue = $_POST['guests'] ?? '2';
                        for ($i = 1; $i <= 8; $i++):
                            $selected = ($guestsValue == (string)$i) ? 'selected' : '';
                            ?>
                            <option value="<?php echo $i; ?>" <?php echo $selected; ?>><?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="form-row">
                    <label for="notes">Special Requests</label>
                    <textarea id="notes" name="notes" rows="4" placeholder="Occasion, dietary needs, seating preference, etc."><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit Reservation</button>
            </form>
        </div>
        <aside class="booking-aside">
            <h2>Dining Details</h2>
            <ul class="icon-list">
                <li>✔ Smart casual dress code</li>
                <li>✔ Please arrive 10 minutes before your reservation time</li>
                <li>✔ We hold tables for 20 minutes before releasing</li>
                <li>✔ Let us know about any allergies in advance</li>
            </ul>
        </aside>
    </div>
</main>

<?php include 'partials/footer.php'; ?>


