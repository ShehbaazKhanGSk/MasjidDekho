<?php
// Database configuration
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

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        $masjidId = $_POST['masjidId'];
        
        switch ($_POST['action']) {
            case 'update':
                $name = $_POST['name'];
                $address = $_POST['address'];
                $city = $_POST['city'];
                $state = $_POST['state'];
                $country = $_POST['country'];
                $mapLink = $_POST['mapLink'];
                
                $stmt = $conn->prepare("UPDATE Masjid SET Name=?, Address=?, City=?, State=?, Country=?, GoogleMapLink=? WHERE MasjidID=?");
                $stmt->bind_param("ssssssi", $name, $address, $city, $state, $country, $mapLink, $masjidId);
                $stmt->execute();
                $stmt->close();
                break;
                
            case 'delete':
                $stmt = $conn->prepare("DELETE FROM Masjid WHERE MasjidID=?");
                $stmt->bind_param("i", $masjidId);
                $stmt->execute();
                $stmt->close();
                break;
        }
        
        // Redirect to avoid form resubmission
        header("Location: ViewAllMasjids.php");
        exit();
    }
}

// Get all masjids from database
$sql = "SELECT * FROM Masjid";
$result = $conn->query($sql);
$masjids = $result->fetch_all(MYSQLI_ASSOC);

$conn->close();

// Check if we're editing a specific masjid
$editId = isset($_GET['edit']) ? $_GET['edit'] : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masjid Directory | Masjid Dekho</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Noto+Nastaliq+Urdu&display=swap" rel="stylesheet" />
    
    <style>
        :root {
            --primary-color: #4a6fa5;
            --secondary-color: #166088;
            --accent-color: #4fc3a1;
            --text-dark: #2b2d42;
            --text-light: #6c757d;
        }
        
        body {
            font-family: 'Poppins', 'Noto Nastaliq Urdu', sans-serif;
            background: linear-gradient(135deg, #f8f9ff 0%, #e8f4ff 100%);
            min-height: 100vh;
            color: var(--text-dark);
        }
        
        .navbar {
            background: var(--primary-color);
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
            margin-top: 6rem;
            margin-bottom: 3rem;
        }
        
        .page-title {
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 2.5rem;
            text-align: center;
            position: relative;
        }
        
        .page-title:after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--accent-color), var(--secondary-color));
            border-radius: 2px;
        }
        
        .table-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .table {
            border-radius: 12px;
            overflow: hidden;
        }
        
        .table thead th {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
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
            padding: 0.5rem 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            margin-right: 0.5rem;
        }
        
        .btn-view {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
        }
        
        .btn-edit {
            background: linear-gradient(45deg, #ffc107, #ffab00);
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
            margin-bottom: 0;
        }
        
        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.25rem rgba(79, 195, 161, 0.25);
        }
        
        .map-link {
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
        }
        
        .map-link:hover {
            text-decoration: underline;
            color: var(--secondary-color);
        }
        
        .footer {
            text-align: center;
            margin-top: 5rem;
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
                margin-top: 5rem;
            }
            
            .table-responsive {
                border-radius: 12px;
            }
            
            .btn-action {
                margin-bottom: 0.5rem;
                margin-right: 0;
                width: 100%;
            }
            
            .d-flex {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="AdminDashboard.php">
                <i class="fas fa-mosque"></i> Masjid Dekho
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
            <i class="fas fa-list"></i> Masjid Directory
        </h1>
        
        <div class="table-container">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Address</th>
                            <th>City</th>
                            <th>State</th>
                            <th>Country</th>
                            <th>Google Map</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($masjids as $masjid): ?>
                            <?php if ($editId == $masjid['MasjidID']): ?>
                                <!-- Edit Form -->
                                <tr>
                                    <form method="post" action="ViewAllMasjids.php">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="masjidId" value="<?php echo $masjid['MasjidID']; ?>">
                                        
                                        <td><input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($masjid['Name']); ?>"></td>
                                        <td><input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($masjid['Address']); ?>"></td>
                                        <td><input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($masjid['City']); ?>"></td>
                                        <td><input type="text" name="state" class="form-control" value="<?php echo htmlspecialchars($masjid['State']); ?>"></td>
                                        <td><input type="text" name="country" class="form-control" value="<?php echo htmlspecialchars($masjid['Country']); ?>"></td>
                                        <td><input type="text" name="mapLink" class="form-control" value="<?php echo htmlspecialchars($masjid['GoogleMapLink']); ?>"></td>
                                        <td class="d-flex">
                                            <button type="submit" class="btn btn-action btn-update">
                                                <i class="fas fa-check"></i> Update
                                            </button>
                                            <a href="ViewAllMasjids.php" class="btn btn-action btn-cancel">
                                                <i class="fas fa-times"></i> Cancel
                                            </a>
                                        </td>
                                    </form>
                                </tr>
                            <?php else: ?>
                                <!-- Display Row -->
                                <tr>
                                    <td><?php echo htmlspecialchars($masjid['Name']); ?></td>
                                    <td><?php echo htmlspecialchars($masjid['Address']); ?></td>
                                    <td><?php echo htmlspecialchars($masjid['City']); ?></td>
                                    <td><?php echo htmlspecialchars($masjid['State']); ?></td>
                                    <td><?php echo htmlspecialchars($masjid['Country']); ?></td>
                                    <td>
                                        <a href="<?php echo htmlspecialchars($masjid['GoogleMapLink']); ?>" target="_blank" class="map-link">
                                            <i class="fas fa-map-marker-alt"></i> View
                                        </a>
                                    </td>
                                    <td class="d-flex">
                                        <a href="ViewAllMasjids.php?edit=<?php echo $masjid['MasjidID']; ?>" class="btn btn-action btn-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form method="post" action="ViewAllMasjids.php" onsubmit="return confirm('Are you sure you want to delete this masjid?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="masjidId" value="<?php echo $masjid['MasjidID']; ?>">
                                            <button type="submit" class="btn btn-action btn-delete">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Consistent Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 <strong style="color: var(--primary-color);">Masjid Dekho</strong>. All Masjids Directory</p>
            <div class="mt-3">
                <a href="#" class="text-decoration-none me-3" style="color: var(--primary-color);">About</a>
                <a href="#" class="text-decoration-none me-3" style="color: var(--primary-color);">Contact</a>
                <a href="#" class="text-decoration-none" style="color: var(--primary-color);">Privacy</a>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>