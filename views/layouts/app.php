<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Food POS' ?> - Food POS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= View::url('/public/css/modern-pos.css') ?>">
    <style>
        /* Fallback/Critical CSS if needed, else handled by modern-pos.css */
        .sidebar {
            height: 100vh;
            background: #2c3e50;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            padding-top: 20px;
            transition: all 0.3s;
            z-index: 1000;
        }
        .sidebar.collapsed {
            margin-left: -250px;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 10px 20px;
            margin: 5px 10px;
            border-radius: 5px;
            white-space: nowrap;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .sidebar .nav-link i {
            width: 25px;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s;
        }
        .main-content.expanded {
            margin-left: 0;
        }
        @media (max-width: 768px) {
            .sidebar {
                margin-left: -250px;
            }
            .sidebar.active {
                margin-left: 0;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="d-flex justify-content-between align-items-center px-3 mb-4">
            <h4 class="text-center m-0">Food POS</h4>
            <button class="btn btn-sm text-white d-md-none" onclick="toggleSidebar()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <nav class="nav flex-column">
            <?php if (Auth::user()['role'] === 'admin'): ?>
            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/dashboard') !== false ? 'active' : '' ?>" href="<?= View::url('/dashboard') ?>">
                <i class="fas fa-home"></i> <span>Dashboard</span>
            </a>
            
            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/products') !== false ? 'active' : '' ?>" href="<?= View::url('/products') ?>">
                <i class="fas fa-box"></i> <span>Produk</span>
            </a>
            <?php endif; ?>

            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/pos') !== false ? 'active' : '' ?>" href="<?= View::url('/pos') ?>">
                <i class="fas fa-cash-register"></i> <span>POS</span>
            </a>

            <?php if (Auth::user()['role'] === 'admin'): ?>
            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/reports') !== false ? 'active' : '' ?>" href="<?= View::url('/reports') ?>">
                <i class="fas fa-chart-line"></i> <span>Laporan</span>
            </a>
            <?php endif; ?>
            
            <form action="<?= View::url('/logout') ?>" method="POST" class="mt-auto">
                <button type="submit" class="nav-link bg-transparent border-0 w-100 text-start text-danger">
                    <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                </button>
            </form>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="main-content">
        <nav class="navbar navbar-light bg-light mb-4 rounded shadow-sm">
            <div class="container-fluid">
                <div class="d-flex align-items-center">
                    <button class="btn btn-outline-secondary me-3 border-0" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <span class="navbar-brand mb-0 h1"><?= $pageTitle ?? 'Dashboard' ?></span>
                </div>
                <div class="d-flex align-items-center">
                    <span class="me-3 d-none d-md-inline">Halo, <strong><?= Auth::user()['name'] ?? 'User' ?></strong></span>
                    <span class="badge bg-primary"><?= Auth::user()['branch_id'] ? 'Cabang #' . Auth::user()['branch_id'] : 'Pusat' ?></span>
                </div>
            </div>
        </nav>

        <?php if ($msg = View::flash('success')): ?>
            <div class="alert alert-success"><?= $msg ?></div>
        <?php endif; ?>
        <?php if ($msg = View::flash('error')): ?>
            <div class="alert alert-danger"><?= $msg ?></div>
        <?php endif; ?>

        <?= $content ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Restore sidebar state from localStorage on page load
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const sidebarCollapsed = localStorage.getItem('sidebar_collapsed') === 'true';
            
            if (sidebarCollapsed) {
                const isMobile = window.innerWidth <= 768;
                if (!isMobile) {
                    sidebar.classList.add('collapsed');
                    if (mainContent) {
                        mainContent.classList.add('expanded');
                    }
                }
            }
        });

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const isMobile = window.innerWidth <= 768;
            
            if (isMobile) {
                // Mobile: toggle visibility
                sidebar.classList.toggle('active');
            } else {
                // Desktop: toggle collapse
                sidebar.classList.toggle('collapsed');
                if (mainContent) {
                    mainContent.classList.toggle('expanded');
                }
                
                // Save state to localStorage
                const isCollapsed = sidebar.classList.contains('collapsed');
                localStorage.setItem('sidebar_collapsed', isCollapsed);
            }
        }
    </script>
</body>
</html>
