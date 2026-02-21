<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinterest Clone - Upload Pin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

    <!-- Left Sidebar -->
    <div class="sidebar shadow-sm">
        <a href="index.php" class="text-danger" title="Home"><i class="bi bi-pinterest" style="font-size: 1.8rem;"></i></a>
        <a href="index.php" title="Explore"><i class="bi bi-house-door-fill"></i></a>
        <a href="upload.php" class="active" title="Upload Pin"><i class="bi bi-plus-lg"></i></a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="profile.php" title="Profile"><i class="bi bi-person-fill"></i></a>
            <a href="logout.php" title="Logout" class="mt-auto mb-3 text-secondary"><i class="bi bi-box-arrow-right"></i></a>
        <?php
else: ?>
            <a href="login.php" title="Login" class="mt-auto mb-3 text-secondary"><i class="bi bi-box-arrow-in-right"></i></a>
        <?php
endif; ?>
    </div>

    <!-- Main Content Area -->
    <div class="main-content d-flex justify-content-center mt-5 pt-3">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-4 mt-4 p-4">
                    <h3 class="fw-bold mb-4">Create a Pin</h3>
                    
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger text-start">
                            <?php echo $_SESSION['error'];
    unset($_SESSION['error']); ?>
                        </div>
                    <?php
endif; ?>

                    <form action="upload_action.php" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-5 mb-4 mb-md-0">
                                <!-- Image Upload Area -->
                                <div class="bg-light rounded-4 d-flex flex-column align-items-center justify-content-center p-4 mb-3" style="border: 2px dashed #ccc; height: 180px; cursor: pointer;" onclick="document.getElementById('fileUpload').click()">
                                    <i class="bi bi-upload fs-1 text-muted mb-2"></i>
                                    <p class="text-muted fw-semibold mb-0">Click to upload media</p>
                                    <p class="text-muted small">JPG, PNG, GIF, MP4, WEBM</p>
                                    <input type="file" id="fileUpload" name="image" class="d-none" accept="image/*,video/mp4,video/webm" onchange="previewMedia(event)" required>
                                </div>
                                <!-- Media Preview Containers -->
                                <img id="imagePreview" class="img-fluid rounded-4 d-none w-100 shadow-sm" style="max-height: 400px; object-fit: contain; border: 1px solid #ddd;">
                                <video id="videoPreview" class="w-100 rounded-4 d-none shadow-sm" style="max-height: 400px; border: 1px solid #ddd;" controls playsinline></video>
                            </div>
                            
                            <div class="col-md-7 ps-md-4">
                                <!-- Form Fields -->
                                <div class="mb-4">
                                    <label class="form-label text-muted small fw-bold">Title</label>
                                    <input type="text" class="form-control border-bottom border-0 border-2 rounded-0 fs-3 fw-bold px-0 shadow-none" name="title" placeholder="Add your title" required>
                                </div>
                                
                                <div class="mb-4">
                                     <div class="d-flex align-items-center mb-3">
                                         <div class="bg-secondary rounded-circle text-white d-flex align-items-center justify-content-center" style="width:40px; height:40px; font-weight:bold;">
                                             <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                                         </div>
                                         <span class="ms-2 fw-semibold"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                                     </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label text-muted small fw-bold">Description</label>
                                    <textarea class="form-control border-bottom border-0 border-2 rounded-0 shadow-none px-0" name="description" rows="3" placeholder="Tell everyone what your Pin is about"></textarea>
                                </div>

                                <button type="submit" class="btn btn-danger btn-lg rounded-pill px-4 float-end mt-4">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> <!-- End Main Content -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewMedia(event) {
            const file = event.target.files[0];
            if (!file) return;

            const imgOutput = document.getElementById('imagePreview');
            const vidOutput = document.getElementById('videoPreview');
            
            // Reset both
            imgOutput.classList.add('d-none');
            imgOutput.src = '';
            vidOutput.classList.add('d-none');
            vidOutput.src = '';

            const reader = new FileReader();

            if (file.type.startsWith('video/')) {
                // Video Preview (Use ObjectURL for better performance on large files)
                const fileURL = URL.createObjectURL(file);
                vidOutput.src = fileURL;
                vidOutput.classList.remove('d-none');
            } else {
                // Image Preview
                reader.onload = function() {
                    imgOutput.src = reader.result;
                    imgOutput.classList.remove('d-none');
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>
