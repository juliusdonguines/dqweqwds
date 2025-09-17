<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$resource_id = $_GET['resource_id'] ?? null;

if (!$resource_id) {
    echo "Invalid request.";
    exit();
}

// Fetch resource info
$stmt = $conn->prepare("SELECT name, pax FROM resources WHERE id = ?");
$stmt->bind_param("i", $resource_id);
$stmt->execute();
$stmt->bind_result($name, $pax);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book <?php echo htmlspecialchars($name); ?></title>
    <link rel="stylesheet" href="book.css">
</head>
<body>

<div class="booking-container">
    <div class="booking-header">
        <h1>Book Your Experience</h1>
        <div class="resource-name"><?php echo htmlspecialchars($name); ?></div>
        <div class="capacity-badge">
            <span>👥</span>
            <span><?php echo (int)$pax; ?> pax capacity</span>
        </div>
    </div>

    <div class="form-content">
        <form action="book_process.php" method="POST" id="bookingForm">
            <input type="hidden" name="resource_id" value="<?php echo $resource_id; ?>">

            <div class="form-section">
                <div class="section-title">
                    <span class="section-icon">📅</span>
                    <span>Select Your Dates</span>
                </div>
                <div class="input-group">
                    <div class="input-field">
                        <label for="start_date">Check-in Date</label>
                        <input type="date" id="start_date" name="start_date" required>
                    </div>
                    <div class="input-field">
                        <label for="end_date">Check-out Date</label>
                        <input type="date" id="end_date" name="end_date" required>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="section-title">
                    <span class="section-icon">🕐</span>
                    <span>Select Your Time</span>
                </div>
                <div class="input-group">
                    <div class="input-field">
                        <label for="check_in">Check-in Time</label>
                        <input type="time" id="check_in" name="check_in" required>
                    </div>
                    <div class="input-field">
                        <label for="check_out">Check-out Time</label>
                        <input type="time" id="check_out" name="check_out" required>
                    </div>
                </div>
            </div>

            <div class="info-tip">
                <span class="info-tip-icon">💡</span>
                <strong>Booking Tip:</strong> Your reservation request will be reviewed by our team. You'll receive a confirmation once it's approved.
            </div>
        </form>
    </div>

    <div class="submit-section">
        <button type="submit" form="bookingForm" class="submit-btn" id="submitBtn">
            Confirm Booking
        </button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('bookingForm');
    const submitBtn = document.getElementById('submitBtn');
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const checkInInput = document.getElementById('check_in');
    const checkOutInput = document.getElementById('check_out');

    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    startDateInput.setAttribute('min', today);
    endDateInput.setAttribute('min', today);

    // Update end date minimum when start date changes
    startDateInput.addEventListener('change', function() {
        endDateInput.setAttribute('min', this.value);
        if (endDateInput.value && endDateInput.value < this.value) {
            endDateInput.value = this.value;
        }
    });

    // Form validation
    form.addEventListener('submit', function(e) {
        const startDate = new Date(startDateInput.value);
        const endDate = new Date(endDateInput.value);
        const checkInTime = checkInInput.value;
        const checkOutTime = checkOutInput.value;

        // Validate dates
        if (endDate < startDate) {
            e.preventDefault();
            alert('Check-out date cannot be earlier than check-in date.');
            return;
        }

        // Validate times if same date
        if (startDate.getTime() === endDate.getTime()) {
            if (checkOutTime <= checkInTime) {
                e.preventDefault();
                alert('Check-out time must be later than check-in time for same-day bookings.');
                return;
            }
        }

        // Show loading state
        submitBtn.disabled = true;
        submitBtn.classList.add('loading');
        submitBtn.innerHTML = 'Processing...';
    });

    // Add smooth focus transitions
    const inputs = document.querySelectorAll('input[type="date"], input[type="time"]');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });
});
</script>

</body>
</html>