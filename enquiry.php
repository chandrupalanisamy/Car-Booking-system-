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
    $name    = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $email   = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $message = trim(mysqli_real_escape_string($conn, $_POST['message']));
    $car_int = trim(mysqli_real_escape_string($conn, $_POST['interested_car']));

    if (!$name || !$email || !$message) {
        $error = 'Please fill in all required fields.';
    } else {
        $uid = $_SESSION['user_id'];
        $sql = "INSERT INTO enquiries (customer_id, customer_name, email, message, interested_car) VALUES ($uid, '$name','$email','$message','$car_int')";
        if (mysqli_query($conn, $sql)) {
            $success = 'Your enquiry has been submitted! We will get back to you soon.';
        } else {
            $error = 'Something went wrong. Please try again.';
        }
    }
}

$cars_list = mysqli_query($conn, "SELECT car_name, brand FROM cars ORDER BY brand, car_name");

// Fetch user details for prefilling
$uid = $_SESSION['user_id'];
$u_res = mysqli_query($conn, "SELECT name, email FROM users WHERE id=$uid");
$user_data = mysqli_fetch_assoc($u_res);
$pre_name = $user_data['name'];
$pre_email = $user_data['email'];

include 'header.php';
?>

<div class="page-header">
    <div class="container">
        <h2><i class="bi bi-chat-left-text-fill"></i> Feedback / Enquiry</h2>
        <p class="mb-0">Give us feedback about a car, or send us an enquiry. We value your thoughts!</p>
    </div>
</div>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="form-section">
                <h5 class="fw-bold mb-4"><i class="bi bi-pencil-fill text-danger"></i> Feedback Form</h5>

                <?php if ($success): ?>
                    <div class="alert-success-custom"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert-error-custom"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="enquiry.php">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Full Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter your full name" value="<?php echo htmlspecialchars($pre_name); ?>" required readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email Address *</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter your email" value="<?php echo htmlspecialchars($pre_email); ?>" required readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Interested Car (optional)</label>
                        <select name="interested_car" class="form-select">
                            <option value="">-- Select a Car (optional) --</option>
                            <?php while ($c = mysqli_fetch_assoc($cars_list)): ?>
                                <option value="<?php echo $c['car_name']; ?>" <?php if ($prefill == $c['car_name']) echo 'selected'; ?>>
                                    <?php echo $c['brand'].' '.$c['car_name']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Your Message *</label>
                        <textarea name="message" class="form-control" rows="5" placeholder="Type your message here..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-send-fill"></i> Send Enquiry
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-section">
                <h6 class="fw-bold"><i class="bi bi-info-circle text-danger"></i> Contact Info</h6>
                <hr>
                <p><i class="bi bi-geo-alt-fill text-danger"></i> <strong>Address:</strong><br>123 Car Street, City - 560001</p>
                <p><i class="bi bi-telephone-fill text-danger"></i> <strong>Phone:</strong><br>+91 98765 43210</p>
                <p><i class="bi bi-envelope-fill text-danger"></i> <strong>Email:</strong><br>info@drivezone.com</p>
                <p><i class="bi bi-clock-fill text-danger"></i> <strong>Working Hours:</strong><br>Mon-Sat: 9AM - 7PM<br>Sunday: 10AM - 5PM</p>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
