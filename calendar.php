<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// BOOKING DATA - Only show accepted bookings
$sql = "SELECT 
            b.*, r.name AS resource_name, r.type, u.username 
        FROM 
            bookings b
        JOIN 
            resources r ON b.resource_id = r.id
        JOIN 
            users u ON b.user_id = u.id
        WHERE 
            b.status = 'accepted'
        ORDER BY 
            b.start_date ASC";
$result = $conn->query($sql);

$bookings_by_date = [];
while ($row = $result->fetch_assoc()) {
    $period = new DatePeriod(
        new DateTime($row['start_date']),
        new DateInterval('P1D'),
        (new DateTime($row['end_date']))->modify('+1 day')
    );
    foreach ($period as $date) {
        $day = $date->format('Y-m-d');
        $bookings_by_date[$day][] = ['type' => 'booking', 'data' => $row];
    }
}

// RESERVATION DATA - Only show accepted reservations
$sql2 = "SELECT 
            res.*, r.name AS resource_name, r.type, u.username 
        FROM 
            reservations res
        JOIN 
            resources r ON res.resource_id = r.id
        JOIN 
            users u ON res.user_id = u.id
        WHERE 
            res.status = 'accepted'
        ORDER BY 
            res.reserve_start ASC";
$result2 = $conn->query($sql2);

