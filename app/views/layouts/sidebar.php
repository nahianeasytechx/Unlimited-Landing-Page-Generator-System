<link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/sidebar.css">
<div class="container">
    <div class="row mb-4">
        <div class="col-md-6">

            <?php if (isset($_SESSION['user_id'])): ?>
                <button class="btn btn-outline-primary" type="button" id="openFromRight">
                    ☰ Menu
                </button>
            <?php endif; ?>


        </div>
    </div>
</div>

<!-- Enhanced Offcanvas -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="enhancedOffcanvas" aria-labelledby="enhancedOffcanvasLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="enhancedOffcanvasLabel">
            <i class="bi bi-layout-sidebar me-2"></i> Landing page generator
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0 d-flex flex-column">

        <!-- Navigation Menu -->
        <ul class="sidebar-nav">
            <li class="sidebar-nav-item">
                <a href="<?= BASE_URL ?>home" class="sidebar-nav-link <?= ($currentRoute === 'home') ? 'active' : '' ?>">
                    <i class="bi bi-house-door sidebar-icon"></i>
                    <span>Home</span>
                </a>
            </li>
            <!-- Divider -->
            <li class="sidebar-divider my-2"></li>
        </ul>

        <!-- User Section -->
        <?php if (isset($_SESSION['username'])): ?>
            <div class="mt-auto p-3 border-top">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar-circle me-2">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-bold">
                            <?= htmlspecialchars($_SESSION['username']) ?>
                        </div>
                        <small class="text-white">
                            <?= htmlspecialchars($_SESSION['role'] ?? 'User') ?>
                        </small>
                    </div>
                </div>

                <a href="<?= BASE_URL ?>auth/logout" class="btn btn-outline-danger w-100">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
            </div>
        <?php endif; ?>

    </div>
</div>