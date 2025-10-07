<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Fetch admin by username
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Verify password
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin'] = $row['username'];
            
            // Redirect to admin dashboard
            header("Location: admin.php");
            exit();
        } else {
            echo "❌ Invalid password";
        }
    } else {
        echo "❌ No such user";
    }

    $stmt->close();
}
$conn->close();
?>
