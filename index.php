<?php
session_start();
// Allow guest browsing of the homepage
$is_logged_in = isset($_SESSION['user_id']);
require_once 'db.php';

$res = mysqli_query($conn, "SELECT COUNT(*) as total FROM cars");
$row = mysqli_fetch_assoc($res);
$total_cars = $row['total'];

$res2 = mysqli_query($conn, "SELECT COUNT(*) as total FROM cars WHERE type='new'");
$row2 = mysqli_fetch_assoc($res2);
$total_new = $row2['total'];

$res3 = mysqli_query($conn, "SELECT COUNT(*) as total FROM cars WHERE type='secondhand'");
$row3 = mysqli_fetch_assoc($res3);
$total_used = $row3['total'];

$res4 = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings");
$row4 = mysqli_fetch_assoc($res4);
$total_bookings = $row4['total'];

$new_cars = mysqli_query($conn, "SELECT * FROM cars WHERE type='new' AND status='available' ORDER BY id DESC LIMIT 3");
$used_cars = mysqli_query($conn, "SELECT * FROM cars WHERE type='secondhand' AND status='available' ORDER BY id DESC LIMIT 3");

include 'header.php';
?>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container text-center">
        <h1><i class="bi bi-car-front-fill text-danger"></i> Welcome to DriveZone</h1>
        <p class="lead mt-3">Your trusted online car showroom. Browse new and used cars, book a test drive, or send us an enquiry.</p>
        <a href="cars.php" class="btn btn-danger btn-lg mt-3 me-2">Browse All Cars</a>
        <a href="booking.php" class="btn btn-outline-light btn-lg mt-3">Book a Car</a>
    </div>
</div>

<!-- Stats Section -->
<div class="container mt-4">
    <div class="row g-3">
        <div class="col-md-3 col-6">
            <div class="stat-box">
                <div class="stat-num"><?php echo $total_cars; ?></div>
                <div class="stat-label">Total Cars</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-box">
                <div class="stat-num"><?php echo $total_new; ?></div>
                <div class="stat-label">New Cars</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-box">
                <div class="stat-num"><?php echo $total_used; ?></div>
                <div class="stat-label">Used Cars</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-box">
                <div class="stat-num"><?php echo $total_bookings; ?></div>
                <div class="stat-label">Bookings</div>
            </div>
        </div>
    </div>
</div>

<!-- New Cars Section -->
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="section-title mb-0">New Cars</div>
        <a href="cars.php?type=new" class="btn btn-outline-danger btn-sm">View All</a>
    </div>
    <div class="row g-3">
        <?php if (mysqli_num_rows($new_cars) > 0): ?>
            <?php while ($car = mysqli_fetch_assoc($new_cars)): ?>
            <div class="col-md-4">
                <div class="car-card">
                    <?php if ($car['image'] && file_exists($car['image'])): ?>
                        <img src="<?php echo $car['image']; ?>" alt="<?php echo $car['car_name']; ?>">
                    <?php else: ?>
                        <div class="car-placeholder"><i class="bi bi-car-front"></i></div>
                    <?php endif; ?>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="car-name"><?php echo $car['brand'].' '.$car['car_name']; ?></span>
                            <span class="badge-new">New</span>
                        </div>
                        <div class="car-price">Rs. <?php echo number_format($car['price']); ?></div>
                        <div class="car-info mt-1">
                            <i class="bi bi-fuel-pump"></i> <?php echo $car['fuel_type']; ?> &nbsp;
                            <i class="bi bi-gear"></i> <?php echo $car['transmission']; ?>
                        </div>
                        <a href="car_detail.php?id=<?php echo $car['id']; ?>" class="btn btn-danger btn-sm mt-2 w-100">View Details</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12"><p class="text-muted">No new cars available.</p></div>
        <?php endif; ?>
    </div>
</div>

<!-- Used Cars Section -->
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="section-title mb-0">Second Hand Cars</div>
        <a href="cars.php?type=secondhand" class="btn btn-outline-danger btn-sm">View All</a>
    </div>
    <div class="row g-3">
        <?php if (mysqli_num_rows($used_cars) > 0): ?>
            <?php while ($car = mysqli_fetch_assoc($used_cars)): ?>
            <div class="col-md-4">
                <div class="car-card">
                    <?php if ($car['image'] && file_exists($car['image'])): ?>
                        <img src="<?php echo $car['image']; ?>" alt="<?php echo $car['car_name']; ?>">
                    <?php else: ?>
                        <div class="car-placeholder"><i class="bi bi-car-front"></i></div>
                    <?php endif; ?>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="car-name"><?php echo $car['brand'].' '.$car['car_name']; ?></span>
                            <span class="badge-used">Used</span>
                        </div>
                        <div class="car-price">Rs. <?php echo number_format($car['price']); ?></div>
                        <div class="car-info mt-1">
                            <i class="bi bi-fuel-pump"></i> <?php echo $car['fuel_type']; ?> &nbsp;
                            <i class="bi bi-gear"></i> <?php echo $car['transmission']; ?>
                        </div>
                        <a href="car_detail.php?id=<?php echo $car['id']; ?>" class="btn btn-danger btn-sm mt-2 w-100">View Details</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12"><p class="text-muted">No used cars available.</p></div>
        <?php endif; ?>
    </div>
</div>

<!-- Why Choose Us -->
<div class="container mt-5 mb-5">
    <div class="section-title">Why Choose DriveZone?</div>
    <div class="row g-3">
        <div class="col-md-3 col-6 text-center">
            <div class="stat-box">
                <i class="bi bi-shield-check text-danger fs-2"></i>
                <p class="mt-2 mb-0 fw-bold">Certified Cars</p>
                <small class="text-muted">All cars are inspected</small>
            </div>
        </div>
        <div class="col-md-3 col-6 text-center">
            <div class="stat-box">
                <i class="bi bi-cash text-danger fs-2"></i>
                <p class="mt-2 mb-0 fw-bold">Best Price</p>
                <small class="text-muted">Competitive pricing</small>
            </div>
        </div>
        <div class="col-md-3 col-6 text-center">
            <div class="stat-box">
                <i class="bi bi-headset text-danger fs-2"></i>
                <p class="mt-2 mb-0 fw-bold">Expert Support</p>
                <small class="text-muted">We guide you through</small>
            </div>
        </div>
        <div class="col-md-3 col-6 text-center">
            <div class="stat-box">
                <i class="bi bi-calendar-check text-danger fs-2"></i>
                <p class="mt-2 mb-0 fw-bold">Test Drive</p>
                <small class="text-muted">Book at your convenience</small>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
