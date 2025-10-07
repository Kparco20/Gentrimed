<?php
$conn = new mysqli("localhost", "gentrimed.it", "p@ssw0rd1", "gentrimed_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GenTri Medical Center and Hospital Inc.</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="header.css">
<link rel="stylesheet" href="footer.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<!-- Placeholder for header -->
<div id="header-container"></div>

<!-- Load header -->
<script src="header.js"></script>


<main>
    <section class="hero">
        <h1>Welcome to GenTri Medical Center</h1>
        <p>Your trusted healthcare partner in General Trias, Cavite.</p>
        <a href="#contact">Contact Us</a>
    </section>
</main>

<!-- News Image Slider -->
<section id="news-section">
    <div class="latest-news">
        <h3>Latest News</h3>
        <div class="news-slider">
            <?php
            // Get the latest 3 news for slider
            $latestNews = $conn->query("SELECT * FROM news ORDER BY created_at DESC LIMIT 3");
            $first = true;
            while ($row = $latestNews->fetch_assoc()) {
                echo '<div class="slide ' . ($first ? 'active' : '') . '">';
                echo '<img src="' . htmlspecialchars($row['image']) . '" alt="News">';
                echo '<div class="caption">';
                echo '<h3>' . htmlspecialchars($row['title']) . '</h3>';
                echo '<p>' . date("F j, Y", strtotime($row['created_at'])) . '</p>';
                echo '</div>';
                echo '</div>';
                $first = false;
            }
            ?>
        </div>
    </div>

    <div class="other-news">
        <h3>Other News</h3>
        <div id="other-news-container">
            <!-- Other news will load here via AJAX (otherNews.js) -->
        </div>
    </div>
</section>

<section id="services">
    <h2>Our Services</h2>
    <div class="features">
        <div class="feature"><h3>Emergency Care</h3><p>24/7 emergency services with advanced facilities.</p></div>
        <div class="feature"><h3>Diagnostics</h3><p>State-of-the-art imaging and laboratory services.</p></div>
        <div class="feature"><h3>Surgery</h3><p>Modern operating rooms with expert surgeons.</p></div>
        <div class="feature"><h3>Maternity</h3><p>Compassionate care for mothers and newborns.</p></div>
    </div>
</section>

<section id="updates">
    <h2>Latest Updates</h2>
    <div class="updates">
        <div class="update">
            <img src="https://source.unsplash.com/400x300/?hospital,event" alt="">
            <p>We’ve opened a new diagnostics wing to better serve you.</p>
        </div>
        <div class="update">
            <img src="https://source.unsplash.com/400x300/?doctor,meeting" alt="">
            <p>Join our upcoming free medical mission next month.</p>
        </div>
    </div>
</section>

<script src="footer.js"></script>
<script src="slider.js"></script>
<script src="otherNews.js"></script>


</body>
</html>
