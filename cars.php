<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once 'db.php';

$search = '';
$type   = '';
$fuel   = '';

if (isset($_GET['search'])) $search = trim(mysqli_real_escape_string($conn, $_GET['search']));
if (isset($_GET['type']))   $type   = trim(mysqli_real_escape_string($conn, $_GET['type']));
if (isset($_GET['fuel']))   $fuel   = trim(mysqli_real_escape_string($conn, $_GET['fuel']));

$where = "WHERE 1=1";
if ($search) $where .= " AND (car_name LIKE '%$search%' OR brand LIKE '%$search%')";
if ($type)   $where .= " AND type='$type'";
if ($fuel)   $where .= " AND fuel_type='$fuel'";

$cars = mysqli_query($conn, "SELECT * FROM cars $where ORDER BY id DESC");

include 'header.php';
?>

<div class="page-header">
    <div class="container">
        <h2><i class="bi bi-grid-fill"></i> All Cars</h2>
        <p class="mb-0">Browse our complete collection of new and used vehicles.</p>
    </div>
</div>

<div class="container mt-4">
    <!-- Search & Filter Form -->
    <div class="form-section mb-4">
        <form method="GET" action="cars.php">
            <div class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Search by name or brand..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-3">
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="new" <?php if ($type=='new') echo 'selected'; ?>>New Cars</option>
                        <option value="secondhand" <?php if ($type=='secondhand') echo 'selected'; ?>>Second Hand</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="fuel" class="form-select">
                        <option value="">All Fuels</option>
                        <option value="Petrol" <?php if ($fuel=='Petrol') echo 'selected'; ?>>Petrol</option>
                        <option value="Diesel" <?php if ($fuel=='Diesel') echo 'selected'; ?>>Diesel</option>
                        <option value="Electric" <?php if ($fuel=='Electric') echo 'selected'; ?>>Electric</option>
                        <option value="Hybrid" <?php if ($fuel=='Hybrid') echo 'selected'; ?>>Hybrid</option>
                        <option value="CNG" <?php if ($fuel=='CNG') echo 'selected'; ?>>CNG</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-danger w-100">Search</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Car Listing -->
    <div class="row g-3">
        <?php if (mysqli_num_rows($cars) > 0): ?>
            <?php while ($car = mysqli_fetch_assoc($cars)): ?>
            <div class="col-md-4 col-sm-6">
                <div class="car-card">
                    <?php if ($car['image'] && file_exists($car['image'])): ?>
                        <img src="<?php echo $car['image']; ?>" alt="<?php echo $car['car_name']; ?>">
                    <?php else: ?>
                        <div class="car-placeholder"><i class="bi bi-car-front"></i></div>
                    <?php endif; ?>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="car-name"><?php echo $car['brand'].' '.$car['car_name']; ?></span>
                            <?php if ($car['type'] == 'new'): ?>
                                <span class="badge-new">New</span>
                            <?php else: ?>
                                <span class="badge-used">Used</span>
                            <?php endif; ?>
                        </div>
                        <div class="car-price">Rs. <?php echo number_format($car['price']); ?></div>
                        <div class="car-info mt-1">
                            <i class="bi bi-fuel-pump"></i> <?php echo $car['fuel_type']; ?> &nbsp;
                            <i class="bi bi-gear"></i> <?php echo $car['transmission']; ?> &nbsp;
                            <?php if ($car['model_year']): ?>
                                <i class="bi bi-calendar3"></i> <?php echo $car['model_year']; ?>
                            <?php endif; ?>
                        </div>
                        <?php if ($car['status'] == 'available'): ?>
                            <span class="badge-available">Available</span>
                        <?php else: ?>
                            <span class="badge-sold">Sold</span>
                        <?php endif; ?>
                        <a href="car_detail.php?id=<?php echo $car['id']; ?>" class="btn btn-danger btn-sm mt-2 w-100">View Details</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-car-front text-muted" style="font-size:3rem;"></i>
                <p class="mt-3 text-muted">No cars found matching your search.</p>
                <a href="cars.php" class="btn btn-danger">View All Cars</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
