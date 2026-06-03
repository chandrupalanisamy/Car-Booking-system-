<?php
require_once '../db.php';
include 'admin_header.php';

$customers = mysqli_query($conn, "SELECT id, name, username, email, phone, created_at FROM users ORDER BY id DESC");
?>

<div class="page-title"><i class="bi bi-people-fill text-danger"></i> Registered Customers</div>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Full Name</th>
                <th>Username</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Registered On</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($customers) > 0): ?>
                <?php $i = 1; while ($u = mysqli_fetch_assoc($customers)): ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo htmlspecialchars($u['name']); ?></td>
                    <td><?php echo htmlspecialchars($u['username']); ?></td>
                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                    <td><?php echo htmlspecialchars($u['phone']); ?></td>
                    <td><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center text-muted py-3">No registered customers yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'admin_footer.php'; ?>
