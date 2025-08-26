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

// Get search parameters from URL
$city = isset($_GET['city']) ? $_GET['city'] : null;
$area = isset($_GET['area']) ? $_GET['area'] : null;
$state = isset($_GET['state']) ? $_GET['state'] : null;
$name = isset($_GET['name']) ? $_GET['name'] : null;

// Prepare and execute query
$query = "SELECT m.*, n.Fajr, n.Dhuhr, n.Asr, n.Maghrib, n.Isha, n.Jummah 
          FROM Masjid m
          LEFT JOIN NamazTime n ON m.MasjidID = n.MasjidID
          WHERE (? IS NULL OR m.City = ?)
          AND (? IS NULL OR m.Area = ?)
          AND (? IS NULL OR m.State = ?)
          AND (? IS NULL OR m.Name LIKE ?)";

$stmt = $conn->prepare($query);

// Bind parameters
$stmt->bind_param("ssssssss", 
    $city, $city,
    $area, $area,
    $state, $state,
    $name, $name
);

// Execute query
$stmt->execute();
$result = $stmt->get_result();
$masjids = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masjid Dekho | View Masjid Details</title>
    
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
            --light-accent: #dbf4a7;
            --background-light: #f8f9ff;
            --text-dark: #2b2d42;
            --text-light: #6c757d;
        }
        
        body {
            font-family: 'Poppins', 'Noto Nastaliq Urdu', sans-serif;
            background: var(--background-light);
            min-height: 100vh;
            color: var(--text-dark);
            background-image: linear-gradient(135deg, #f8f9ff 0%, #e8f4ff 100%);
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 0.8rem 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary-color) !important;
            display: flex;
            align-items: center;
        }
        
        .navbar-brand i {
            margin-right: 10px;
            font-size: 1.8rem;
            color: var(--accent-color);
        }
        
        .nav-btn {
            border-radius: 8px;
            padding: 0.5rem 1.2rem;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-left: 10px;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            border: none;
            box-shadow: 0 4px 15px rgba(74, 111, 165, 0.3);
        }
        
        .btn-accent {
            background: linear-gradient(45deg, var(--accent-color), #3aa888);
            color: white;
            border: none;
        }
        
        .masjid-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .masjid-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.12);
        }
        
        .masjid-title {
            font-weight: 700;
            color: var(--secondary-color);
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 10px;
        }
        
        .masjid-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-color), var(--light-accent));
            border-radius: 2px;
        }
        
        .masjid-info {
            font-size: 1rem;
            margin-bottom: 1.5rem;
            color: var(--text-dark);
        }
        
        .namaz-time .col {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 12px;
            margin: 0.3rem;
            padding: 1rem 0.5rem;
            font-weight: 600;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .namaz-time i {
            color: var(--accent-color);
            margin-bottom: 0.5rem;
            font-size: 1.2rem;
        }
        
        .btn-direction {
            background: linear-gradient(45deg, var(--secondary-color), #0d4b75);
            color: white;
            font-weight: 600;
            border: none;
            box-shadow: 0 4px 12px rgba(22, 96, 136, 0.3);
        }
        
        .btn-direction:hover {
            background: linear-gradient(45deg, #0d4b75, var(--secondary-color));
            color: white;
        }
        
        .page-title {
            font-weight: 700;
            color: var(--secondary-color);
            margin: 2rem 0 3rem;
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
            background: linear-gradient(90deg, var(--accent-color), var(--light-accent));
            border-radius: 2px;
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
            .masjid-card {
                padding: 1.5rem;
            }
            
            .namaz-time .col {
                margin-bottom: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar (consistent with Home.php) -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="Home.php">
                <i class="fas fa-mosque"></i> Masjid Dekho
            </a>
            
            <div class="d-flex ms-auto">
                <a href="UserLogin.php" class="btn btn-accent nav-btn">
                    <i class="fas fa-home"></i> My Masjid
                </a>
                <a href="AdminLogin.php" class="btn btn-primary nav-btn">
                    <i class="fas fa-user-shield"></i> Admin
                </a>
                 <a href="ImamLogin.php" class="btn btn-primary nav-btn">
                        <i class="fas fa-user-shield"></i> Imam
                    </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <h1 class="page-title">Masjid Details</h1>
        
        <?php if (count($masjids) > 0): ?>
            <?php foreach ($masjids as $masjid): ?>
                <div class="masjid-card">
                    <h3 class="masjid-title">
                        <i class="fas fa-mosque"></i> <?php echo htmlspecialchars($masjid['Name']); ?>
                    </h3>
                    
                    <p class="masjid-info">
                        <i class="fas fa-map-marker-alt text-danger me-2"></i> 
                        <?php echo htmlspecialchars($masjid['Address']); ?>, 
                        <?php echo htmlspecialchars($masjid['Area']); ?>, 
                        <?php echo htmlspecialchars($masjid['City']); ?>, 
                        <?php echo htmlspecialchars($masjid['State']); ?>
                    </p>

                    <div class="row namaz-time gx-2 gy-3">
                        <div class="col-md-2 col-6">
                            <i class="fas fa-sun"></i><br />
                            Fajr <br /><strong><?php echo htmlspecialchars($masjid['Fajr']); ?></strong>
                        </div>
                        <div class="col-md-2 col-6">
                            <i class="fas fa-sun"></i><br />
                            Dhuhr <br /><strong><?php echo htmlspecialchars($masjid['Dhuhr']); ?></strong>
                        </div>
                        <div class="col-md-2 col-6">
                            <i class="fas fa-sun"></i><br />
                            Asr <br /><strong><?php echo htmlspecialchars($masjid['Asr']); ?></strong>
                        </div>
                        <div class="col-md-2 col-6">
                            <i class="fas fa-moon"></i><br />
                            Maghrib <br /><strong><?php echo htmlspecialchars($masjid['Maghrib']); ?></strong>
                        </div>
                        <div class="col-md-2 col-6">
                            <i class="fas fa-moon"></i><br />
                            Isha <br /><strong><?php echo htmlspecialchars($masjid['Isha']); ?></strong>
                        </div>
                        <div class="col-md-2 col-6">
                            <i class="fas fa-star"></i><br />
                            Jummah <br /><strong><?php echo htmlspecialchars($masjid['Jummah']); ?></strong>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="<?php echo htmlspecialchars($masjid['GoogleMapLink']); ?>" class="btn btn-direction px-4 py-2" target="_blank">
                            <i class="fas fa-directions me-2"></i> Get Directions
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle me-2"></i> No masjids found matching your search criteria.
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer (consistent with Home.php) -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 <strong style="color: var(--secondary-color);">Masjid Dekho</strong>. Connecting communities through faith.</p>
            <div class="mt-3">
                <a href="#" class="text-decoration-none me-3" style="color: var(--accent-color);">About</a>
                <a href="#" class="text-decoration-none me-3" style="color: var(--accent-color);">Contact</a>
                <a href="#" class="text-decoration-none" style="color: var(--accent-color);">Privacy</a>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>