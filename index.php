<?php
require_once __DIR__ . '/config.php';
include 'partials/header.php';

?>

<main>
    <section class="hero" id="home">
        <div class="hero-overlay"></div>
        <div class="hero-content container">
            <h1>Villa Florence</h1>
            <p>Experience timeless comfort in the heart of the city.</p>
            <div class="hero-actions">
                <a href="booking.php" class="btn btn-primary">Book Now</a>
                <a href="rooms.php" class="btn btn-outline">View Rooms</a>
            </div>
        </div>
    </section>

    <section class="section" id="about">
        <div class="container two-col">
            <div>
                <h2>Welcome to Villa Florence</h2>
                <p>
                    Nestled in the vibrant city center, Villa Florence combines modern luxury
                    with warm hospitality. Whether you're traveling for business or leisure, our
                    elegantly designed rooms and personalized services ensure a memorable stay.
                </p>
                <p>
                    Enjoy gourmet dining, a relaxing spa, and panoramic city views—all just steps
                    away from the best shopping, culture, and nightlife.
                </p>
            </div>
            <div class="card-highlight">
                <h3>Why Guests Love Us</h3>
                <ul class="icon-list">
                    <li>✔ Prime central location</li>
                    <li>✔ Complimentary high-speed Wi‑Fi</li>
                    <li>✔ 24/7 concierge and room service</li>
                    <li>✔ Airport transfer on request</li>
                </ul>
            </div>
        </div>
    </section>


    <section class="section" id="amenities">
        <div class="container">
            <header class="section-header">
                <h2>Amenities &amp; Services</h2>
                <p>Thoughtfully curated facilities for a truly effortless stay.</p>
            </header>
            <div class="amenities-grid">
                <div class="amenity">
                    <h3>Spa &amp; Wellness</h3>
                    <p>Rejuvenate with signature treatments, sauna, and fully equipped gym.</p>
                </div>
                <div class="amenity">
                    <h3>Infinity Pool</h3>
                    <p>Unwind at our rooftop infinity pool overlooking the city skyline.</p>
                </div>
                <div class="amenity">
                    <h3>Fine Dining</h3>
                    <p>Enjoy world-class cuisine crafted by award-winning chefs.</p>
                </div>
                <div class="amenity">
                    <h3>Business Center</h3>
                    <p>Meeting rooms, high-speed internet, and full corporate support.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-alt" id="gallery">
        <div class="container">
            <header class="section-header">
                <h2>Gallery</h2>
                <p>A glimpse into the atmosphere and style of Villa Florence.</p>
            </header>
            <div class="gallery-grid">
                <div class="gallery-item gallery-1"></div>
                <div class="gallery-item gallery-2"></div>
                <div class="gallery-item gallery-3"></div>
                <div class="gallery-item gallery-4"></div>
                <div class="gallery-item gallery-5"></div>
                <div class="gallery-item gallery-6"></div>
            </div>
        </div>
    </section>

    <section class="section" id="contact">
        <div class="container two-col">
            <div>
                <h2>Visit Us</h2>
                <p>
                    Villa Florence<br>
                    123 New 150 Road<br>
                    Downtown, Rajkot 360005
                </p>
                <p>
                    Tel: +1 (555) 012-3456<br>
                    Email: villaflorence@gmail.com
                </p>
                <p>
                    Check-in: 2:00 PM &nbsp; | &nbsp; Check-out: 11:00 AM
                </p>
            </div>
            <div>
                <h3>Quick Booking</h3>
                <p>Send a quick request and our team will confirm your stay shortly.</p>
                <form action="booking.php" method="get" class="form-inline">
                    <div class="form-row">
                        <label for="arrival">Arrival</label>
                        <input type="date" id="arrival" name="arrival" required>
                    </div>
                    <div class="form-row">
                        <label for="departure">Departure</label>
                        <input type="date" id="departure" name="departure" required>
                    </div>
                    <div class="form-row">
                        <label for="guests">Guests</label>
                        <select id="guests" name="guests">
                            <option value="1">1</option>
                            <option value="2" selected>2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Check Availability</button>
                </form>
            </div>
        </div>
    </section>
</main>

<?php include 'partials/footer.php'; ?>


