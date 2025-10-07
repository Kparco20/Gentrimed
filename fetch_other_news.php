<?php
// fetch_other_news.php
include "db.php";

// Skip the latest 1 (used in slider), show the rest
$sql = "SELECT * FROM news ORDER BY date DESC LIMIT 1, 5";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<div class="news-item">';
        echo '<img src="' . htmlspecialchars($row["image"]) . '" alt="">';
        echo '<div>';
        echo '<h4>' . htmlspecialchars($row["title"]) . '</h4>';
        echo '<p>' . htmlspecialchars($row["content"]) . '</p>';
        echo '</div>';
        echo '</div>';
    }
} else {
    echo "<p>No other news available.</p>";
}
$conn->close();
?>
