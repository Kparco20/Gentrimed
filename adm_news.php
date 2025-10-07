<?php
$conn = new mysqli("localhost", "root", "", "gentrimed_db");

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $image = $_POST['image'];

    $sql = "INSERT INTO news (title, content, image) VALUES ('$title', '$content', '$image')";
    $conn->query($sql);
    echo "✅ News added!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage News</title>
</head>
<body>
    <h1>Add News</h1>
    <form method="POST">
        <input type="text" name="title" placeholder="News Title" required><br>
        <textarea name="content" placeholder="News Content" required></textarea><br>
        <input type="text" name="image" placeholder="Image URL"><br>
        <button type="submit" name="submit">Add News</button>
    </form>
</body>
</html>
