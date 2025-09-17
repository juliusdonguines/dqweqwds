<?php 
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Sample data - replace with actual database query
$resources = [
    [
        'id' => 1,
        'type' => 'Room',
        'name' => 'Deluxe Room 101',
        'pax' => 4,
        'price' => 2500.00,
        'image' => 'https://via.placeholder.com/300x200/2e7d32/ffffff?text=Room+101',
        'status' => 'Available'
    ],
    [
        'id' => 2,
        'type' => 'Cottage',
        'name' => 'Cottage A',
        'pax' => 8,
        'price' => 3500.00,
        'image' => 'https://via.placeholder.com/300x200/2e7d32/ffffff?text=Cottage+A',
        'status' => 'Available'
    ],
    [
        'id' => 3,
        'type' => 'Table',
        'name' => 'Garden Table 5',
        'pax' => 6,
        'price' => 800.00,
        'image' => 'https://via.placeholder.com/300x200/2e7d32/ffffff?text=Table+5',
        'status' => 'Occupied'
    ],
    [
        'id' => 4,
        'type' => 'Family Room',
        'name' => 'Family Suite B',
        'pax' => 10,
        'price' => 4500.00,
        'image' => 'https://via.placeholder.com/300x200/2e7d32/ffffff?text=Family+Suite+B',
        'status' => 'Available'
    ],
    [
        'id' => 5,
        'type' => 'Aircondition',
        'name' => 'AC Room 205',
        'pax' => 2,
        'price' => 3200.00,
        'image' => 'https://via.placeholder.com/300x200/2e7d32/ffffff?text=AC+Room+205',
        'status' => 'Maintenance'
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Resources</title>
    <link rel="stylesheet" href="adminallrooms.css">
</head>
<body>
    <div class="header-section">
        <div class="header-content">
            <h1>Resource Management</h1>
            <p>Manage all your bookable resources in one place</p>
        </div>
        <div class="header-actions">
            <a href="admin_dashboard.php" class="btn btn-home">🏠 Home</a>
            <a href="create_resource.php" class="btn btn-create">➕ Add New Resource</a>
        </div>
    </div>

    <div class="filter-section">
        <div class="filter-grid">
            <div class="filter-group">
                <label for="filter-type">Filter by Type</label>
                <select id="filter-type">
                    <option value="">All Types</option>
                    <option value="Room">Room</option>
                    <option value="Cottage">Cottage</option>
                    <option value="Table">Table</option>
                    <option value="Family Room">Family Room</option>
                    <option value="Aircondition">Aircondition</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="filter-status">Filter by Status</label>
                <select id="filter-status">
                    <option value="">All Status</option>
                    <option value="Available">Available</option>
                    <option value="Occupied">Occupied</option>
                    <option value="Maintenance">Maintenance</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="search-name">Search by Name</label>
                <input type="text" id="search-name" placeholder="Search resources...">
            </div>
        </div>
    </div>

    <div class="resources-grid">
        <?php foreach ($resources as $resource): ?>
        <div class="resource-card" data-type="<?= $resource['type'] ?>" data-status="<?= $resource['status'] ?>">
            <img src="<?= $resource['image'] ?>" alt="<?= $resource['name'] ?>" class="resource-image">
            <div class="resource-content">
                <div class="resource-header">
                    <span class="resource-type"><?= $resource['type'] ?></span>
                    <span class="status-badge status-<?= strtolower($resource['status']) ?>"><?= $resource['status'] ?></span>
                </div>
                
                <h3 class="resource-name"><?= $resource['name'] ?></h3>
                
                <div class="resource-details">
                    <div class="detail-item">
                        <span class="detail-value"><?= $resource['pax'] ?></span>
                        <span class="detail-label">Max Guests</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-value">₱<?= number_format($resource['price'], 2) ?></span>
                        <span class="detail-label">Price</span>
                    </div>
                </div>
                
                <div class="resource-actions">
                    <a href="edit_resource.php?id=<?= $resource['id'] ?>" class="btn-small btn-edit">Edit</a>
                    <a href="delete_resource.php?id=<?= $resource['id'] ?>" class="btn-small btn-delete" onclick="return confirm('Are you sure you want to delete this resource?')">Delete</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <script>
        // Simple filtering functionality
        const typeFilter = document.getElementById('filter-type');
        const statusFilter = document.getElementById('filter-status');
        const searchInput = document.getElementById('search-name');
        const cards = document.querySelectorAll('.resource-card');

        function filterResources() {
            const typeValue = typeFilter.value.toLowerCase();
            const statusValue = statusFilter.value.toLowerCase();
            const searchValue = searchInput.value.toLowerCase();

            cards.forEach(card => {
                const cardType = card.dataset.type.toLowerCase();
                const cardStatus = card.dataset.status.toLowerCase();
                const cardName = card.querySelector('.resource-name').textContent.toLowerCase();

                const typeMatch = !typeValue || cardType === typeValue;
                const statusMatch = !statusValue || cardStatus === statusValue;
                const nameMatch = !searchValue || cardName.includes(searchValue);

                if (typeMatch && statusMatch && nameMatch) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        typeFilter.addEventListener('change', filterResources);
        statusFilter.addEventListener('change', filterResources);
        searchInput.addEventListener('input', filterResources);
    </script>
</body>
</html>