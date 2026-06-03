<?php
require_once '../db.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM enquiries WHERE id=$del_id");
    header('Location: view_enquiries.php?msg=deleted');
    exit;
}

include 'admin_header.php';

$enquiries = mysqli_query($conn, "SELECT * FROM enquiries ORDER BY id DESC");
?>

<div class="page-title"><i class="bi bi-envelope text-danger"></i> All Enquiries</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
    <div class="alert alert-success">Enquiry deleted.</div>
<?php endif; ?>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Customer Name</th>
                <th>Email</th>
                <th>Interested Car</th>
                <th>Message</th>
                <th>Received</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($enquiries) > 0): ?>
                <?php $i = 1; while ($e = mysqli_fetch_assoc($enquiries)): ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo htmlspecialchars($e['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($e['email']); ?></td>
                    <td><?php echo $e['interested_car'] ? htmlspecialchars($e['interested_car']) : '-'; ?></td>
                    <td style="max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="<?php echo htmlspecialchars($e['message']); ?>">
                        <?php echo htmlspecialchars(substr($e['message'], 0, 60)); ?><?php if (strlen($e['message']) > 60) echo '...'; ?>
                    </td>
                    <td><?php echo date('d M Y', strtotime($e['created_at'])); ?></td>
                    <td>
                        <a href="view_enquiries.php?delete=<?php echo $e['id']; ?>" class="btn btn-sm btn-danger confirm-delete">
                            <i class="bi bi-trash"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7" class="text-center text-muted py-3">No enquiries yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'admin_footer.php'; ?>
