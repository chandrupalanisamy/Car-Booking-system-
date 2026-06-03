<?php
// Reusable car card component
// Expects $car array from DB query
$img_src = (!empty($car['image']) && file_exists(__DIR__.'/'.$car['image']))
    ? $car['image']
    : 'https://images.unsplash.com/photo-1550355291-bbee04a92027?w=600&q=80';
?>
<div class="car-card h-100">
    <div class="car-img-wrapper">
        <img src="<?= htmlspecialchars($img_src) ?>" alt="<?= htmlspecialchars($car['car_name']) ?>" loading="lazy">
        <span class="car-type-badge <?= $car['type']=='new'?'badge-new':'badge-secondhand' ?>">
            <?= $car['type']=='new' ? 'New' : 'Pre-Owned' ?>
        </span>
        <span class="car-status-badge <?= $car['status']=='available'?'badge-available':'badge-sold' ?>">
            <?= ucfirst($car['status']) ?>
        </span>
    </div>
    <div class="car-card-body">
        <div class="car-brand"><?= htmlspecialchars($car['brand']) ?></div>
        <div class="car-name"><?= htmlspecialchars($car['car_name']) ?></div>
        <div class="car-specs">
            <span class="spec-pill"><i class="bi bi-fuel-pump-fill"></i><?= htmlspecialchars($car['fuel_type']) ?></span>
            <span class="spec-pill"><i class="bi bi-gear-fill"></i><?= htmlspecialchars($car['transmission']) ?></span>
            <span class="spec-pill"><i class="bi bi-speedometer2"></i><?= htmlspecialchars($car['mileage']) ?></span>
            <span class="spec-pill"><i class="bi bi-calendar3"></i><?= $car['model_year'] ?></span>
        </div>
        <div class="car-price">
            ₹<?= number_format($car['price']) ?>
            <small>/price</small>
        </div>
        <a href="car_detail.php?id=<?= $car['id'] ?>" class="btn-view-car">
            View Details <i class="bi bi-arrow-right-circle"></i>
        </a>
    </div>
</div>
