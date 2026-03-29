<?php
// Simple helper to get the current file name for active nav state
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Villa Florence</title>
    <link rel="stylesheet" href="/hotel/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="/hotel/index.php" class="logo">
           
            <span class="logo-text">Villa Florence</span>
        </a>
        <nav class="nav">
            <button class="nav-toggle" aria-label="Toggle navigation">
                <span></span>
                <span></span>
            </button>
            <ul class="nav-links">
                <li><a href="/hotel/index.php#home" class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>">Home</a></li>
                <li><a href="/hotel/rooms.php" class="<?php echo $currentPage === 'rooms.php' ? 'active' : ''; ?>">Rooms</a></li>
                <li><a href="/hotel/index.php#amenities">Amenities</a></li>
                <li><a href="/hotel/restaurant.php" class="<?php echo $currentPage === 'restaurant.php' ? 'active' : ''; ?>">Restaurant</a></li>
                <li><a href="/hotel/index.php#gallery">Gallery</a></li>
                <li><a href="/hotel/index.php#contact">Contact</a></li>
                <li><a href="/hotel/booking.php" class="btn btn-small">Book Now</a></li>
            </ul>
        </nav>
    </div>
</header>


