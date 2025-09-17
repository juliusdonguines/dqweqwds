<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'], $_POST['checkin_id']) && $_POST['action'] === 'checkin') {
        $stmt = $conn->prepare("UPDATE bookings SET status = 'checked_in' WHERE id = ? AND status = 'accepted'");
        $stmt->bind_param("i", intval($_POST['checkin_id']));
        $stmt->execute();
    } elseif (isset($_POST['action'], $_POST['checkout_id']) && $_POST['action'] === 'checkout') {
        $stmt = $conn->prepare("UPDATE bookings SET status = 'checked_out' WHERE id = ? AND status IN ('accepted', 'checked_in')");
        $stmt->bind_param("i", intval($_POST['checkout_id']));
        $stmt->execute();
    } elseif (isset($_POST['delete_id'])) {
        $delete_id = intval($_POST['delete_id']);
        $resource_info = $conn->query("SELECT images FROM resources WHERE id = $delete_id")->fetch_assoc();
        if ($resource_info && !empty($resource_info['images'])) {
            foreach (explode(",", $resource_info['images']) as $image) {
                $image_path = 'uploads/' . trim($image);
                if (file_exists($image_path)) unlink($image_path);
            }
        }
        $conn->query("DELETE FROM resources WHERE id = $delete_id");
    } elseif (isset($_POST['toggle_id'])) {
        $resource_id = intval($_POST['toggle_id']);
        $new_status = intval($_POST['new_status']);
        $conn->query("UPDATE resources SET is_available = $new_status WHERE id = $resource_id");
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Get stats
$stats = $conn->query("
    SELECT 
        SUM(CASE WHEN type='Room' AND is_available=1 THEN 1 ELSE 0 END) as cottages,
        SUM(CASE WHEN type='Cottage' AND is_available=1 THEN 1 ELSE 0 END) as rooms,
        SUM(CASE WHEN type='Table' AND is_available=1 THEN 1 ELSE 0 END) as tables,
        SUM(CASE WHEN type='Family Room' AND is_available=1 THEN 1 ELSE 0 END) as camps
    FROM resources
")->fetch_assoc();

// Monthly data for chart
$monthly_data = [];
for($i = 1; $i <= 12; $i++) {
    $count = $conn->query("
        SELECT COUNT(*) as bookings 
        FROM bookings 
        WHERE MONTH(created_at) = $i AND YEAR(created_at) = YEAR(CURDATE())
    ")->fetch_assoc()['bookings'];
    $monthly_data[] = $count;
}

$resources = $conn->query("SELECT * FROM resources ORDER BY type, name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="admin_dashboard.css" rel="stylesheet">
</head>
<body>
    <div class="header">
        <h1>Dashboard</h1>
        <div class="search-container">
            
        </div>
        <div class="user-menu">
            <div style="font-size: 20px;">📧</div>
            <div style="font-size: 20px;">🔔</div>
            <div class="user-avatar">A</div>
        </div>
    </div>

    <div class="container">
        <div class="sidebar">
            <div class="logo">
                <img src="uploads/539691260_773641775023673_6559154206197380646_n.png" alt="Bato Spring Logo" class="logo-image" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <!-- Placeholder shown when image fails to load -->
                <div class="logo-image" style="display: none;">
                    Logo Image<br>Placeholder
                </div>
                <h2>Bato Spring Resort</h2>
                <p>Management System</p>
            </div>
            
            <a href="#" class="nav-item active">📊 Dashboard</a>
            <a href="admin_guest_bookings.php" class="nav-item">🏠 Resources</a>
            <a href="calendar.php" class="nav-item">📅 Calendar</a>
            <a href="admin_guest.php" class="nav-item">👤 Guest</a>
            <a href="admin_review.php" class="nav-item">⭐ Review</a>
            <a href="admin_all_rooms.php" class="nav-item">📋 All rooms</a>
            <a href="logout.php" class="nav-item"> LOG OUT</a>
            
            <div style="margin-top: 30px; padding: 0 20px;">
                <h4 style="color: #2e7d32; margin-bottom: 15px; font-size: 14px;">Manage Resources</h4>
                <a href="create.php" class="nav-item" style="margin: 2px 0; font-size: 13px;">+ Create New</a>
                <a href="admin_rooms.php" class="nav-item" style="margin: 2px 0; font-size: 13px;">🛏️ Rooms</a>
                <a href="admin_cottage.php" class="nav-item" style="margin: 2px 0; font-size: 13px;">🏡 Cottages</a>
                <a href="admin_table.php" class="nav-item" style="margin: 2px 0; font-size: 13px;">🪑 Tables</a>
                <a href="admin_aircondition.php" class="nav-item" style="margin: 2px 0; font-size: 13px;">❄️ Air Conditioned</a>
                <a href="admin_familyroom.php" class="nav-item" style="margin: 2px 0; font-size: 13px;">👨‍👩‍👧‍👦 Family Rooms</a>
            </div>
        </div>

        <div class="main-content">
            <div class="stats-grid">
                <div class="stat-card">
                    <span class="stat-icon">🏠</span>
                    <div class="stat-number"><?= $stats['cottages'] ?></div>
                    <div class="stat-label">Available</div>
                </div>
                <div class="stat-card">
                    <span class="stat-icon">🛏️</span>
                    <div class="stat-number"><?= $stats['rooms'] ?></div>
                    <div class="stat-label">Available</div>
                </div>
                <div class="stat-card">
                    <span class="stat-icon">🪑</span>
                    <div class="stat-number"><?= $stats['tables'] ?></div>
                    <div class="stat-label">Available</div>
                </div>
                <div class="stat-card">
                    <span class="stat-icon">🏕️</span>
                    <div class="stat-number"><?= $stats['camps'] ?></div>
                    <div class="stat-label">Available</div>
                </div>
            </div>

            <div class="dashboard-grid">
                <div class="calendar-card">
                    <div class="calendar-header">
                        <button class="calendar-nav" onclick="changeMonth(-1)">&lt;&lt;</button>
                        <div class="calendar-title" id="calendar-title">April 2025</div>
                        <button class="calendar-nav" onclick="changeMonth(1)">&gt;&gt;</button>
                    </div>
                    
                    <div class="calendar-grid" id="calendar-grid">
                        <div class="calendar-day-header">MON</div>
                        <div class="calendar-day-header">TUE</div>
                        <div class="calendar-day-header">WED</div>
                        <div class="calendar-day-header">THU</div>
                        <div class="calendar-day-header">FRI</div>
                        <div class="calendar-day-header">SAT</div>
                        <div class="calendar-day-header">SUN</div>
                        
                        <div class="calendar-day"></div>
                        <div class="calendar-day" onclick="selectDate(this)">1</div>
                        <div class="calendar-day" onclick="selectDate(this)">2</div>
                        <div class="calendar-day" onclick="selectDate(this)">3</div>
                        <div class="calendar-day" onclick="selectDate(this)">4</div>
                        <div class="calendar-day" onclick="selectDate(this)">5</div>
                        <div class="calendar-day" onclick="selectDate(this)">6</div>
                        <div class="calendar-day" onclick="selectDate(this)">7</div>
                        <div class="calendar-day" onclick="selectDate(this)">8</div>
                        <div class="calendar-day" onclick="selectDate(this)">9</div>
                        <div class="calendar-day" onclick="selectDate(this)">10</div>
                        <div class="calendar-day" onclick="selectDate(this)">11</div>
                        <div class="calendar-day" onclick="selectDate(this)">12</div>
                        <div class="calendar-day" onclick="selectDate(this)">13</div>
                        <div class="calendar-day" onclick="selectDate(this)">14</div>
                        <div class="calendar-day selected" onclick="selectDate(this)">15</div>
                        <div class="calendar-day" onclick="selectDate(this)">16</div>
                        <div class="calendar-day" onclick="selectDate(this)">17</div>
                        <div class="calendar-day" onclick="selectDate(this)">18</div>
                        <div class="calendar-day" onclick="selectDate(this)">19</div>
                        <div class="calendar-day" onclick="selectDate(this)">20</div>
                        <div class="calendar-day" onclick="selectDate(this)">21</div>
                        <div class="calendar-day" onclick="selectDate(this)">22</div>
                        <div class="calendar-day" onclick="selectDate(this)">23</div>
                        <div class="calendar-day" onclick="selectDate(this)">24</div>
                        <div class="calendar-day" onclick="selectDate(this)">25</div>
                        <div class="calendar-day" onclick="selectDate(this)">26</div>
                        <div class="calendar-day" onclick="selectDate(this)">27</div>
                        <div class="calendar-day" onclick="selectDate(this)">28</div>
                        <div class="calendar-day" onclick="selectDate(this)">29</div>
                        <div class="calendar-day" onclick="selectDate(this)">30</div>
                    </div>
                </div>

                <div class="chart-card">
                    <div class="chart-y-axis">
                        <div>5</div>
                        <div>10</div>
                        <div>20</div>
                        <div>30</div>
                        <div>40</div>
                        <div>50</div>
                        <div>60</div>
                        <div>70</div>
                        <div>80</div>
                        <div>90</div>
                        <div>100</div>
                    </div>
                    <div class="chart-container">
                        <?php foreach($monthly_data as $data): ?>
                        <div class="chart-bar" style="height: <?= max(10, ($data/max(1,max($monthly_data)))*280) ?>px;"></div>
                        <?php endforeach; ?>
                    </div>
                    <div class="chart-labels">
                        <div>Jan</div><div>Feb</div><div>Mar</div><div>Apr</div>
                        <div>May</div><div>Jun</div><div>Jul</div><div>Aug</div>
                        <div>Sep</div><div>Oct</div><div>Nov</div><div>Dec</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const today = new Date();
        let currentMonth = today.getMonth();
        let currentYear = today.getFullYear();
        const currentDay = today.getDate();
        
        const months = ['January', 'February', 'March', 'April', 'May', 'June', 
                       'July', 'August', 'September', 'October', 'November', 'December'];
        
        function changeMonth(direction) {
            currentMonth += direction;
            
            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            } else if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }
            
            updateCalendar();
        }
        
        function updateCalendar() {
            document.getElementById('calendar-title').textContent = months[currentMonth] + ' ' + currentYear;
            
            // Generate calendar days for the new month
            const firstDay = new Date(currentYear, currentMonth, 1).getDay();
            const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
            
            const calendarGrid = document.getElementById('calendar-grid');
            
            // Clear existing days (keep headers)
            const headers = calendarGrid.querySelectorAll('.calendar-day-header');
            calendarGrid.innerHTML = '';
            headers.forEach(header => calendarGrid.appendChild(header));
            
            // Add empty cells for days before first day of month
            const startDay = firstDay === 0 ? 6 : firstDay - 1; // Convert Sunday=0 to Monday=0
            for (let i = 0; i < startDay; i++) {
                const emptyDay = document.createElement('div');
                emptyDay.className = 'calendar-day';
                calendarGrid.appendChild(emptyDay);
            }
            
            // Add days of month
            for (let day = 1; day <= daysInMonth; day++) {
                const dayElement = document.createElement('div');
                dayElement.className = 'calendar-day';
                dayElement.textContent = day;
                dayElement.onclick = function() { selectDate(this); };
                
                // Highlight today's date if we're viewing current month/year
                if (day === currentDay && 
                    currentMonth === today.getMonth() && 
                    currentYear === today.getFullYear()) {
                    dayElement.classList.add('selected');
                }
                
                calendarGrid.appendChild(dayElement);
            }
        }
        
        // Initialize calendar with current date
        window.onload = function() {
            updateCalendar();
        }
        
        function selectDate(element) {
            // Remove selected class from all days
            document.querySelectorAll('.calendar-day').forEach(day => {
                day.classList.remove('selected');
            });
            
            // Add selected class to clicked day
            if (element.textContent) {
                element.classList.add('selected');
            }
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>