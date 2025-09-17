<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Corrected SQL: use review and rating
$sql = "
    SELECT rv.id, rv.review, rv.rating, rv.created_at, u.username, r.name AS resource_name, r.type,
           b.start_date, b.end_date
    FROM reviews rv
    JOIN users u ON rv.user_id = u.id
    JOIN bookings b ON rv.booking_id = b.id
    JOIN resources r ON b.resource_id = r.id
    ORDER BY rv.created_at DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All User Reviews</title>
    <link rel="stylesheet" href="admin_review.css">
</head>
<body>

<div class="container">
    <h2>User Reviews</h2>
    
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="review-card">
                <h4>@<?php echo htmlspecialchars($row['username']); ?> reviewed <?php echo htmlspecialchars($row['resource_name']); ?> (<?php echo $row['type']; ?>)</h4>
                <div class="meta">
                    Stay: <?php echo $row['start_date']; ?> to <?php echo $row['end_date']; ?> |
                    Submitted: <?php echo date("F d, Y h:i A", strtotime($row['created_at'])); ?>
                </div>
                <div class="stars">
                    <?php
                        $rating = (int)$row['rating'];
                        echo str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
                    ?>
                </div>
                <p><?php echo $row['review'] ? htmlspecialchars($row['review']) : '<em>No comment provided.</em>'; ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="no-reviews">No reviews yet.</p>
    <?php endif; ?>
</div>

</body>
</html>