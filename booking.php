<?php
// Booking handler: validates input, saves to database, and displays a confirmation message.
require_once __DIR__ . '/config.php';

$errors = [];
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = trim($_POST['name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $roomType  = trim($_POST['room_type'] ?? '');
    $arrival   = trim($_POST['arrival'] ?? '');
    $departure = trim($_POST['departure'] ?? '');
    $guests    = trim($_POST['guests'] ?? '1');
    $notes     = trim($_POST['notes'] ?? '');

    if ($name === '') {
        $errors[] = 'Please enter your full name.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($arrival === '') {
        $errors[] = 'Please select an arrival date.';
    } elseif (strtotime($arrival) < strtotime(date('Y-m-d'))) {
        $errors[] = 'Arrival date cannot be in the past.';
    }
    if ($departure === '') {
        $errors[] = 'Please select a departure date.';
    } elseif (strtotime($departure) <= strtotime($arrival)) {
        $errors[] = 'Departure date must be after the arrival date.';
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare('
            INSERT INTO bookings (name, email, phone, room_type, arrival, departure, guests, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ');

        if ($stmt) {
            $stmt->bind_param(
                'ssssssis',
                $name,
                $email,
                $phone,
                $roomType,
                $arrival,
                $departure,
                $guests,
                $notes
            );
            if ($stmt->execute()) {
                $successMessage = 'Thank you, ' . htmlspecialchars($name) .
                    '! Your booking request has been saved. We will contact you shortly to confirm.';
            } else {
                $errors[] = 'We were unable to save your booking. Please try again later.';
            }
            $stmt->close();
        } else {
            $errors[] = 'We were unable to process your booking at this time.';
        }
    }
}

// Pre-fill values from GET (e.g., from home quick booking) or POST
function field_value(string $key, $default = ''): string {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        return htmlspecialchars($_POST[$key] ?? $default);
    }
    return htmlspecialchars($_GET[$key] ?? $default);
}

include 'partials/header.php';
?>

<main class="section">
    <div class="container booking-layout">
        <div>
            <h1>Book Your Stay</h1>
            <p>Fill in your details and we will confirm your reservation via email or phone.</p>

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

            <form action="booking.php" method="post" class="booking-form">
                <div class="form-row">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required value="<?php echo field_value('name'); ?>">
                </div>

                <div class="form-grid">
                    <div class="form-row">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required value="<?php echo field_value('email'); ?>">
                    </div>
                    <div class="form-row">
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone" value="<?php echo field_value('phone'); ?>">
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-row">
                        <label for="room_type">Room Type</label>
                        <select id="room_type" name="room_type">
                            <?php
                            $roomFromQuery = field_value('room', '');
                            $selectedRoom = field_value('room_type', $roomFromQuery);
                            $roomOptions = [
                                '' => 'Select a room type',
                                'deluxe' => 'Deluxe Room',
                                'executive' => 'Executive Suite',
                                'presidential' => 'Presidential Suite',
                            ];
                            foreach ($roomOptions as $value => $label):
                                $selected = ($selectedRoom === $value) ? 'selected' : '';
                                ?>
                                <option value="<?php echo htmlspecialchars($value); ?>" <?php echo $selected; ?>>
                                    <?php echo htmlspecialchars($label); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-row">
                        <label for="guests">Guests</label>
                        <select id="guests" name="guests">
                            <?php
                            $guestsValue = field_value('guests', '2');
                            for ($i = 1; $i <= 6; $i++):
                                $selected = ($guestsValue == (string)$i) ? 'selected' : '';
                                ?>
                                <option value="<?php echo $i; ?>" <?php echo $selected; ?>><?php echo $i; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-row">
                        <label for="arrival">Arrival</label>
                        <input type="date" id="arrival" name="arrival" required min="<?php echo date('Y-m-d'); ?>" value="<?php echo field_value('arrival'); ?>">
                    </div>
                    <div class="form-row">
                        <label for="departure">Departure</label>
                        <input type="date" id="departure" name="departure" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" value="<?php echo field_value('departure'); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <label for="notes">Special Requests</label>
                    <textarea id="notes" name="notes" rows="4" placeholder="Allergies, late check-in, airport pickup, etc."><?php echo field_value('notes'); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Submit Booking Request</button>
            </form>
        </div>

        <aside class="booking-aside">
            <h2>Your Stay at a Villa Florence</h2>
            <ul class="icon-list">
                <li>✔ Complimentary breakfast included with all rooms</li>
                <li>✔ Free cancellation up to 24 hours before arrival</li>
                <li>✔ Pay at property or request secure online payment link</li>
                <li>✔ Dedicated concierge for custom experiences</li>
            </ul>
            <p class="small-text">
                Once you submit this form, our reservations team will review availability and reach out
                with a confirmation and secure payment options.
            </p>
        </aside>
    </div>
</main>

<?php include 'partials/footer.php'; ?>