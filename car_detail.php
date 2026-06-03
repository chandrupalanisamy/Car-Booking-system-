<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: cars.php'); exit; }

$result = mysqli_query($conn, "SELECT * FROM cars WHERE id=$id");
if (!$result || mysqli_num_rows($result) == 0) { header('Location: cars.php'); exit; }
$car = mysqli_fetch_assoc($result);

include 'header.php';
?>

<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php" class="text-white">Home</a></li>
                <li class="breadcrumb-item"><a href="cars.php" class="text-white">All Cars</a></li>
                <li class="breadcrumb-item active text-light"><?php echo $car['brand'].' '.$car['car_name']; ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container mt-4 mb-5">
    <div class="row g-4">
        <!-- Car Image -->
        <div class="col-md-6">
            <div class="form-section p-0 overflow-hidden">
                <?php if ($car['image'] && file_exists($car['image'])): ?>
                    <img src="<?php echo $car['image']; ?>" alt="<?php echo $car['car_name']; ?>" class="img-fluid w-100" style="border-radius:8px; max-height:320px; object-fit:cover;">
                <?php else: ?>
                    <div class="car-placeholder" style="height:300px; border-radius:8px;">
                        <i class="bi bi-car-front"></i>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Car Info -->
        <div class="col-md-6">
            <div class="form-section h-100">
                <h3 class="fw-bold text-dark"><?php echo $car['brand'].' '.$car['car_name']; ?></h3>
                <h4 class="text-danger fw-bold">Rs. <?php echo number_format($car['price']); ?></h4>

                <?php if ($car['type'] == 'new'): ?>
                    <span class="badge-new">New Car</span>
                <?php else: ?>
                    <span class="badge-used">Second Hand</span>
                <?php endif; ?>
                &nbsp;
                <?php if ($car['status'] == 'available'): ?>
                    <span class="badge-available">Available</span>
                <?php else: ?>
                    <span class="badge-sold">Sold</span>
                <?php endif; ?>

                <hr>
                <table class="table table-bordered table-sm mt-2">
                    <tr><th>Brand</th><td><?php echo $car['brand']; ?></td></tr>
                    <tr><th>Model Year</th><td><?php echo $car['model_year']; ?></td></tr>
                    <tr><th>Fuel Type</th><td><?php echo $car['fuel_type']; ?></td></tr>
                    <tr><th>Transmission</th><td><?php echo $car['transmission']; ?></td></tr>
                    <tr><th>Mileage</th><td><?php echo $car['mileage']; ?></td></tr>
                    <tr><th>Status</th><td><?php echo ucfirst($car['status']); ?></td></tr>
                </table>

                <?php if ($car['status'] == 'available'): ?>
                <div class="d-flex gap-2 mt-3">
                    <a href="booking.php?car=<?php echo urlencode($car['car_name']); ?>" class="btn btn-danger">
                        <i class="bi bi-calendar-check"></i> Book Now
                    </a>
                    <a href="enquiry.php?car=<?php echo urlencode($car['car_name']); ?>" class="btn btn-outline-dark">
                        <i class="bi bi-envelope"></i> Send Enquiry
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Description -->
    <?php if ($car['description']): ?>
    <div class="form-section mt-4">
        <h5 class="fw-bold"><i class="bi bi-info-circle text-danger"></i> About This Car</h5>
        <p class="text-muted mb-0"><?php echo nl2br(htmlspecialchars($car['description'])); ?></p>
    </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
