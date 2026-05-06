<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem POS dan Bahan Baku Kebab Aba Zaid</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #C0392B;
            --primary-hover: #A93226;
            --secondary: #F1E1CA; /* beige */
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #C0392B;
            --info: #c17b3f;
            --dark: #2B1A19;
            --light: #FAF3E6;
            --gray-50: #FBF6EE;
            --gray-100: #F1E6D7;
            --gray-200: #E2D3BF;
            --gray-300: #C9B49F;
            --gray-400: #B39782;
            --gray-500: #8C6F5A;
            --gray-600: #6B4D3A;
            --gray-700: #553B2C;
            --gray-800: #3E2A1F;
            --gray-900: #24150F;
            
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            
            --radius: 8px;
            --radius-lg: 12px;
            --radius-xl: 16px;
        }

        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

       body {
        background-color: var(--light) !important; 
        color: var(--gray-700);
        line-height: 1.6;
        background-image: url('/sistem_kasir/gambar/background.png'); 
        background-repeat: repeat; 
        background-position: center top;
        background-attachment: fixed;
        min-height: 100vh;
    }

        /* Modern Sidebar */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #B22222 0%, #8B1A1A 100%);
            border-right: 1px solid rgba(0,0,0,0.05);
            box-shadow: var(--shadow-md);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: #F8EDE3;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            color: #FCEFE2;
        }

        .sidebar .nav-link {
            color: #F8EDE3;
            padding: 0.75rem 1.25rem;
            margin: 0.25rem 0.75rem;
            border-radius: var(--radius);
            transition: all 0.2s ease;
            font-weight: 600;
            display: flex;
            align-items: center;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(0,0,0,0.12);
            color: #fff;
            transform: translateX(4px);
        }

        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #F4D8B4 0%, #E3C097 100%);
            color: #8B1A1A;
            box-shadow: var(--shadow-md);
        }

        .sidebar .nav-link i {
            width: 20px;
            margin-right: 12px;
            font-size: 1.1rem;
        }

        /* User Info in Sidebar */
        .user-info-sidebar {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: var(--radius-lg);
            padding: 1rem;
            margin: 1rem 0.75rem;
            color: #fff;
        }

        /* Main Content Area */
       .main-content {
        background: transparent !important;
        min-height: 100vh;
    }

        /* Modern Cards */
        .card {
            border: none;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: #FFF9F0;
            overflow: hidden;
            border-left: 4px solid var(--primary);
        }

        .card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
        }

        .card-header {
            background: #F6E8D5;
            border-bottom: 1px solid var(--gray-200);
            padding: 1rem 1.25rem;
            font-weight: 600;
            color: var(--gray-800);
        }

        .card-body {
            padding: 8px;
        }

        /* Modern Buttons */
        .btn-custom-admin {
            background-color: #F8F4E5; /* Warna krem/putih tulang */
            color: #C0392B; /* Warna merah gelap */
            transition: all 0.2s;
        }

        .btn-custom-admin:hover {
            background-color: #E8E2D7;
            color: #A93226;
            transform: scale(1.02);
        }
        .btn {
            border-radius: var(--radius);
            font-weight: 500;
            padding: 0.625rem 1.25rem;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);
            border: none;
            box-shadow: var(--shadow);
        }

        /* Global button theme override */
        .btn-primary,
        .btn-success,
        .btn-info {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%) !important;
            border: none !important;
            color: #fff !important;
        }

        .btn-secondary {
            background: var(--secondary) !important;
            color: var(--primary-hover) !important;
            border: none !important;
        }

        .btn-outline-primary,
        .btn-outline-success,
        .btn-outline-info,
        .btn-outline-secondary {
            border: 1.5px solid var(--primary) !important;
            color: var(--primary) !important;
            background: var(--light) !important;
        }

        .btn-outline-primary:hover,
        .btn-outline-success:hover,
        .btn-outline-info:hover,
        .btn-outline-secondary:hover {
            background: var(--primary) !important;
            color: #fff !important;
            transform: translateY(-1px);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-lg);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
            border: none;
            box-shadow: var(--shadow);
        }

        .btn-info {
            background: linear-gradient(135deg, var(--info) 0%, #0891B2 100%);
            border: none;
            box-shadow: var(--shadow);
        }

        .btn-warning {
            background: linear-gradient(135deg, var(--warning) 0%, #D97706 100%);
            border: none;
            box-shadow: var(--shadow);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger) 0%, #DC2626 100%);
            border: none;
            box-shadow: var(--shadow);
        }

        .btn-outline-primary {
            border: 1.5px solid var(--primary);
            color: var(--primary);
            background: transparent;
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-1px);
        }

        /* Modern Tables */
        .table {
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            background: white;
        }

        .table thead th {
            background: linear-gradient(135deg, var(--gray-50) 0%, var(--gray-100) 100%);
            color: var(--gray-700);
            border: none;
            padding: 1rem 1.25rem;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .table tbody td {
            padding: 1rem 1.25rem;
            border-color: var(--gray-200);
            vertical-align: middle;
            color: var(--gray-600);
        }

        .table tbody tr {
            transition: all 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: var(--gray-50);
            transform: scale(1.01);
        }

        /* Form Controls */
        .form-control {
            border: 1.5px solid var(--gray-300);
            border-radius: var(--radius);
            padding: 0.75rem 1rem;
            transition: all 0.2s ease;
            font-size: 0.875rem;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            transform: translateY(-1px);
        }

        .input-group-text {
            background-color: var(--gray-100);
            border: 1.5px solid var(--gray-300);
            border-radius: var(--radius);
            color: var(--gray-600);
        }

        /* Badges */
        .badge {
            border-radius: 6px;
            padding: 0.5rem 0.75rem;
            font-weight: 500;
            font-size: 0.75rem;
        }

        /* Alerts */
        .alert {
            border: none;
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            padding: 1rem 1.25rem;
            max-width: 520px;
            margin-left: auto;
            margin-right: auto;
            text-align: center;
        }

        /* Stats Cards */
        .stat-card {
            background: white;
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            border-left: 4px solid var(--primary);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);
        }

        .stat-card.success::before {
            background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
        }

        .stat-card.info::before {
            background: linear-gradient(135deg, var(--info) 0%, #0891B2 100%);
        }

        .stat-card.warning::before {
            background: linear-gradient(135deg, var(--warning) 0%, #D97706 100%);
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        /* Page Header */
        .page-header {
            background: white;
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow-sm);
            border-left: 4px solid var(--primary);
        }

        /* Navigation */
        .nav-tabs .nav-link {
            border: none;
            color: var(--gray-600);
            font-weight: 500;
            padding: 0.75rem 1.25rem;
            border-radius: var(--radius);
        }

        .nav-tabs .nav-link.active {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);
            color: white;
            box-shadow: var(--shadow);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: var(--gray-100);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--gray-400);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--gray-500);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.5s ease-out;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .slide-in-left {
            animation: slideInLeft 0.4s ease-out;
        }

        /* Loading Skeleton */
        .skeleton {
            background: linear-gradient(90deg, var(--gray-200) 25%, var(--gray-300) 50%, var(--gray-200) 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
            border-radius: var(--radius);
        }

        @keyframes loading {
            0% {
                background-position: 200% 0;
            }
            100% {
                background-position: -200% 0;
            }
        }

        /* Dark mode support */
        @media (prefers-color-scheme: dark) {
            :root {
                --primary: #60A5FA;
                --primary-hover: #3B82F6;
                --background: #0F172A;
                --card-bg: #1E293B;
                --text: #F1F5F9;
            }
        }

        /* Print styles */
        @media print {
            .sidebar, .btn, .alert, .page-header {
                display: none !important;
            }
            .main-content {
                margin: 0 !important;
                width: 100% !important;
            }
            .card {
                box-shadow: none !important;
                border: 1px solid var(--gray-300) !important;
            }
        }
    </style>
</head>
<body>
    <?php if (isset($_SESSION['user'])): ?>
    <div class="container-fluid">
        <div class="row">
            <!-- Modern Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar slide-in-left">
                <div class="position-sticky">
                    <!-- Brand -->
                    <div class="sidebar-brand">
                        <h4 class="mb-1 fw-bold">
                            <i class="fas fa-cube me-2"></i>SISTEM POS dan Bahan Baku
                        </h4>
                        <small class="text-muted">Kebab Aba Zaid</small>
                    </div>
                    
                    <!-- User Info -->
                   <div class="user-info-sidebar text-center">
                        <div class="mb-3">
                            <div class="feature-icon mx-auto" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);">
                                <i class="fas fa-user text-white"></i>
                            </div>
                        </div>
                        <h6 class="mb-1 fw-semibold"><?php echo $_SESSION['user']['username']; ?></h6>
                        
                        <span class="badge bg-<?php echo $_SESSION['user']['role'] == 'admin' ? 'primary' : 'success'; ?>">
                            <?php echo ucfirst($_SESSION['user']['role']); ?>
                        </span>
                    </div>
                    
                    <!-- Navigation -->
                    <ul class="nav flex-column mt-3">
                    <?php 
                    // Ambil role user dari session untuk mempermudah pengecekan
                    $user_role = $_SESSION['user']['role'];
                    ?>

                    <?php if (in_array($user_role, ['admin','owner','kasir'])): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($_GET['page'] ?? '') == 'dashboard' ? 'active' : ''; ?>" 
                        href="index.php?page=dashboard">
                            <i class="fas fa-chart-pie"></i> Dashboard
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if ($user_role == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($_GET['page'] ?? '') == 'user' ? 'active' : ''; ?>" 
                            href="index.php?page=user">
                                <i class="fas fa-users"></i> Kelola Akun
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php if (in_array($user_role, ['owner'])): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($_GET['page'] ?? '') == 'bahan-baku' ? 'active' : ''; ?>" 
                            href="index.php?page=bahan-baku">
                                <i class="fas fa-seedling"></i> Bahan Baku
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($_GET['page'] ?? '') == 'pembelian-bahan' ? 'active' : ''; ?>" 
                            href="index.php?page=pembelian-bahan">
                                <i class="fas fa-shopping-basket"></i> Pembelian Bahan
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (in_array($user_role, ['owner'])): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($_GET['page'] ?? '') == 'menu' ? 'active' : ''; ?>" 
                            href="index.php?page=menu">
                                <i class="fas fa-burger"></i> Menu
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($_GET['page'] ?? '') == 'laporan' ? 'active' : ''; ?>" 
                            href="index.php?page=laporan">
                                <i class="fas fa-file-alt"></i> Laporan
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php if (in_array($user_role, ['kasir'])): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($_GET['page'] ?? '') == 'pesanan' || ($_GET['page'] ?? '') == 'pemesanan' ? 'active' : ''; ?>" 
                            href="index.php?page=pesanan">
                                <i class="fas fa-cart-plus"></i> Pemesanan
                            </a>
                        </li>
                    <?php endif; ?>
                    
                     <?php if (in_array($user_role, ['kasir'])): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($_GET['page'] ?? '') == 'riwayat-pembayaran' ? 'active' : ''; ?>" 
                            href="index.php?page=riwayat-pembayaran">
                                <i class="fas fa-receipt"></i> Pembayaran
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <li class="nav-item mt-4">
                        <a class="nav-link" href="index.php?page=logout" style="color:#FFD7C2; font-weight:700;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-4 main-content fade-in-up">
    <?php endif; ?>