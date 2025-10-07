<?php
session_start();

// Protect admin page
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - GenTri Medical Center</title>
<link rel="stylesheet" href="admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="admin-container">
    <!-- Sidebar -->
    <aside class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="admin.php?page=news" class="<?= ($_GET['page'] ?? '') === 'news' ? 'active' : '' ?>"><i class="fa fa-newspaper"></i> News</a></li>
            <li><a href="admin.php?page=contact" class="<?= ($_GET['page'] ?? '') === 'contact' ? 'active' : '' ?>"><i class="fa fa-phone"></i> Contact Us</a></li>
            <li><a href="admin.php?page=about" class="<?= ($_GET['page'] ?? '') === 'about' ? 'active' : '' ?>"><i class="fa fa-info-circle"></i> About Us</a></li>
            <li><a href="admin.php?page=users" class="<?= ($_GET['page'] ?? '') === 'users' ? 'active' : '' ?>"><i class="fa fa-user"></i> Accounts</a></li>
            <li><a href="logout.php" class="logout"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="content">
        <?php
        $page = $_GET['page'] ?? 'dashboard';

        switch ($page) {
            case 'news':
                include "modules/news.php";
                break;
            case 'contact':
                include "modules/contact.php";
                break;
            case 'about':
                include "modules/about.php";
                break;
            case 'users':
                include "modules/users.php";
                break;
            default:
                echo "<h1>Welcome, " . htmlspecialchars($_SESSION['admin']) . " 🎉</h1>";
                echo "<p>Use the sidebar to manage website content.</p>";
                break;
        }
        ?>
    </main>
</div>

</body>
</html>
