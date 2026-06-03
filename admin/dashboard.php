<?php
require_once '../db.php';
include 'admin_header.php';

$r1 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM cars")); $total_cars = $r1['t'];
$r2 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM cars WHERE type='new'")); $total_new = $r2['t'];
$r3 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM cars WHERE type='secondhand'")); $total_used = $r3['t'];
$r4 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM bookings")); $total_bookings = $r4['t'];
$r5 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM enquiries")); $total_enquiries = $r5['t'];
$r6 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM users")); $total_customers = $r6['t'];

$recent_bookings  = mysqli_query($conn, "SELECT * FROM bookings ORDER BY id DESC LIMIT 5");
$recent_enquiries = mysqli_query($conn, "SELECT * FROM enquiries ORDER BY id DESC LIMIT 5");
?>

<div class="page-title"><i class="bi bi-speedometer2 text-danger"></i> Dashboard</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="num"><?php echo $total_cars; ?></div>
            <div class="label"><i class="bi bi-car-front text-danger"></i> Total Cars</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="num"><?php echo $total_new; ?></div>
            <div class="label"><i class="bi bi-stars text-danger"></i> New Cars</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="num"><?php echo $total_bookings; ?></div>
            <div class="label"><i class="bi bi-calendar-check text-danger"></i> Bookings</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="num"><?php echo $total_enquiries; ?></div>
            <div class="label"><i class="bi bi-chat-left-text text-danger"></i> Feedback</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="num"><?php echo $total_customers; ?></div>
            <div class="label"><i class="bi bi-people text-danger"></i> Customers</div>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="admin-card mb-4">
    <div class="admin-card-title">Quick Actions</div>
    <a href="add_car.php" class="btn btn-danger me-2"><i class="bi bi-plus-circle"></i> Add New Car</a>
    <a href="manage_cars.php" class="btn btn-outline-dark me-2"><i class="bi bi-car-front"></i> Manage Cars</a>
    <a href="view_bookings.php" class="btn btn-outline-dark me-2"><i class="bi bi-calendar-check"></i> View Bookings</a>
    <a href="view_enquiries.php" class="btn btn-outline-dark"><i class="bi bi-envelope"></i> View Enquiries</a>
</div>

<div class="row g-4">
    <!-- Recent Bookings -->
    <div class="col-md-6">
        <div class="admin-card">
            <div class="admin-card-title">Recent Bookings</div>
            <?php if (mysqli_num_rows($recent_bookings) > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr><th>Customer</th><th>Car</th><th>Date</th></tr>
                </thead>
                <tbody>
                    <?php while ($b = mysqli_fetch_assoc($recent_bookings)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($b['customer_name']); ?></td>
                        <td><?php echo htmlspecialchars($b['car_name']); ?></td>
                        <td><?php echo $b['booking_date']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p class="text-muted">No bookings yet.</p>
            <?php endif; ?>
            <a href="view_bookings.php" class="btn btn-sm btn-outline-danger mt-3">View All</a>
        </div>
    </div>

    <!-- Recent Enquiries -->
    <div class="col-md-6">
        <div class="admin-card">
            <div class="admin-card-title">Recent Enquiries</div>
            <?php if (mysqli_num_rows($recent_enquiries) > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr><th>Customer</th><th>Email</th><th>Car</th></tr>
                </thead>
                <tbody>
                    <?php while ($e = mysqli_fetch_assoc($recent_enquiries)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($e['customer_name']); ?></td>
                        <td><?php echo htmlspecialchars($e['email']); ?></td>
                        <td><?php echo htmlspecialchars($e['interested_car']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p class="text-muted">No enquiries yet.</p>
            <?php endif; ?>
            <a href="view_enquiries.php" class="btn btn-sm btn-outline-danger mt-3">View All</a>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
