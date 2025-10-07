<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

include __DIR__ . "/../db.php";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO admins (username, password, created_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("ss", $username, $password);

    if ($stmt->execute()) {
        header("Location: ../admin.php?page=users&success=1");
    } else {
        echo "Error: " . $stmt->error;
    }
}
