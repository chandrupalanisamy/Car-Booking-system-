<?php
session_start();
require_once 'db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim(mysqli_real_escape_string($conn, $_POST['username']));
    $password = trim(mysqli_real_escape_string($conn, $_POST['password']));

    if (!$username || !$password) {
        $error = "Please enter both username and password.";
    } else {
        $hashed_password = md5($password);
        $res = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$hashed_password' LIMIT 1");
        
        if ($res && mysqli_num_rows($res) == 1) {
            $user = mysqli_fetch_assoc($res);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header('Location: index.php');
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DriveZone</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
    <div class="container mt-5 pt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="form-section shadow-sm" style="background:#fff; border-radius:10px; padding:30px;">
                    <div class="text-center mb-4">
                        <i class="bi bi-car-front-fill text-danger" style="font-size:3rem;"></i>
                        <h2 class="fw-bold mt-2">Welcome Back</h2>
                        <p class="text-muted">Login to access the DriveZone Showroom</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="login.php">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-danger w-100 py-2 fw-bold">Login</button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <p>Don't have an account? <a href="signup.php" class="text-danger fw-bold text-decoration-none">Sign up here</a></p>
                        <hr>
                        <a href="admin/login.php" class="btn btn-outline-dark btn-sm">
                            <i class="bi bi-shield-lock"></i> Administrator Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
