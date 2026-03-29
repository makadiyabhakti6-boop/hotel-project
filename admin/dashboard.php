<?php
require_once("auth.php");


require_once __DIR__ . '/header.php';

// Get simple counts
$bookingCount = 0;
$restaurantCount = 0;

if ($result = $mysqli->query('SELECT COUNT(*) AS c FROM bookings')) {
    $row = $result->fetch_assoc();
    $bookingCount = (int)($row['c'] ?? 0);
    $result->free();
}

if ($result = $mysqli->query('SELECT COUNT(*) AS c FROM restaurant_reservations')) {
    $row = $result->fetch_assoc();
    $restaurantCount = (int)($row['c'] ?? 0);
    $result->free();
}

?>

<h1 class="admin-page-title">Dashboard</h1>
<p class="admin-page-subtitle">Overview of room bookings and restaurant reservations.</p>

<div class="admin-stat-grid">
    <div class="admin-stat">
        <div class="admin-stat-label">Total Room Bookings</div>
        <div class="admin-stat-value"><?php echo $bookingCount; ?></div>
    </div>
    <div class="admin-stat">
        <div class="admin-stat-label">Restaurant Reservations</div>
        <div class="admin-stat-value"><?php echo $restaurantCount; ?></div>
    </div>
    <div class="admin-stat">
        <div class="admin-stat-label">Combined Requests</div>
        <div class="admin-stat-value"><?php echo $bookingCount + $restaurantCount; ?></div>
    </div>
</div>

<div class="admin-card">
    <h2 style="margin-top:0;">Recent Requests</h2>
    <p class="admin-page-subtitle" style="margin-bottom: 0.75rem;">Latest 10 entries from both bookings and restaurant reservations.</p>
    <table>
        <thead>
        <tr>
            <th>Type</th>
            <th>Name</th>
            <th>Email</th>
            <th>Details</th>
            <th>Created</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $sql = "
            (SELECT 'booking' AS type, name, email,
                    CONCAT('Room: ', COALESCE(NULLIF(room_type,''),'(unspecified)'), ' · ', arrival, ' → ', departure) AS details,
                    created_at
             FROM bookings)
            UNION ALL
            (SELECT 'restaurant' AS type, name, email,
                    CONCAT('Date: ', reservation_date, ' · Time: ', reservation_time, ' · Guests: ', guests) AS details,
                    created_at
             FROM restaurant_reservations)
            ORDER BY created_at DESC
            LIMIT 10
        ";
        if ($result = $mysqli->query($sql)):
            if ($result->num_rows === 0): ?>
                <tr>
                    <td colspan="5">No requests yet.</td>
                </tr>
            <?php
            else:
                while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php if ($row['type'] === 'booking'): ?>
                                <span class="badge badge-booking">Booking</span>
                            <?php else: ?>
                                <span class="badge badge-restaurant">Restaurant</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['details']); ?></td>
                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                    </tr>
                <?php endwhile;
            endif;
            $result->free();
        else: ?>
            <tr>
                <td colspan="5">Unable to load data.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>


