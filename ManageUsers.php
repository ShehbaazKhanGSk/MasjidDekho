<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Main";


// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if admin is logged in
if (!isset($_SESSION['AdminID'])) {
    header("Location: AdminLogin.php");
    exit();
}

// Handle actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $userId = $_POST['userId'];
        
        switch ($_POST['action']) {
            case 'update':
                $fullName = $_POST['fullName'];
                $email = $_POST['email'];
                $phone = $_POST['phone'];
                $city = $_POST['city'];
                
                $query = "UPDATE Users SET FullName=?, Email=?, PhoneNo=?, City=? WHERE UserID=?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("ssssi", $fullName, $email, $phone, $city, $userId);
                $stmt->execute();
                break;
                
            case 'delete':
                $query = "DELETE FROM Users WHERE UserID=?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("i", $userId);
                $stmt->execute();
                break;
        }
    }
}

// Get all users
$query = "SELECT UserID, FullName, Email, PhoneNo, City FROM Users";
$result = $conn->query($query);
$users = $result->fetch_all(MYSQLI_ASSOC);

// Check if editing
$editingUserId = isset($_GET['edit']) ? $_GET['edit'] : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Users | Masjid Dekho Admin</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Noto+Nastaliq+Urdu&display=swap" rel="stylesheet" />
    
    <style>
        :root {
            --primary-color: #4a6fa5;
            --secondary-color: #166088;
            --accent-color: #4fc3a1;
            --admin-accent: #d32f2f;
            --text-dark: #2b2d42;
            --text-light: #6c757d;
            --table-header: #f8f9fa;
        }
        
        body {
            font-family: 'Poppins', 'Noto Nastaliq Urdu', sans-serif;
            background-color: #f8f9ff;
            min-height: 100vh;
            color: var(--text-dark);
        }
        
        .navbar {
            background: var(--admin-accent);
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
        
        .page-container {
            margin-top: 80px;
            margin-bottom: 3rem;
        }
        
        .page-title {
            font-weight: 700;
            color: var(--admin-accent);
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 10px;
        }
        
        .page-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--admin-accent), #f44336);
            border-radius: 2px;
        }
        
        .table {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .table thead th {
            background-color: var(--admin-accent);
            color: white;
            font-weight: 600;
            border: none;
            padding: 1rem;
        }
        
        .table tbody tr {
            transition: all 0.2s ease;
        }
        
        .table tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }
        
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-color: rgba(0, 0, 0, 0.05);
        }
        
        .btn-action {
            border-radius: 8px;
            padding: 0.4rem 0.8rem;
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            border: none;
        }
        
        .btn-edit {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
        }
        
        .btn-delete {
            background: linear-gradient(45deg, #dc3545, #c82333);
            color: white;
        }
        
        .btn-update {
            background: linear-gradient(45deg, #28a745, #218838);
            color: white;
        }
        
        .btn-cancel {
            background: linear-gradient(45deg, #6c757d, #5a6268);
            color: white;
        }
        
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            color: white;
        }
        
        .form-control {
            border-radius: 8px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--admin-accent);
            box-shadow: 0 0 0 0.25rem rgba(211, 47, 47, 0.1);
        }
        
        .footer {
            text-align: center;
            margin-top: 3rem;
            padding: 2rem 0;
            color: var(--text-light);
            font-size: 0.9rem;
            position: relative;
        }
        
        .footer:before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 200px;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(0,0,0,0.1), transparent);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .page-container {
                margin-top: 70px;
            }
            
            .table-responsive {
                border-radius: 12px;
            }
        }
    </style>
</head>
<body>
    <!-- Admin Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="AdminDashboard.php">
                <i class="fas fa-user-shield"></i> Manage Users
            </a>
            <div class="d-flex ms-auto">
                <a href="AdminDashboard.php" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container page-container">
        <h1 class="page-title">
            <i class="fas fa-users-cog"></i> User Management
        </h1>
        
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <?php if ($editingUserId == $user['UserID']): ?>
                                <form method="post" action="ManageUsers.php">
                                    <td><?php echo htmlspecialchars($user['UserID']); ?></td>
                                    <td>
                                        <input type="text" name="fullName" class="form-control" 
                                            value="<?php echo htmlspecialchars($user['FullName']); ?>">
                                    </td>
                                    <td>
                                        <input type="email" name="email" class="form-control" 
                                            value="<?php echo htmlspecialchars($user['Email']); ?>">
                                    </td>
                                    <td>
                                        <input type="tel" name="phone" class="form-control" 
                                            value="<?php echo htmlspecialchars($user['PhoneNo']); ?>">
                                    </td>
                                    <td>
                                        <input type="text" name="city" class="form-control" 
                                            value="<?php echo htmlspecialchars($user['City']); ?>">
                                    </td>
                                    <td class="d-flex gap-2">
                                        <input type="hidden" name="userId" value="<?php echo $user['UserID']; ?>">
                                        <input type="hidden" name="action" value="update">
                                        <button type="submit" class="btn btn-action btn-update">
                                            <i class="fas fa-check"></i> Update
                                        </button>
                                        <a href="ManageUsers.php" class="btn btn-action btn-cancel">
                                            <i class="fas fa-times"></i> Cancel
                                        </a>
                                    </td>
                                </form>
                            <?php else: ?>
                                <td><?php echo htmlspecialchars($user['UserID']); ?></td>
                                <td><?php echo htmlspecialchars($user['FullName']); ?></td>
                                <td><?php echo htmlspecialchars($user['Email']); ?></td>
                                <td><?php echo htmlspecialchars($user['PhoneNo']); ?></td>
                                <td><?php echo htmlspecialchars($user['City']); ?></td>
                                <td class="d-flex gap-2">
                                    <a href="ManageUsers.php?edit=<?php echo $user['UserID']; ?>" class="btn btn-action btn-edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form method="post" action="ManageUsers.php" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                        <input type="hidden" name="userId" value="<?php echo $user['UserID']; ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <button type="submit" class="btn btn-action btn-delete">
                                            <i class="fas fa-trash-alt"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Consistent Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 <strong style="color: var(--admin-accent);">Masjid Dekho</strong>. Admin Control Panel</p>
            <div class="mt-3">
                <a href="#" class="text-decoration-none me-3" style="color: var(--admin-accent);">Help</a>
                <a href="#" class="text-decoration-none me-3" style="color: var(--admin-accent);">Support</a>
                <a href="#" class="text-decoration-none" style="color: var(--admin-accent);">Logout</a>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>