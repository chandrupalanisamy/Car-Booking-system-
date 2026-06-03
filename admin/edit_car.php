<?php
require_once '../db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: manage_cars.php'); exit; }

$result = mysqli_query($conn, "SELECT * FROM cars WHERE id=$id");
if (!$result || mysqli_num_rows($result) == 0) { header('Location: manage_cars.php'); exit; }
$car = mysqli_fetch_assoc($result);

include 'admin_header.php';

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $car_name    = trim(mysqli_real_escape_string($conn, $_POST['car_name']));
    $brand       = trim(mysqli_real_escape_string($conn, $_POST['brand']));
    $price       = (float)$_POST['price'];
    $fuel_type   = trim(mysqli_real_escape_string($conn, $_POST['fuel_type']));
    $transmission= trim(mysqli_real_escape_string($conn, $_POST['transmission']));
    $mileage     = trim(mysqli_real_escape_string($conn, $_POST['mileage']));
    $model_year  = (int)$_POST['model_year'];
    $description = trim(mysqli_real_escape_string($conn, $_POST['description']));
    $type        = trim(mysqli_real_escape_string($conn, $_POST['type']));
    $status      = trim(mysqli_real_escape_string($conn, $_POST['status']));
    $image_path  = $car['image'];

    if (!$car_name || !$brand || !$price || !$fuel_type || !$transmission) {
        $error = 'Please fill in all required fields.';
    } else {
        if (!empty($_FILES['image']['name'])) {
            $upload_dir = '../uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = array('jpg', 'jpeg', 'png', 'webp');
            if (!in_array($ext, $allowed)) {
                $error = 'Invalid image. Use JPG, PNG or WEBP.';
            } else {
                $filename = 'car_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                    if ($car['image'] && file_exists('../'.$car['image'])) unlink('../'.$car['image']);
                    $image_path = 'uploads/' . $filename;
                } else {
                    $error = 'Image upload failed.';
                }
            }
        }

        if (!$error) {
            $img_esc = mysqli_real_escape_string($conn, $image_path);
            $sql = "UPDATE cars SET car_name='$car_name', brand='$brand', price=$price,
                    fuel_type='$fuel_type', transmission='$transmission', mileage='$mileage',
                    model_year=$model_year, image='$img_esc', description='$description',
                    type='$type', status='$status' WHERE id=$id";
            if (mysqli_query($conn, $sql)) {
                $car = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM cars WHERE id=$id"));
                $success = 'Car updated successfully!';
            } else {
                $error = 'Database error: ' . mysqli_error($conn);
            }
        }
    }
}
?>

<div class="page-title"><i class="bi bi-pencil text-danger"></i> Edit Car</div>

<?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

<div class="admin-card">
    <form method="POST" action="edit_car.php?id=<?php echo $id; ?>" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Car Name *</label>
                <input type="text" name="car_name" class="form-control" value="<?php echo htmlspecialchars($car['car_name']); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Brand *</label>
                <input type="text" name="brand" class="form-control" value="<?php echo htmlspecialchars($car['brand']); ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Price (Rs.) *</label>
                <input type="number" name="price" class="form-control" value="<?php echo $car['price']; ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Fuel Type *</label>
                <select name="fuel_type" class="form-select" required>
                    <option value="Petrol" <?php if($car['fuel_type']=='Petrol') echo 'selected'; ?>>Petrol</option>
                    <option value="Diesel" <?php if($car['fuel_type']=='Diesel') echo 'selected'; ?>>Diesel</option>
                    <option value="Electric" <?php if($car['fuel_type']=='Electric') echo 'selected'; ?>>Electric</option>
                    <option value="Hybrid" <?php if($car['fuel_type']=='Hybrid') echo 'selected'; ?>>Hybrid</option>
                    <option value="CNG" <?php if($car['fuel_type']=='CNG') echo 'selected'; ?>>CNG</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Transmission *</label>
                <select name="transmission" class="form-select" required>
                    <option value="Manual" <?php if($car['transmission']=='Manual') echo 'selected'; ?>>Manual</option>
                    <option value="Automatic" <?php if($car['transmission']=='Automatic') echo 'selected'; ?>>Automatic</option>
                    <option value="CVT" <?php if($car['transmission']=='CVT') echo 'selected'; ?>>CVT</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Mileage</label>
                <input type="text" name="mileage" class="form-control" value="<?php echo htmlspecialchars($car['mileage']); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Model Year</label>
                <input type="number" name="model_year" class="form-control" value="<?php echo $car['model_year']; ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Car Type</label>
                <select name="type" class="form-select">
                    <option value="new" <?php if($car['type']=='new') echo 'selected'; ?>>New Car</option>
                    <option value="secondhand" <?php if($car['type']=='secondhand') echo 'selected'; ?>>Second Hand</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Status</label>
                <select name="status" class="form-select">
                    <option value="available" <?php if($car['status']=='available') echo 'selected'; ?>>Available</option>
                    <option value="sold" <?php if($car['status']=='sold') echo 'selected'; ?>>Sold</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Car Image (leave blank to keep current)</label>
                <?php if ($car['image'] && file_exists('../'.$car['image'])): ?>
                    <div class="mb-2"><img src="../<?php echo $car['image']; ?>" style="height:60px;border-radius:4px;"></div>
                <?php endif; ?>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($car['description']); ?></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-danger"><i class="bi bi-check-circle"></i> Update Car</button>
                <a href="manage_cars.php" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </div>
    </form>
</div>

<?php include 'admin_footer.php'; ?>
