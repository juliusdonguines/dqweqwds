<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$stmt = $conn->prepare("SELECT id, full_name, gmail, username, age, birthdate, created_at FROM users WHERE username != 'admin' ORDER BY created_at DESC");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registered Guests</title>
    <link rel="stylesheet" type="text/css" href="admin_guest.css">
</head>
<body>

<div class="container">
    <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>
    <h2>Registered Guests</h2>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Gmail</th>
            <th>Username</th>
            <th>Age</th>
            <th>Birthdate</th>
            <th>Registered At</th>
        </tr>
        
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                <td><?php echo htmlspecialchars($row['gmail']); ?></td>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td><?php echo htmlspecialchars($row['age']); ?></td>
                <td><?php echo htmlspecialchars($row['birthdate']); ?></td>
                <td><?php echo htmlspecialchars($row['created_at']); ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>