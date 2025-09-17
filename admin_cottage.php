<?php 
session_start(); 
include 'db.php';  
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }  
$type = 'Cottage';
$stmt = $conn->prepare("SELECT id, name, pax, images, price FROM resources WHERE type = ?"); 
$stmt->bind_param("s", $type); 
$stmt->execute(); 
$result = $stmt->get_result(); 
?>  
<!DOCTYPE html> 
<html lang="en"> 
<head>     
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cottages - Bato Spring</title>     
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="admincottage.css" rel="stylesheet">
</head> 
<body>  
    <div class="header">
        <div class="header-left">
            <button class="hamburger"><i class="fas fa-bars"></i></button>
            <div class="header-title">Dashboard</div>
        </div>
        <div class="search-container">
            <input type="text" class="search-input" placeholder="Search">
            <i class="fas fa-search search-icon"></i>
        </div>
        <div class="header-right">
            <button class="icon-btn"><i class="far fa-envelope"></i></button>
            <button class="icon-btn"><i class="far fa-bell"></i></button>
            <div class="avatar"></div>
        </div>
    </div>

    <div class="container">
        <div class="sidebar">
            <div class="logo">
                <div class="logo-icon"><i class="fas fa-leaf"></i></div>
                <div class="logo-text">Bato Spring</div>
            </div>
            <div>
                <a href="admin_dashboard.php" class="nav-item">Resources</a>
                <a href="admin_rooms.php" class="nav-item">Rooms</a>
                <a href="admin_cottage.php" class="nav-item active">Cottages</a>
                <a href="admin_table.php" class="nav-item">Tables</a>
                <a href="calendar.php" class="nav-item">Calendar</a>
                <a href="admin_guest.php" class="nav-item">Guest</a>
                <a href="review.php" class="nav-item">Review</a>
            </div>
        </div>

        <div class="content">
            <h1 class="page-title">Cottages</h1>
            <div class="rooms-grid">
                <?php if ($result->num_rows > 0): 
                    $statusOptions = ['Available', 'Occupied', 'Reserved'];
                    $statusIndex = 0;
                    while ($row = $result->fetch_assoc()): 
                        $images = array_filter(explode(',', $row['images']));
                        $firstImage = !empty($images) ? trim($images[0]) : '';
                        $currentStatus = $statusOptions[$statusIndex++ % 3];
                ?>
                    <div class="room-card">
                        <div class="room-info">
                            <?php if (!empty($firstImage)): ?>
                                <img src="uploads/<?php echo htmlspecialchars($firstImage); ?>" class="room-image">
                            <?php else: ?>
                                <div class="placeholder"><i class="fas fa-image"></i></div>
                            <?php endif; ?>
                            <div class="status <?php echo strtolower($currentStatus); ?>"><?php echo $currentStatus; ?></div>
                        </div>
                        
                        <div class="room-view" id="view-<?php echo $row['id']; ?>">
                            <div class="room-name" id="name-<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?></div>
                            <div class="room-details">
                                <?php if (isset($row['price'])): ?>
                                <div class="detail" id="price-<?php echo $row['id']; ?>">₱<?php echo number_format((float)$row['price'], 2); ?></div>
                                <?php endif; ?>
                                <div class="detail" id="pax-<?php echo $row['id']; ?>"><?php echo (int)$row['pax']; ?> Pax</div>
                                <div class="detail"><?php echo count($images); ?> Images</div>
                            </div>
                            <button class="edit-btn" onclick="toggleEdit(<?php echo $row['id']; ?>)">Edit</button>
                        </div>

                        <div class="edit-form" id="edit-<?php echo $row['id']; ?>">
                            <form onsubmit="saveRoom(event, <?php echo $row['id']; ?>)">
                                <div class="form-group">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-input" id="name-input-<?php echo $row['id']; ?>" value="<?php echo htmlspecialchars($row['name']); ?>">
                                </div>
                                <?php if (isset($row['price'])): ?>
                                <div class="form-group">
                                    <label class="form-label">Price</label>
                                    <input type="number" class="form-input" id="price-input-<?php echo $row['id']; ?>" value="<?php echo (float)$row['price']; ?>">
                                </div>
                                <?php endif; ?>
                                <div class="form-group">
                                    <label class="form-label">Pax</label>
                                    <input type="number" class="form-input" id="pax-input-<?php echo $row['id']; ?>" value="<?php echo (int)$row['pax']; ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Images</label>
                                    <input type="file" multiple accept="image/*" onchange="handleFiles(<?php echo $row['id']; ?>, this)">
                                    <div class="current-images" id="images-<?php echo $row['id']; ?>">
                                        <?php foreach($images as $img): if(trim($img)): ?>
                                            <div class="img-preview">
                                                <img src="uploads/<?php echo htmlspecialchars(trim($img)); ?>">
                                                <button type="button" class="remove-img" onclick="removeImg(this)">×</button>
                                            </div>
                                        <?php endif; endforeach; ?>
                                    </div>
                                </div>
                                <div class="form-actions">
                                    <button type="submit" class="btn btn-save">Save</button>
                                    <button type="button" class="btn btn-cancel" onclick="cancelEdit(<?php echo $row['id']; ?>)">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function toggleEdit(id) {
            document.getElementById(`view-${id}`).style.display = 'none';
            document.getElementById(`edit-${id}`).classList.add('active');
        }
        function cancelEdit(id) {
            document.getElementById(`view-${id}`).style.display = 'block';
            document.getElementById(`edit-${id}`).classList.remove('active');
        }
        async function saveRoom(e, id) {
            e.preventDefault();
            await new Promise(r => setTimeout(r, 500));
            const name = document.getElementById(`name-input-${id}`).value;
            const pax = document.getElementById(`pax-input-${id}`).value;
            document.getElementById(`name-${id}`).textContent = name;
            document.getElementById(`pax-${id}`).textContent = `${pax} Pax`;
            
            // Only update price if the field exists
            const priceInput = document.getElementById(`price-input-${id}`);
            const priceDisplay = document.getElementById(`price-${id}`);
            if (priceInput && priceDisplay) {
                const price = priceInput.value;
                priceDisplay.textContent = `₱${parseFloat(price).toFixed(2)}`;
            }
            
            cancelEdit(id);
            alert('Updated successfully!');
        }
        function handleFiles(id, input) {
            const container = document.getElementById(`images-${id}`);
            Array.from(input.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = e => {
                    const div = document.createElement('div');
                    div.className = 'img-preview';
                    div.innerHTML = `<img src="${e.target.result}"><button type="button" class="remove-img" onclick="removeImg(this)">×</button>`;
                    container.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        }
        function removeImg(btn) { btn.closest('.img-preview').remove(); }
    </script>
</body> 
</html>