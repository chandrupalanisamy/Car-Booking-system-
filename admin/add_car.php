<?php
require_once '../db.php';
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
    $image_path  = '';

    if (!$car_name || !$brand || !$price || !$fuel_type || !$transmission) {
        $error = 'Please fill in all required fields.';
    } else {
        // Handle image upload
        if (!empty($_FILES['image']['name'])) {
            $upload_dir = '../uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = array('jpg', 'jpeg', 'png', 'webp');
            if (!in_array($ext, $allowed)) {
                $error = 'Invalid image. Use JPG, PNG or WEBP.';
            } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
                $error = 'Image must be under 5MB.';
            } else {
                $filename = 'car_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                    $image_path = 'uploads/' . $filename;
                } else {
                    $error = 'Image upload failed.';
                }
            }
        }

        if (!$error) {
            $img_esc = mysqli_real_escape_string($conn, $image_path);
            $sql = "INSERT INTO cars (car_name, brand, price, fuel_type, transmission, mileage, model_year, image, description, type, status)
                    VALUES ('$car_name','$brand',$price,'$fuel_type','$transmission','$mileage',$model_year,'$img_esc','$description','$type','$status')";
            if (mysqli_query($conn, $sql)) {
                $success = 'Car added successfully!';
            } else {
                $error = 'Database error: ' . mysqli_error($conn);
            }
        }
    }
}
?>

<div class="page-title"><i class="bi bi-plus-circle text-danger"></i> Add New Car</div>

<?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

<div class="admin-card">
    <form method="POST" action="add_car.php" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Car Name *</label>
                <input type="text" name="car_name" class="form-control" placeholder="e.g. Mustang GT" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Brand *</label>
                <input type="text" name="brand" class="form-control" placeholder="e.g. Ford" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Price (Rs.) *</label>
                <input type="number" name="price" class="form-control" placeholder="e.g. 4500000" min="1" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Fuel Type *</label>
                <select name="fuel_type" class="form-select" required>
                    <option value="">Select Fuel</option>
                    <option value="Petrol">Petrol</option>
                    <option value="Diesel">Diesel</option>
                    <option value="Electric">Electric</option>
                    <option value="Hybrid">Hybrid</option>
                    <option value="CNG">CNG</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Transmission *</label>
                <select name="transmission" class="form-select" required>
                    <option value="">Select Transmission</option>
                    <option value="Manual">Manual</option>
                    <option value="Automatic">Automatic</option>
                    <option value="CVT">CVT</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Mileage</label>
                <input type="text" name="mileage" class="form-control" placeholder="e.g. 18 kmpl">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Model Year</label>
                <input type="number" name="model_year" class="form-control" value="<?php echo date('Y'); ?>" min="2000" max="<?php echo date('Y')+2; ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Car Type</label>
                <select name="type" class="form-select">
                    <option value="new">New Car</option>
                    <option value="secondhand">Second Hand</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Status</label>
                <select name="status" class="form-select">
                    <option value="available">Available</option>
                    <option value="sold">Sold</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Car Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">JPG, PNG, WEBP. Max 5MB.</small>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Describe the car..."></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-danger"><i class="bi bi-check-circle"></i> Add Car</button>
                <a href="manage_cars.php" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </div>
    </form>
</div>

<?php include 'admin_footer.php'; ?>
