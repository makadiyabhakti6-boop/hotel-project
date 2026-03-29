<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/header.php';

// ensure the rooms table has the image_url column (upgrade, safe to run repeatedly)
$mysqli->query("ALTER TABLE rooms ADD COLUMN IF NOT EXISTS image_url VARCHAR(255) DEFAULT NULL");

$message = '';
$isError = false;

// Handle delete request
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    if ($delId > 0) {
        if ($stmt = $mysqli->prepare('DELETE FROM rooms WHERE id = ?')) {
            $stmt->bind_param('i', $delId);
            if ($stmt->execute()) {
                $message = 'Room deleted successfully.';
            } else {
                $message = 'Failed to delete room.';
                $isError = true;
            }
            $stmt->close();
        } else {
            $message = 'Unable to process delete request.';
            $isError = true;
        }
    }
}

// Handle create/update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_room'])) {
    $id          = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = (float)($_POST['price_per_night'] ?? 0);
    $size        = $_POST['size_sqm'] !== '' ? (int)$_POST['size_sqm'] : null;
    $capacity    = (int)($_POST['capacity'] ?? 2);
    $imageKey    = trim($_POST['image_key'] ?? '1');
    $imageUrl    = trim($_POST['image_url'] ?? '');

    if ($name === '') {
        $message = 'Room name is required.';
        $isError = true;
    } else {
        if ($id > 0) {
            $stmt = $mysqli->prepare('
                UPDATE rooms
                SET name = ?, description = ?, price_per_night = ?, size_sqm = ?, capacity = ?, image_key = ?, image_url = ?
                WHERE id = ?
            ');
            $stmt->bind_param(
                'ssdiisss',
                $name,
                $description,
                $price,
                $size,
                $capacity,
                $imageKey,
                $imageUrl,
                $id
            );
            if ($stmt->execute()) {
                $message = 'Room updated successfully.';
            } else {
                $message = 'Failed to update room.';
                $isError = true;
            }
            $stmt->close();
        } else {
            $stmt = $mysqli->prepare('
                INSERT INTO rooms (name, description, price_per_night, size_sqm, capacity, image_key, image_url)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ');
            $stmt->bind_param(
                'ssdiiss',
                $name,
                $description,
                $price,
                $size,
                $capacity,
                $imageKey,
                $imageUrl
            );
            if ($stmt->execute()) {
                $message = 'Room added successfully.';
            } else {
                $message = 'Failed to add room.';
                $isError = true;
            }
            $stmt->close();
        }
    }
}

// Load room for editing if requested
$editRoom = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    if ($result = $mysqli->prepare('SELECT * FROM rooms WHERE id = ?')) {
        $result->bind_param('i', $editId);
        $result->execute();
        $roomRes = $result->get_result();
        $editRoom = $roomRes->fetch_assoc() ?: null;
        $result->close();
    }
}

?>

<h1 class="admin-page-title">Rooms</h1>
<p class="admin-page-subtitle">Manage room types shown on the public website.</p>

<?php if ($message): ?>
    <div class="alert <?php echo $isError ? 'alert-error' : 'alert-success'; ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<div class="admin-stat-grid">
    <div class="admin-card">
        <h2 style="margin-top:0;"><?php echo $editRoom ? 'Edit Room' : 'Add New Room'; ?></h2>
        <form action="rooms.php<?php echo $editRoom ? '?edit=' . (int)$editRoom['id'] : ''; ?>" method="post">
            <input type="hidden" name="id" value="<?php echo $editRoom ? (int)$editRoom['id'] : 0; ?>">
            <div class="form-row">
                <label for="room_name">Name</label>
                <input type="text" id="room_name" name="name" required
                       value="<?php echo htmlspecialchars($editRoom['name'] ?? ''); ?>">
            </div>
            <div class="form-row">
                <label for="room_description">Description</label>
                <textarea id="room_description" name="description" rows="3"><?php
                    echo htmlspecialchars($editRoom['description'] ?? '');
                ?></textarea>
            </div>
            <div class="form-grid">
                <div class="form-row">
                    <label for="price_per_night">Price per Night ()</label>
                    <input type="number" step="0.01" id="price_per_night" name="price_per_night"
                           value="<?php echo htmlspecialchars($editRoom['price_per_night'] ?? '0'); ?>">
                </div>
                <div class="form-row">
                    <label for="size_sqm">Size (m²)</label>
                    <input type="number" id="size_sqm" name="size_sqm"
                           value="<?php echo htmlspecialchars($editRoom['size_sqm'] ?? ''); ?>">
                </div>
            </div>
            <div class="form-grid">
                <div class="form-row">
                    <label for="capacity">Capacity (guests)</label>
                    <input type="number" id="capacity" name="capacity"
                           value="<?php echo htmlspecialchars($editRoom['capacity'] ?? '2'); ?>">
                </div>
                <div class="form-row">
                    <label for="image_key">Image Style (1, 2, or 3)</label>
                    <input type="text" id="image_key" name="image_key"
                           value="<?php echo htmlspecialchars($editRoom['image_key'] ?? '1'); ?>">
                </div>
                <div class="form-row">
                    <label for="image_url">Image URL / Path</label>
                    <input type="text" id="image_url" name="image_url"
                           placeholder="https://example.com/photo.jpg or assets/images/..."
                           value="<?php echo htmlspecialchars($editRoom['image_url'] ?? ''); ?>">
                </div>
                <?php if (!empty($editRoom['image_url'])): ?>
                    <div class="form-row">
                        <label>Current Image</label>
                        <img src="<?php echo htmlspecialchars($editRoom['image_url']); ?>" 
                             alt="Room image preview" style="max-width:200px; display:block;" />
                    </div>
                <?php endif; ?>
            </div>
            <button type="submit" name="save_room" class="btn btn-primary">Save Room</button>
        </form>
    </div>
</div>

<div class="admin-card">
    <h2 style="margin-top:0;">All Rooms</h2>
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price/Night</th>
            <th>Size</th>
            <th>Capacity</th>
            <th>Image Key</th>
            <th>Image URL</th>
            <th>Created</th>
            <th>Actions</th>
            <th>Delete</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if ($result = $mysqli->query('SELECT * FROM rooms ORDER BY id ASC')):
            if ($result->num_rows === 0): ?>
                <tr>
                    <td colspan="8">No rooms defined yet.</td>
                </tr>
            <?php
            else:
                while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo (int)$row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['price_per_night']); ?></td>
                        <td><?php echo htmlspecialchars($row['size_sqm']); ?> m²</td>
                        <td><?php echo htmlspecialchars($row['capacity']); ?></td>
                        <td><?php echo htmlspecialchars($row['image_key']); ?></td>
                        <td><?php echo htmlspecialchars($row['image_url']); ?></td>
                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                        <td><a href="rooms.php?edit=<?php echo (int)$row['id']; ?>">Edit</a></td>
                        <td><a href="rooms.php?delete=<?php echo (int)$row['id']; ?>" onclick="return confirm('Are you sure you want to delete this room?');" class="link-danger">Delete</a></td>
                    </tr>
                <?php endwhile;
            endif;
            $result->free();
        else: ?>
            <tr>
                <td colspan="8">Unable to load rooms.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>


