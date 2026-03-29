<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/header.php';

$message = '';
$isError = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_item'])) {
    $id          = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category    = trim($_POST['category'] ?? '');
    $price       = (float)($_POST['price'] ?? 0);
    $isActive    = isset($_POST['is_active']) ? 1 : 0;

    if ($name === '') {
        $message = 'Dish name is required.';
        $isError = true;
    } else {
        if ($id > 0) {
            $stmt = $mysqli->prepare('
                UPDATE menu_items
                SET name = ?, description = ?, category = ?, price = ?, is_active = ?
                WHERE id = ?
            ');
            $stmt->bind_param(
                'sssdis',
                $name,
                $description,
                $category,
                $price,
                $isActive,
                $id
            );
        } else {
            $stmt = $mysqli->prepare('
                INSERT INTO menu_items (name, description, category, price, is_active)
                VALUES (?, ?, ?, ?, ?)
            ');
            $stmt->bind_param(
                'sssdi',
                $name,
                $description,
                $category,
                $price,
                $isActive
            );
        }

        if ($stmt && $stmt->execute()) {
            $message = $id > 0 ? 'Menu item updated successfully.' : 'Menu item added successfully.';
        } else {
            $message = 'Failed to save menu item.';
            $isError = true;
        }
        if ($stmt) {
            $stmt->close();
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    $stmt = $mysqli->prepare('DELETE FROM menu_items WHERE id = ?');
    $stmt->bind_param('i', $deleteId);
    if ($stmt && $stmt->execute()) {
        $message = 'Menu item deleted successfully.';
    } else {
        $message = 'Failed to delete menu item.';
        $isError = true;
    }
    if ($stmt) {
        $stmt->close();
    }
}

// Load for edit
$editItem = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    if ($stmt = $mysqli->prepare('SELECT * FROM menu_items WHERE id = ?')) {
        $stmt->bind_param('i', $editId);
        $stmt->execute();
        $res = $stmt->get_result();
        $editItem = $res->fetch_assoc() ?: null;
        $stmt->close();
    }
}

?>

<h1 class="admin-page-title">Food Menu</h1>
<p class="admin-page-subtitle">Manage restaurant dishes shown on the restaurant page.</p>

<?php if ($message): ?>
    <div class="alert <?php echo $isError ? 'alert-error' : 'alert-success'; ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<div class="admin-stat-grid">
    <div class="admin-card">
        <h2 style="margin-top:0;"><?php echo $editItem ? 'Edit Dish' : 'Add New Dish'; ?></h2>
        <form action="menu_items.php<?php echo $editItem ? '?edit=' . (int)$editItem['id'] : ''; ?>" method="post">
            <input type="hidden" name="id" value="<?php echo $editItem ? (int)$editItem['id'] : 0; ?>">
            <div class="form-row">
                <label for="dish_name">Name</label>
                <input type="text" id="dish_name" name="name" required
                       value="<?php echo htmlspecialchars($editItem['name'] ?? ''); ?>">
            </div>
            <div class="form-row">
                <label for="dish_description">Description</label>
                <textarea id="dish_description" name="description" rows="3"><?php
                    echo htmlspecialchars($editItem['description'] ?? '');
                ?></textarea>
            </div>
            <div class="form-grid">
                <div class="form-row">
                    <label for="dish_category">Category</label>
                    <input type="text" id="dish_category" name="category"
                           value="<?php echo htmlspecialchars($editItem['category'] ?? 'Signature'); ?>">
                </div>
                <div class="form-row">
                    <label for="dish_price">Price ()</label>
                    <input type="number" step="0.01" id="dish_price" name="price"
                           value="<?php echo htmlspecialchars($editItem['price'] ?? '0'); ?>">
                </div>
            </div>
            <div class="form-row">
                <label>
                    <input type="checkbox" name="is_active" <?php
                        $active = $editItem ? (int)$editItem['is_active'] : 1;
                        echo $active ? 'checked' : '';
                    ?>>
                    Active (show on site)
                </label>
            </div>
            <button type="submit" name="save_item" class="btn btn-primary">Save Dish</button>
        </form>
    </div>
</div>

<div class="admin-card">
    <h2 style="margin-top:0;">All Menu Items</h2>
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Active</th>
            <th>Created</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if ($result = $mysqli->query('SELECT * FROM menu_items ORDER BY category, id ASC')):
            if ($result->num_rows === 0): ?>
                <tr>
                    <td colspan="7">No menu items found.</td>
                </tr>
            <?php
            else:
                while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo (int)$row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['category']); ?></td>
                        <td><?php echo htmlspecialchars($row['price']); ?></td>
                        <td><?php echo ((int)$row['is_active']) ? 'Yes' : 'No'; ?></td>
                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                        <td>
                            <a href="menu_items.php?edit=<?php echo (int)$row['id']; ?>">Edit</a> |
                            <a href="menu_items.php?delete=<?php echo (int)$row['id']; ?>" onclick="return confirm('Are you sure you want to delete this menu item?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile;
            endif;
            $result->free();
        else: ?>
            <tr>
                <td colspan="7">Unable to load menu items.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>


