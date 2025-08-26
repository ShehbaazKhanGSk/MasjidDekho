<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['AdminEmail'])) {
    header("Location: AdminLogin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard | Masjid Dekho</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Noto+Nastaliq+Urdu&display=swap" rel="stylesheet" />
    
    <style>
        :root {
            --primary-color: #4361ee;  /* Royal blue */
            --secondary-color: #3a0ca3; /* Dark purple */
            --accent-color: #4cc9f0;   /* Sky blue */
            --success-color: #38b000;   /* Green */
            --warning-color: #ff9e00;   /* Orange */
            --danger-color: #ef233c;    /* Red */
            --text-dark: #2b2d42;
            --text-light: #6c757d;
            --light-bg: #f8f9fa;
            --card-bg: #ffffff;
        }
        
        body {
            font-family: 'Poppins', 'Noto Nastaliq Urdu', sans-serif;
            background-color: var(--light-bg);
            min-height: 100vh;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
            color: white !important;
            display: flex;
            align-items: center;
        }
        
        .navbar-brand i {
            margin-right: 10px;
            font-size: 1.5rem;
        }
        
        .sidebar {
            background: var(--card-bg);
            min-height: calc(100vh - 56px);
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
            position: fixed;
            width: 250px;
        }
        
        .sidebar .nav-link {
            color: var(--text-dark);
            padding: 0.75rem 1.5rem;
            margin: 0.25rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
        }
        
        .sidebar .nav-link i {
            width: 24px;
            text-align: center;
            margin-right: 10px;
            color: var(--primary-color);
        }
        
        .main-content {
            margin-left: 250px;
            padding: 2rem;
            min-height: calc(100vh - 56px);
        }
        
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .dashboard-title {
            font-weight: 700;
            color: var(--primary-color);
            margin: 0;
        }
        
        .welcome-message {
            color: var(--text-light);
            font-size: 0.95rem;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            background: var(--card-bg);
            padding: 1.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            height: 100%;
            border-left: 4px solid var(--primary-color);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .card-icon {
            font-size: 2rem;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            margin-bottom: 1.2rem;
        }
        
        /* Different icon backgrounds for different card categories */
        .card-icon.management {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
        }
        
        .card-icon.users {
            background: rgba(239, 35, 60, 0.1);
            color: var(--danger-color);
        }
        
        .card-icon.events {
            background: rgba(56, 176, 0, 0.1);
            color: var(--success-color);
        }
        
        .card-icon.timings {
            background: rgba(255, 158, 0, 0.1);
            color: var(--warning-color);
        }
        
        .card-icon.notifications {
            background: rgba(76, 201, 240, 0.1);
            color: var(--accent-color);
        }
        
        .card-title {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.8rem;
            font-size: 1.1rem;
        }
        
        .card-text {
            color: var(--text-light);
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }
        
        .btn-dashboard {
            background: var(--primary-color);
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1.25rem;
            font-weight: 500;
            color: white;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .btn-dashboard:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
            color: white;
        }
        
        .quick-stats {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1.5rem;
            flex: 1;
            margin: 0 0.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .stat-card:first-child {
            margin-left: 0;
        }
        
        .stat-card:last-child {
            margin-right: 0;
        }
        
        .stat-title {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        
        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        
        .stat-change {
            font-size: 0.8rem;
            color: var(--success-color);
        }
        
        .stat-change.negative {
            color: var(--danger-color);
        }
        
        .footer {
            text-align: center;
            padding: 1.5rem;
            color: var(--text-light);
            font-size: 0.85rem;
            background: var(--card-bg);
            margin-top: 2rem;
            border-radius: 12px;
        }
        
        /* Responsive adjustments */
        @media (max-width: 992px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .quick-stats {
                flex-direction: column;
            }
            
            .stat-card {
                margin: 0.5rem 0;
            }
        }
    </style>
</head>
<body>
    <!-- Admin Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-user-shield"></i> Masjid Dekho Admin
            </a>
            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <a href="#" class="text-white dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle me-1"></i> Admin User
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar d-none d-lg-block">
            <div class="p-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ManageMasjid.php">
                            <i class="fas fa-mosque"></i> Masjid Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ManageEvents.php">
                            <i class="fas fa-calendar-alt"></i> Events
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ManageUsers.php">
                            <i class="fas fa-users"></i> User Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ManageNamazTimings.php">
                            <i class="fas fa-clock"></i> Prayer Times
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="SendNotifications.php">
                            <i class="fas fa-bell"></i> Notifications
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="AdminRegister.php">
                            <i class="fas fa-user-cog"></i> Admin Settings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ViewMasjidImams.php">
                            <i class="fas fa-user-tie"></i> Imams
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="dashboard-header">
                <div>
                    <h1 class="dashboard-title">Admin Dashboard</h1>
                    <p class="welcome-message">Welcome back! Here's what's happening today.</p>
                </div>
                <div class="d-flex">
                    <button class="btn btn-sm btn-outline-primary me-2">
                        <i class="fas fa-sync-alt me-1"></i> Refresh
                    </button>
                    <button class="btn btn-sm btn-primary">
                        <i class="fas fa-plus me-1"></i> Quick Add
                    </button>
                </div>
            </div>

        
            <!-- Dashboard Cards -->
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-icon management">
                            <i class="fas fa-mosque"></i>
                        </div>
                        <h5 class="card-title">Manage Masjids</h5>
                        <p class="card-text">Add, update or delete Masjid information in the system</p>
                        <a href="ManageMasjid.php" class="btn btn-dashboard">Go to Panel</a>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-icon events">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h5 class="card-title">Manage Events</h5>
                        <p class="card-text">Create and manage Masjid events and programs</p>
                        <a href="ManageEvents.php" class="btn btn-dashboard">Go to Panel</a>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-icon users">
                            <i class="fas fa-users"></i>
                        </div>
                        <h5 class="card-title">Manage Users</h5>
                        <p class="card-text">View, edit and manage all user accounts</p>
                        <a href="ManageUsers.php" class="btn btn-dashboard">Go to Panel</a>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-icon management">
                            <i class="fas fa-list"></i>
                        </div>
                        <h5 class="card-title">View All Masjids</h5>
                        <p class="card-text">Browse complete list of all registered Masjids</p>
                        <a href="ViewAllMasjids.php" class="btn btn-dashboard">View List</a>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-icon users">
                            <i class="fas fa-user-cog"></i>
                        </div>
                        <h5 class="card-title">Admin Accounts</h5>
                        <p class="card-text">Manage administrator accounts and permissions</p>
                        <a href="AdminRegister.php" class="btn btn-dashboard">Manage Admins</a>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-icon users">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h5 class="card-title">Add Masjid Imam</h5>
                        <p class="card-text">Register new Imam details to the system</p>
                        <a href="RegisterImam.php" class="btn btn-dashboard">Add Imam</a>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-icon users">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h5 class="card-title">View Masjid Imams</h5>
                        <p class="card-text">See detailed list of all Masjid Imams</p>
                        <a href="ViewMasjidImams.php" class="btn btn-dashboard">View Imams</a>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-icon timings">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h5 class="card-title">Namaz Timings</h5>
                        <p class="card-text">Set and update daily prayer timings</p>
                        <a href="ManageNamazTimings.php" class="btn btn-dashboard">Manage Timings</a>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-icon notifications">
                            <i class="fas fa-bell"></i>
                        </div>
                        <h5 class="card-title">Send Notifications</h5>
                        <p class="card-text">Send alerts and notifications to users</p>
                        <a href="SendNotifications.php" class="btn btn-dashboard">Send Alerts</a>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="footer">
                <p>&copy; <?php echo date("Y"); ?> <strong style="color: var(--primary-color);">Masjid Dekho</strong>. Admin Control Panel</p>
                <div class="mt-2">
                    <a href="#" class="text-decoration-none me-3" style="color: var(--primary-color);">Help Center</a>
                    <a href="#" class="text-decoration-none me-3" style="color: var(--primary-color);">Documentation</a>
                    <a href="#" class="text-decoration-none me-3" style="color: var(--primary-color);">Feedback</a>
                    <a href="logout.php" class="text-decoration-none" style="color: var(--primary-color);">Logout</a>
                </div>
            </footer>
        </div>
    </div>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>