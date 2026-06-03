<?php
require_once '../db.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM bookings WHERE id=$del_id");
    header('Location: view_bookings.php?msg=deleted');
    exit;
}

include 'admin_header.php';

$bookings = mysqli_query($conn, "SELECT * FROM bookings ORDER BY id DESC");
?>

<div class="page-title"><i class="bi bi-calendar-check text-danger"></i> All Bookings</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
    <div class="alert alert-success">Booking deleted.</div>
<?php endif; ?>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Customer Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Car</th>
                <th>Booking Date</th>
                <th>Submitted</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($bookings) > 0): ?>
                <?php $i = 1; while ($b = mysqli_fetch_assoc($bookings)): ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo htmlspecialchars($b['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($b['email']); ?></td>
                    <td><?php echo htmlspecialchars($b['phone']); ?></td>
                    <td><?php echo htmlspecialchars($b['car_name']); ?></td>
                    <td><?php echo $b['booking_date']; ?></td>
                    <td><?php echo date('d M Y', strtotime($b['created_at'])); ?></td>
                    <td>
                        <a href="view_bookings.php?delete=<?php echo $b['id']; ?>" class="btn btn-sm btn-danger confirm-delete">
                            <i class="bi bi-trash"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8" class="text-center text-muted py-3">No bookings yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'admin_footer.php'; ?>