while ($row = $result2->fetch_assoc()) {
    $start = new DateTime($row['reserve_start']);
    $end = new DateTime($row['reserve_end']);
    $period = new DatePeriod($start, new DateInterval('P1D'), $end->modify('+1 day'));
    foreach ($period as $date) {
        $day = $date->format('Y-m-d');
        $bookings_by_date[$day][] = ['type' => 'reservation', 'data' => $row];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Booking Calendar - Bato Spring</title>
    <link rel="stylesheet" href="calendar.css">
</head>
<body id="mainBody">
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <div class="nav-logo-icon">🌿</div>
                <span class="nav-logo-text">Bato Spring</span>
            </div>
          
            <div class="nav-user">
            </div>
        </div>
    </nav>

    <!-- Background Change Button -->
    <button class="bg-change-btn" onclick="toggleBg()">🎨</button>
    <div class="bg-options" id="bgOptions">
        <div class="bg-option bg1" onclick="changeBg(1)"></div>
        <div class="bg-option bg2" onclick="changeBg(2)"></div>
        <div class="bg-option bg3" onclick="changeBg(3)"></div>
        <div class="bg-option bg4" onclick="changeBg(4)"></div>
    </div>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <div class="logo-icon"></div>
                <h2 class="logo-text">Bato Spring</h2>
                <p class="logo-subtext">Resort Management</p>
            </div>

            <ul class="nav-menu-sidebar">
                <li class="nav-item">
                    <a href="admin_dashboard.php" class="nav-link">Resources</a>
                </li>
                <li class="nav-item">
                    <a href="admin_calendar.php" class="nav-link active">Calendar</a>
                </li>
                <li class="nav-item">
                    <a href="admin_review.php" class="nav-link">Review</a>
                </li>
                <li class="nav-item">
                    <a href="admin_tasks.php" class="nav-link">Tasks</a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header-bar">
                <h1 class="header-title">Dashboard</h1>
                <div class="user-info">
                    <div class="notification-icon">✉</div>
                    <div class="notification-icon">🔔</div>
                    <div class="user-avatar">A</div>
                </div>
            </div>

            <div class="calendar-section">
                <div class="calendar-header">
                    <h2 class="schedule-title">Schedule</h2>
                    <div class="month-nav">
                        <?php
                        $currentMonth = $_GET['month'] ?? date('Y-m');
                        $timestamp = strtotime($currentMonth . "-01");
                        $prev = date("Y-m", strtotime("-1 month", $timestamp));
                        $next = date("Y-m", strtotime("+1 month", $timestamp));
                        ?>
                        <a href="?month=<?php echo $prev; ?>" class="nav-btn"><<</a>
                        <span class="current-month"><?php echo date("F Y", $timestamp); ?></span>
                        <a href="?month=<?php echo $next; ?>" class="nav-btn">>></a>
                    </div>
                </div>

                <div class="month-display">
                    <div class="month-year"><?php echo strtoupper(date("F", $timestamp)); ?></div>
                </div>

                <div class="calendar-container">
                    <!-- Left Side - Mini Calendar and Legend -->
                    <div class="calendar-left">
                        <div class="mini-calendar">
                            <div class="mini-calendar-header">
                                <div class="mini-day-header">MON</div>
                                <div class="mini-day-header">TUE</div>
                                <div class="mini-day-header">WED</div>
                                <div class="mini-day-header">THU</div>
                                <div class="mini-day-header">FRI</div>
                                <div class="mini-day-header">SAT</div>
                                <div class="mini-day-header">SUN</div>
                            </div>
                            <div class="mini-calendar-grid">
                                <?php
                                $first_day = date('N', $timestamp);
                                $days_in_month = date('t', $timestamp);
                                $month_year = date('Y-m', $timestamp);
                                $today = date('Y-m-d');

                                // Empty cells for days before the first day
                                for ($i = 1; $i < $first_day; $i++) {
                                    echo "<div class='mini-day'></div>";
                                }

                                // Days of the month
                                for ($day = 1; $day <= $days_in_month; $day++) {
                                    $date_key = $month_year . '-' . str_pad($day, 2, '0', STR_PAD_LEFT);
                                    $isToday = ($date_key === $today) ? ' today' : '';
                                    echo "<div class='mini-day$isToday'>$day</div>";
                                }
                                ?>
                            </div>
                        </div>

                        <div class="legend">
                            <div class="legend-title">Category</div>
                            <div class="legend-item">
                                <div class="legend-dot available"></div>
                                <span>Available</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-dot occupied"></div>
                                <span>Occupied</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-dot full"></div>
                                <span>Full</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Side - Main Calendar -->
                    <div class="main-calendar">
                        <div class="calendar-days-header">
                            <div class="day-header">SUN</div>
                            <div class="day-header">MON</div>
                            <div class="day-header">TUE</div>
                            <div class="day-header">WED</div>
                            <div class="day-header">THU</div>
                            <div class="day-header">FRI</div>
                            <div class="day-header">SAT</div>
                        </div>

                        <div class="calendar-grid">
                            <?php
                            $first_day_of_week = date('w', $timestamp); // 0 (Sun) to 6 (Sat)
                            $today = date('Y-m-d');
                            
                            // Empty cells for days before the first day of the month
                            for ($i = 0; $i < $first_day_of_week; $i++) {
                                echo "<div class='calendar-day'></div>";
                            }

                            // Days of the month
                            for ($day = 1; $day <= $days_in_month; $day++) {
                                $date_key = $month_year . '-' . str_pad($day, 2, '0', STR_PAD_LEFT);
                                $entries = $bookings_by_date[$date_key] ?? [];
                                
                                // Determine day status based on bookings
                                $dayClass = 'calendar-day';
                                $statusText = '';
                                
                                // Check if it's today first
                                if ($date_key === $today) {
                                    $dayClass .= ' day-today';
                                } elseif (!empty($entries)) {
                                    $bookingCount = 0;
                                    $reservationCount = 0;
                                    
                                    foreach ($entries as $entry) {
                                        if ($entry['type'] === 'booking') {
                                            $bookingCount++;
                                        } else {
                                            $reservationCount++;
                                        }
                                    }
                                    
                                    $totalCount = $bookingCount + $reservationCount;
                                    
                                    if ($totalCount >= 5) {
                                        $dayClass .= ' day-occupied';
                                        $statusText = $totalCount;
                                    } elseif ($totalCount >= 3) {
                                        $dayClass .= ' day-full';
                                        $statusText = $totalCount;
                                    } else {
                                        $dayClass .= ' day-available';
                                        $statusText = $totalCount;
                                    }
                                } else {
                                    $dayClass .= ' day-available';
                                }

                                // Show booking count for today as well
                                if ($date_key === $today && !empty($entries)) {
                                    $statusText = count($entries);
                                }

                                echo "<div class='$dayClass'>";
                                echo "<div class='day-number'>$day</div>";
                                if ($statusText) {
                                    echo "<div class='booking-indicator'>$statusText</div>";
                                }
                                echo "</div>";
                            }

                            // Fill remaining cells
                            $total_cells = $first_day_of_week + $days_in_month;
                            $remaining_cells = 42 - $total_cells; // 6 rows × 7 days = 42 cells
                            for ($i = 0; $i < $remaining_cells; $i++) {
                                echo "<div class='calendar-day'></div>";
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleBg() {
            const bgOptions = document.getElementById('bgOptions');
            bgOptions.style.display = bgOptions.style.display === 'block' ? 'none' : 'block';
        }

        function changeBg(type) {
            const body = document.getElementById('mainBody');
            
            switch(type) {
                case 1:
                    body.style.background = 'linear-gradient(135deg, #1e3c72 0%, #2a5298 100%)';
                    break;
                case 2:
                    body.style.background = 'linear-gradient(135deg, #2e8b57 0%, #3cb371 100%)';
                    break;
                case 3:
                    body.style.background = 'linear-gradient(135deg, #ff7f50 0%, #ff6347 100%)';
                    break;
                case 4:
                    body.style.background = 'linear-gradient(135deg, #8e44ad 0%, #9b59b6 100%)';
                    break;
            }
            
            body.style.backgroundAttachment = 'fixed';
            document.getElementById('bgOptions').style.display = 'none';
        }

        // Close background options when clicking outside
        document.addEventListener('click', function(event) {
            const bgOptions = document.getElementById('bgOptions');
            const bgButton = document.querySelector('.bg-change-btn');
            
            if (!bgOptions.contains(event.target) && !bgButton.contains(event.target)) {
                bgOptions.style.display = 'none';
            }
        });
    </script>
</body>
</html>