<?php
require_once '../db.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $car_res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM cars WHERE id=$del_id"));
    if ($car_res && $car_res['image'] && file_exists('../'.$car_res['image'])) {
        unlink('../'.$car_res['image']);
    }
    mysqli_query($conn, "DELETE FROM cars WHERE id=$del_id");
    header('Location: manage_cars.php?msg=deleted');
    exit;
}

include 'admin_header.php';

$cars = mysqli_query($conn, "SELECT * FROM cars ORDER BY id DESC");
?>

<div class="page-title"><i class="bi bi-car-front text-danger"></i> Manage Cars</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
    <div class="alert alert-success">Car deleted successfully.</div>
<?php endif; ?>
<?php if (isset($_GET['msg']) && $_GET['msg'] == 'updated'): ?>
    <div class="alert alert-success">Car updated successfully.</div>
<?php endif; ?>

<div class="mb-3">
    <a href="add_car.php" class="btn btn-danger"><i class="bi bi-plus-circle"></i> Add New Car</a>
</div>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Car Name</th>
                <th>Brand</th>
                <th>Price</th>
                <th>Type</th>
                <th>Fuel</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($cars) > 0): ?>
                <?php $i = 1; while ($car = mysqli_fetch_assoc($cars)): ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td>
                        <?php if ($car['image'] && file_exists('../'.$car['image'])): ?>
                            <img src="../<?php echo $car['image']; ?>" style="width:60px;height:45px;object-fit:cover;border-radius:4px;">
                        <?php else: ?>
                            <i class="bi bi-car-front text-muted" style="font-size:1.8rem;"></i>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($car['car_name']); ?></td>
                    <td><?php echo htmlspecialchars($car['brand']); ?></td>
                    <td>Rs. <?php echo number_format($car['price']); ?></td>
                    <td>
                        <?php if ($car['type'] == 'new'): ?>
                            <span class="badge bg-success">New</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">Used</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $car['fuel_type']; ?></td>
                    <td>
                        <?php if ($car['status'] == 'available'): ?>
                            <span class="badge bg-success">Available</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Sold</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="edit_car.php?id=<?php echo $car['id']; ?>" class="btn btn-sm btn-primary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="manage_cars.php?delete=<?php echo $car['id']; ?>" class="btn btn-sm btn-danger confirm-delete">
                            <i class="bi bi-trash"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="9" class="text-center text-muted py-3">No cars found. <a href="add_car.php">Add a car</a></td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'admin_footer.php'; ?>
