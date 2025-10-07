<?php
// modules/users.php
if (!isset($_SESSION)) {
    session_start();
}
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}
?>

<h1>Manage Accounts</h1>
<p>Here you can create new admin accounts and manage existing ones.</p>

<div class="module-box">
    <h2>Create New Account</h2>
    <form action="modules/users_add.php" method="POST">
        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit">Add Account</button>
    </form>
</div>

<div class="module-box">
    <h2>Existing Accounts</h2>
    <?php
    include "../db.php";
    $result = $conn->query("SELECT id, username, created_at FROM admins ORDER BY created_at DESC");

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Username</th><th>Created</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['username']) . "</td>";
            echo "<td>" . $row['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No accounts found.</p>";
    }
    ?>
</div>
