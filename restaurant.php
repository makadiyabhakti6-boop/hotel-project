```php
<?php
require_once __DIR__ . '/config.php';
include 'partials/header.php';

/* GET CATEGORY FROM URL */
$category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;

/* LOAD CATEGORIES */
$categories = [];
$catQuery = $mysqli->query("SELECT * FROM categories WHERE parent_id IS NULL ORDER BY name ASC");

while($row = $catQuery->fetch_assoc()){
    $categories[] = $row;
}

/* LOAD MENU ITEMS */
$menuItems = [];

if($category_id > 0){
    $sql = "SELECT * FROM menu_items WHERE category_id = $category_id ORDER BY id ASC";
}else{
    $sql = "SELECT * FROM menu_items ORDER BY category_id ASC";
}

$result = $mysqli->query($sql);

while($row = $result->fetch_assoc()){
    $menuItems[] = $row;
}
?>

<main>

<section class="section" id="menu">
<div class="container">

<header class="section-header">
<h2>Restaurant Menu</h2>
<p>Select category to explore dishes</p>
</header>

<!-- CATEGORY FILTER -->

<div style="margin-bottom:30px;">

<a href="restaurant.php" style="margin-right:15px;">All</a>

<?php foreach($categories as $cat){ ?>

<a href="restaurant.php?category=<?php echo $cat['id']; ?>" style="margin-right:15px;">
<?php echo htmlspecialchars($cat['name']); ?>
</a>

<?php } ?>

</div>

<!-- MENU ITEMS -->

<div class="menu-grid">

<?php if(empty($menuItems)){ ?>

<p>No menu items available.</p>

<?php } else { ?>

<?php foreach($menuItems as $item){ ?>

<article class="menu-card">

<?php if(!empty($item['image'])){ ?>
<img src="images/<?php echo htmlspecialchars($item['image']); ?>" width="100%">
<?php } ?>

<h3><?php echo htmlspecialchars($item['name']); ?></h3>

<?php if(!empty($item['description'])){ ?>
<p class="menu-meta"><?php echo htmlspecialchars($item['description']); ?></p>
<?php } ?>

<p class="price">₹<?php echo htmlspecialchars($item['price']); ?></p>

</article>

<?php } ?>

<?php } ?>

</div>

</div>
</section>

</main>

<?php include 'partials/footer.php'; ?>
```
