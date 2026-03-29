<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/header.php';

$message = '';
$isError = false;

// Handle approve / reject actions
if (isset($_GET['action'], $_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    if ($id > 0 && in_array($action, ['approve', 'reject'], true)) {
        $newStatus = $action === 'approve' ? 'approved' : 'rejected';
        if ($stmt = $mysqli->prepare('UPDATE bookings SET status = ? WHERE id = ?')) {
            $stmt->bind_param('si', $newStatus, $id);
            if ($stmt->execute()) {
                $message = 'Booking #' . $id . ' marked as ' . $newStatus . '.';
            } else {
                $message = 'Failed to update booking status.';
                $isError = true;
            }
            $stmt->close();
        }
    }
}
?>

<h1 class="admin-page-title">Room Bookings</h1>
<p class="admin-page-subtitle">Approve or reject room booking requests submitted from the website.</p>

<?php if ($message): ?>
    <div class="alert <?php echo $isError ? 'alert-error' : 'alert-success'; ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<div class="admin-card">
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Room</th>
            <th>Arrival</th>
            <th>Departure</th>
            <th>Guests</th>
            <th>Status</th>
            <th>Notes</th>
            <th>Created</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if ($result = $mysqli->query('SELECT * FROM bookings ORDER BY created_at DESC LIMIT 100')):
            if ($result->num_rows === 0): ?>
                <tr>
                    <td colspan="12">No bookings found.</td>
                </tr>
            <?php
            else:
                while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo (int)$row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['room_type']); ?></td>
                        <td><?php echo htmlspecialchars($row['arrival']); ?></td>
                        <td><?php echo htmlspecialchars($row['departure']); ?></td>
                        <td><?php echo htmlspecialchars($row['guests']); ?></td>
                        <td>
                            <?php
                            $status = $row['status'] ?? 'pending';
                            if ($status === 'approved') {
                                echo '<span class="badge badge-booking">Approved</span>';
                            } elseif ($status === 'rejected') {
                                echo '<span class="badge badge-restaurant">Rejected</span>';
                            } else {
                                echo '<span class="badge">Pending</span>';
                            }
                            ?>
                        </td>
                        <td><?php echo nl2br(htmlspecialchars($row['notes'])); ?></td>
                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                        <td>
                            <a href="bookings.php?action=approve&amp;id=<?php echo (int)$row['id']; ?>">Approve</a>
                            |
                            <a href="bookings.php?action=reject&amp;id=<?php echo (int)$row['id']; ?>">Reject</a>
                        </td>
                    </tr>
                <?php endwhile;
            endif;
            $result->free();
        else: ?>
            <tr>
                <td colspan="12">Unable to load bookings.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
