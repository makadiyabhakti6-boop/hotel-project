<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/header.php';

?>

<h1 class="admin-page-title">Restaurant Reservations</h1>
<p class="admin-page-subtitle">All reservation requests for Ember &amp; Vine restaurant.</p>

<div class="admin-card">
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Date</th>
            <th>Time</th>
            <th>Guests</th>
            <th>Notes</th>
            <th>Created</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if ($result = $mysqli->query('SELECT * FROM restaurant_reservations ORDER BY created_at DESC LIMIT 100')):
            if ($result->num_rows === 0): ?>
                <tr>
                    <td colspan="9">No restaurant reservations found.</td>
                </tr>
            <?php
            else:
                while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo (int)$row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['reservation_date']); ?></td>
                        <td><?php echo htmlspecialchars($row['reservation_time']); ?></td>
                        <td><?php echo htmlspecialchars($row['guests']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($row['notes'])); ?></td>
                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                    </tr>
                <?php endwhile;
            endif;
            $result->free();
        else: ?>
            <tr>
                <td colspan="9">Unable to load restaurant reservations.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>


