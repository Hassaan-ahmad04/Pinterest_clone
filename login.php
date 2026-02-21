<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinterest Clone - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

    <div class="container">
        <div class="auth-container text-center">
            <i class="bi bi-pinterest auth-logo mb-3"></i>
            <h2 class="fw-bold mb-4">Welcome back</h2>
            
            <?php session_start();
if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger text-start">
                    <?php echo $_SESSION['error'];
    unset($_SESSION['error']); ?>
                </div>
            <?php
endif; ?>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success text-start">
                    <?php echo $_SESSION['success'];
    unset($_SESSION['success']); ?>
                </div>
            <?php
endif; ?>

            <form action="login_action.php" method="POST">
                <div class="mb-3">
                    <input type="text" class="form-control" name="username" placeholder="Username" required>
                </div>
                <div class="mb-3">
                    <input type="password" class="form-control" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 mb-3">Log in</button>
            </form>

            <p class="small text-muted mb-0">Not on Pinterest yet? <a href="register.php" class="text-dark fw-bold text-decoration-none">Sign up</a></p>
            <p class="small text-muted mt-2"><a href="index.php" class="text-dark text-decoration-none">Back to Home</a></p>
        </div>
    </div>

</body>
</html>
