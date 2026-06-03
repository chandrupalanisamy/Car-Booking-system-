<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once 'db.php';

$success = '';
$error   = '';
$prefill = isset($_GET['car']) ? htmlspecialchars($_GET['car']) : '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $email    = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $phone    = trim(mysqli_real_escape_string($conn, $_POST['phone']));
    $car_name = trim(mysqli_real_escape_string($conn, $_POST['car_name']));
    $bdate    = trim(mysqli_real_escape_string($conn, $_POST['booking_date']));

    if (!$name || !$email || !$phone || !$car_name || !$bdate) {
        $error = 'Please fill in all fields.';
    } else {
        $uid = $_SESSION['user_id'];
        $sql = "INSERT INTO bookings (customer_id, customer_name, email, phone, car_name, booking_date) VALUES ($uid, '$name','$email','$phone','$car_name','$bdate')";
        if (mysqli_query($conn, $sql)) {
            $success = 'Your booking has been submitted successfully! We will contact you soon.';
        } else {
            $error = 'Something went wrong. Please try again.';
        }
    }
}

$cars_list = mysqli_query($conn, "SELECT car_name, brand FROM cars WHERE status='available' ORDER BY brand, car_name");

// Fetch user details for prefilling
$uid = $_SESSION['user_id'];
$u_res = mysqli_query($conn, "SELECT name, email, phone FROM users WHERE id=$uid");
$user_data = mysqli_fetch_assoc($u_res);
$pre_name = $user_data['name'];
$pre_email = $user_data['email'];
$pre_phone = $user_data['phone'];

include 'header.php';
?>

<div class="page-header">
    <div class="container">
        <h2><i class="bi bi-calendar-check-fill"></i> Book a Car</h2>
        <p class="mb-0">Fill the form below to book a test drive or reserve a vehicle.</p>
    </div>
</div>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="form-section">
                <h5 class="fw-bold mb-4"><i class="bi bi-pencil-fill text-danger"></i> Booking Form</h5>

                <?php if ($success): ?>
                    <div class="alert-success-custom"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert-error-custom"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="booking.php">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Full Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter your full name" value="<?php echo htmlspecialchars($pre_name); ?>" required readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email Address *</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter your email" value="<?php echo htmlspecialchars($pre_email); ?>" required readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Phone Number *</label>
                        <input type="text" name="phone" class="form-control" placeholder="Enter your phone number" value="<?php echo htmlspecialchars($pre_phone); ?>" required readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Select Car *</label>
                        <select name="car_name" class="form-select" required>
                            <option value="">-- Select a Car --</option>
                            <?php while ($c = mysqli_fetch_assoc($cars_list)): ?>
                                <option value="<?php echo $c['car_name']; ?>" <?php if ($prefill == $c['car_name']) echo 'selected'; ?>>
                                    <?php echo $c['brand'].' '.$c['car_name']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Preferred Booking Date *</label>
                        <input type="date" name="booking_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-check-circle"></i> Submit Booking
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-section">
                <h6 class="fw-bold"><i class="bi bi-info-circle text-danger"></i> Booking Info</h6>
                <hr>
                <p><i class="bi bi-geo-alt-fill text-danger"></i> <strong>Address:</strong><br>123 Car Street, City - 560001</p>
                <p><i class="bi bi-telephone-fill text-danger"></i> <strong>Phone:</strong><br>+91 98765 43210</p>
                <p><i class="bi bi-envelope-fill text-danger"></i> <strong>Email:</strong><br>info@drivezone.com</p>
                <p><i class="bi bi-clock-fill text-danger"></i> <strong>Working Hours:</strong><br>Mon-Sat: 9AM - 7PM</p>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
