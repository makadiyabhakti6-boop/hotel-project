<?php
require_once __DIR__ . '/config.php';
include 'partials/header.php';

// load rooms
$rooms = [];
if ($result = $mysqli->query('SELECT * FROM rooms ORDER BY price_per_night ASC')) {
    while ($row = $result->fetch_assoc()) {
        $rooms[] = $row;
    }
    $result->free();
}
?>

<main class="section section-alt">
    <div class="container">
        <header class="section-header">
            <h2>Our Rooms</h2>
            <p>Choose from our versatile selection of rooms, each designed to provide comfort and style.</p>
        </header>
        <div class="card-grid">
            <?php if (empty($rooms)): ?>
                <p>No rooms configured yet. Please check back later.</p>
            <?php else: ?>
                <?php foreach ($rooms as $index => $room): ?>
                    <?php
                    $imageKey = !empty($room['image_key']) ? $room['image_key'] : (($index % 3) + 1);
                    $imageUrl = !empty($room['image_url']) ? $room['image_url'] : null;
                    ?>
                    <article class="card">
                        <div class="card-image <?php echo $imageUrl ? '' : 'card-image-' . htmlspecialchars($imageKey); ?>" <?php if ($imageUrl): ?>style="background-image:url('<?php echo htmlspecialchars($imageUrl); ?>');"<?php endif; ?>></div>
                        <div class="card-body">
                            <h3><?php echo htmlspecialchars($room['name']); ?></h3>
                            <?php if (!empty($room['description'])): ?>
                                <p><?php echo htmlspecialchars($room['description']); ?></p>
                            <?php endif; ?>
                            <ul class="feature-list">
                                <?php if (!empty($room['size_sqm'])): ?>
                                    <li><?php echo (int)$room['size_sqm']; ?> m² room size</li>
                                <?php endif; ?>
                                <li>Up to <?php echo (int)$room['capacity']; ?> guests</li>
                            </ul>
                            <div class="card-footer">
                                <span class="price">From $<?php echo htmlspecialchars($room['price_per_night']); ?> / night</span>
                                <a href="booking.php?room=<?php echo urlencode(strtolower($room['name'])); ?>" class="btn btn-primary">
                                    Book <?php echo htmlspecialchars($room['name']); ?>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include 'partials/footer.php';
