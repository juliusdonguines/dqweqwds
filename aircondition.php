<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$type = 'Aircondition';
$stmt = $conn->prepare("
    SELECT 
        r.id, r.name, r.pax, r.images, r.is_available, r.price,
        COALESCE(AVG(rv.rating), 0) AS avg_rating,
        COUNT(rv.id) AS review_count
    FROM resources r
    LEFT JOIN bookings b ON b.resource_id = r.id
    LEFT JOIN reviews rv ON rv.booking_id = b.id
    WHERE r.type = ?
    GROUP BY r.id
");
$stmt->bind_param("s", $type);
$stmt->execute();
$result = $stmt->get_result();

function renderStars($rating) {
    $stars = '';
    for ($i = 1; $i <= 5; $i++) {
        $stars .= ($i <= round($rating)) ? '★' : '☆';
    }
    return "<span class='stars'>$stars</span>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Air Conditioned Rooms</title>
    <link rel="stylesheet" href="aircondition.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="home.php" class="nav-logo">🏡 Resort Booking</a>
            
            <ul class="nav-menu">
                <li><a href="cottage.php" class="nav-link">Cottages</a></li>
                <li><a href="room.php" class="nav-link">Rooms</a></li>
                <li><a href="table.php" class="nav-link">Tables</a></li>
                <li><a href="familyroom.php" class="nav-link">Family Rooms</a></li>
                <li><a href="aircondition.php" class="nav-link active">AC Rooms</a></li>
            </ul>
        </div>
    </nav>

    <div class="header">
        <h1>Air Conditioned Rooms</h1>
        <p>Cool and comfortable rooms with premium air conditioning</p>
    </div>

    <div class="container">
        <?php while ($row = $result->fetch_assoc()): ?>
            <?php
                $images = array_filter(explode(",", $row['images']));
                $imageCount = count($images);
                $avgRating = $row['avg_rating'];
                $reviewCount = $row['review_count'];
                $available = $row['is_available'];
                $price = $row['price'];
            ?>
            <div class="room-card <?php echo !$available ? 'unavailable' : ''; ?>">
                <div class="ac-badge">
                    ❄️ Air Conditioned
                </div>
                
                <div class="image-showcase">
                    <?php if (!empty($images)): ?>
                        <?php 
                            $gridClass = '';
                            if ($imageCount == 1) $gridClass = 'single-image';
                            elseif ($imageCount == 2) $gridClass = 'two-images';
                            elseif ($imageCount == 3) $gridClass = 'three-images';
                            else $gridClass = 'four-images';
                        ?>
                        <div class="image-grid <?php echo $gridClass; ?>">
                            <?php 
                                $displayImages = array_slice($images, 0, ($imageCount >= 4 ? 5 : $imageCount));
                                foreach ($displayImages as $img): 
                            ?>
                                <img src="uploads/<?php echo htmlspecialchars(trim($img)); ?>" 
                                     alt="<?php echo htmlspecialchars($row['name']); ?>" 
                                     class="grid-image">
                            <?php endforeach; ?>
                        </div>
                        
                        <?php if ($imageCount > 1): ?>
                            <div class="image-counter">
                                <?php echo $imageCount; ?> photo<?php echo $imageCount > 1 ? 's' : ''; ?>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="no-images">
                            <p>📷 No images available</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="card-content">
                    <h3 class="room-name"><?php echo htmlspecialchars($row['name']); ?></h3>
                    
                    <div class="room-details">
                        <div class="detail-item">
                            <div class="detail-label">Max Pax</div>
                            <div class="detail-value"><?php echo (int)$row['pax']; ?> people</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Price</div>
                            <div class="detail-value price-value">₱<?php echo number_format($price, 2); ?></div>
                        </div>
                    </div>

                    <div class="rating-section">
                        <?php echo renderStars($avgRating); ?>
                        <div class="rating-text">
                            <?php echo number_format($avgRating, 1); ?>/5.0 • <?php echo $reviewCount; ?> review<?php echo $reviewCount !== 1 ? 's' : ''; ?>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <?php if ($available): ?>
                            <a href="book.php?resource_id=<?php echo $row['id']; ?>" class="btn btn-book">Book Now</a>
                            <a href="reserve.php?resource_id=<?php echo $row['id']; ?>" class="btn btn-reserve">Reserve</a>
                        <?php else: ?>
                            <button class="btn disabled">Book Now</button>
                            <button class="btn disabled">Reserve</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>