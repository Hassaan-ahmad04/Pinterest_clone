<?php
session_start();
require 'config.php';

// Handle Search
$searchQuery = "";
$searchParam = "";
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $searchQuery = trim($_GET['search']);
    $searchParam = "%" . $searchQuery . "%";

    // Fetch pins matching search
    $stmt = $pdo->prepare("SELECT p.*, u.username FROM pins p JOIN users u ON p.user_id = u.id WHERE p.title LIKE ? OR p.description LIKE ? ORDER BY p.created_at DESC");
    $stmt->execute([$searchParam, $searchParam]);
    $pins = $stmt->fetchAll();
}
else {
    // Fetch all pins
    $stmt = $pdo->query("SELECT p.*, u.username FROM pins p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC");
    $pins = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinterest Clone - Home</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Left Sidebar -->
    <div class="sidebar shadow-sm">
        <a href="index.php" class="text-danger" title="Home"><i class="bi bi-pinterest" style="font-size: 1.8rem;"></i></a>
        <a href="index.php" class="active" title="Explore"><i class="bi bi-house-door-fill"></i></a>
        <a href="upload.php" title="Upload Pin"><i class="bi bi-plus-lg"></i></a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="profile.php" title="Profile"><i class="bi bi-person-fill"></i></a>
            <a href="logout.php" title="Logout" class="mt-auto mb-3 text-secondary"><i class="bi bi-box-arrow-right"></i></a>
        <?php
else: ?>
            <a href="login.php" title="Login" class="mt-auto mb-3 text-secondary"><i class="bi bi-box-arrow-in-right"></i></a>
        <?php
endif; ?>
    </div>

    <!-- Top Navigation Bar -->
    <div class="top-nav shadow-sm">
        <div class="search-bar-container w-100 me-3">
            <form id="searchForm" class="position-relative d-flex align-items-center w-100" autocomplete="off">
                <i class="bi bi-search search-icon position-absolute" style="left: 15px; color: #767676;"></i>
                <input type="text" id="searchInput" name="search" class="form-control search-input" style="padding-left: 45px; border-radius: 24px; background-color: #e9e9e9; border: none; height: 48px;" placeholder="Search here" value="<?php echo htmlspecialchars($searchQuery); ?>">
                <!-- Suggestions Dropdown -->
                <div id="searchSuggestions" class="position-absolute w-100 bg-white shadow rounded-4 d-none" style="top: 55px; left: 0; z-index: 1050; max-height: 300px; overflow-y: auto;">
                    <ul class="list-unstyled mb-0 m-2" id="suggestionList">
                        <!-- JS injected list items go here -->
                    </ul>
                </div>
            </form>
        </div>
        <div class="d-flex align-items-center gap-2">
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="login.php" class="btn btn-light rounded-pill px-3 fw-bold">Log in</a>
                <a href="register.php" class="btn btn-danger rounded-pill px-3 fw-bold">Sign up</a>
            <?php
else: ?>
                <a href="profile.php" class="text-dark text-decoration-none fw-bold" title="To Profile">
                    <div class="bg-secondary rounded-circle text-white d-flex align-items-center justify-content-center" style="width:36px; height:36px;">
                        <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                    </div>
                </a>
            <?php
endif; ?>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="main-content">
        <div class="container-fluid masonry-container">
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success mt-3 text-center rounded-pill">
                <?php echo $_SESSION['success'];
    unset($_SESSION['success']); ?>
            </div>
        <?php
endif; ?>
        
        <!-- Always present in DOM for JS, default hidden -->
        <div id="noResultsMsg" class="alert alert-info mt-3 text-center rounded-pill border-0 shadow-sm d-none">
            No pins found for "<span id="searchKeyword"></span>". <a href="index.php" class="alert-link">Clear search</a>
        </div>
        
        <div id="pinGrid" class="pin-grid">
            <?php foreach ($pins as $pin): ?>
                <div class="pin-item card border-0 shadow-sm position-relative overflow-hidden" data-bs-toggle="modal" data-bs-target="#imageModal" data-img-src="<?php echo htmlspecialchars($pin['image_path']); ?>" data-title="<?php echo htmlspecialchars($pin['title']); ?>" data-file-type="<?php echo htmlspecialchars($pin['file_type'] ?? 'image'); ?>" style="border-radius: 16px;">
                    <?php if (isset($pin['file_type']) && $pin['file_type'] === 'video'): ?>
                        <video src="<?php echo htmlspecialchars($pin['image_path']); ?>" class="card-img-top pin-img w-100 h-100" style="object-fit: cover; pointer-events: none;" autoplay loop muted playsinline></video>
                    <?php
    else: ?>
                        <img src="<?php echo htmlspecialchars($pin['image_path']); ?>" class="card-img-top pin-img w-100 h-100" style="object-fit: cover;" alt="<?php echo htmlspecialchars($pin['title']); ?>" loading="lazy">
                    <?php
    endif; ?>
                    <div class="pin-overlay d-flex flex-column justify-content-between p-3 position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.4); opacity: 0; transition: opacity 0.2s; pointer-events: none;">
                        <!-- Top Action -->
                        <div class="d-flex justify-content-end w-100">
                            <button class="btn btn-danger rounded-pill fw-bold px-4 py-2 save-btn pointer-events-auto shadow-sm" style="z-index: 10; background-color: #e60023; border: none;">Save</button>
                        </div>
                        <!-- Bottom Actions -->
                        <div class="d-flex justify-content-between align-items-end w-100 mt-auto">
                            <!-- Link or Text (Visual only) -->
                            <div class="text-white fw-bold text-truncate" style="max-width: 60%; font-size:0.85rem; text-shadow: 1px 1px 3px rgba(0,0,0,0.8);">
                                <?php echo htmlspecialchars($pin['title']); ?>
                            </div>
                            <!-- Action Buttons -->
                            <div class="d-flex gap-2">
                                <button class="btn btn-light rounded-circle shadow-sm pointer-events-auto d-flex align-items-center justify-content-center copy-link-btn" title="Share" style="width: 32px; height: 32px; z-index: 10;" data-link="<?php echo htmlspecialchars($pin['image_path']); ?>">
                                    <i class="bi bi-upload" style="font-size: 0.85rem;"></i>
                                </button>
                                <button class="btn btn-light rounded-circle shadow-sm pointer-events-auto d-flex align-items-center justify-content-center more-options-btn" title="More" style="width: 32px; height: 32px; z-index: 10;" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-three-dots" style="font-size: 0.85rem;"></i>
                                </button>
                                <!-- Inline Feed Dropdown for Download -->
                                <ul class="dropdown-menu shadow-sm border-0 rounded-4 p-2 pointer-events-auto z-3">
                                    <li><a class="dropdown-item fw-semibold rounded-3 py-2 js-download-btn" href="#" data-url="<?php echo htmlspecialchars($pin['image_path']); ?>" data-name="pinterest_image.jpg">Download image</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
endforeach; ?>
        </div>
            
            <?php if (empty($pins)): ?>
                <div class="col-12 text-center mt-5">
                    <h3 class="text-muted">No pins found. Be the first to upload!</h3>
                </div>
            <?php
endif; ?>
        </div>
    </div>

    </div> <!-- End Main Content -->

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden" style="background-color: white;">
          <!-- Modal Header (Pinterest Actions) -->
          <div class="d-flex justify-content-between align-items-center p-3 w-100 bg-white" style="z-index: 10;">
            <div class="d-flex gap-2 align-items-center">
                <button class="btn btn-light rounded-circle fw-bold d-flex align-items-center justify-content-center heart-btn" style="width:48px; height:48px; border:none;" title="Like">
                    <i class="bi bi-heart fs-5"></i>
                </button>
                <div class="dropdown">
                    <button class="btn btn-light rounded-circle fw-bold d-flex align-items-center justify-content-center" style="width:48px; height:48px; border:none;" id="shareDropdown" data-bs-toggle="dropdown" aria-expanded="false" title="Share">
                        <i class="bi bi-upload fs-5"></i>
                    </button>
                    <ul class="dropdown-menu shadow-sm border-0 rounded-4 p-2" aria-labelledby="shareDropdown">
                        <li><h6 class="dropdown-header text-center text-dark">Send this Pin</h6></li>
                        <li class="d-flex justify-content-center gap-3 my-2">
                           <button class="btn btn-light rounded-circle d-flex align-items-center justify-content-center copy-link-btn modal-copy-btn" title="Copy link" style="width:40px; height:40px;"><i class="bi bi-link-45deg fs-4"></i></button>
                        </li>
                    </ul>
                </div>
                <div class="dropdown">
                    <button class="btn btn-light rounded-circle fw-bold d-flex align-items-center justify-content-center" style="width:48px; height:48px; border:none;" id="moreDropdown" data-bs-toggle="dropdown" aria-expanded="false" title="More options">
                        <i class="bi bi-three-dots fs-5"></i>
                    </button>
                    <ul class="dropdown-menu shadow-sm border-0 rounded-4 p-2" aria-labelledby="moreDropdown">
                        <li><a class="dropdown-item fw-semibold rounded-3 py-2 js-download-btn" href="#" id="modalDownloadBtn" data-url="" data-name="pinterest_media.jpg">Download image</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item fw-semibold rounded-3 py-2" href="#">See more like this</a></li>
                        <li><a class="dropdown-item fw-semibold text-danger rounded-3 py-2" href="#">Report Pin</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="d-flex gap-3 align-items-center">
                <div class="d-flex align-items-center gap-1 dropdown cursor-pointer">
                    <button class="btn btn-light rounded-pill fw-bold border-0 px-3 py-2 d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                        Profile <i class="bi bi-chevron-down small"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-4 p-2">
                        <li><a class="dropdown-item fw-semibold rounded-3 py-2" href="#">Quick save</a></li>
                    </ul>
                </div>
                <button class="btn btn-danger rounded-pill fw-bold px-4 py-2 save-btn shadow-sm text-white border-0" style="background-color: #e60023;">Save</button>
                <button type="button" class="btn-close ms-2" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
          </div>
          <!-- Modal Body (Image) -->
          <div class="modal-body p-0 text-center bg-dark d-flex align-items-center justify-content-center">
            <img src="" id="modalImg" class="img-fluid" style="max-height: 80vh; object-fit: contain;" alt="...">
          </div>
        </div>
      </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="script.js?v=<?php echo time(); ?>"></script>
</body>
</html>
