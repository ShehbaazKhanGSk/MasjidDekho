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

// Check if user is logged in
if (!isset($_SESSION['UserID'])) {
    header("Location: UserLogin.php");
    exit();
}

$userId = $_SESSION['UserID'];
$selectedCity = isset($_POST['ddlCity']) ? $_POST['ddlCity'] : '';
$selectedArea = isset($_POST['ddlArea']) ? $_POST['ddlArea'] : '';

// Load cities for dropdown
$cities = array();
$cityQuery = "SELECT DISTINCT City FROM Masjid";
$result = $conn->query($cityQuery);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $cities[] = $row['City'];
    }
}

// Load areas based on selected city
$areas = array();
if (!empty($selectedCity)) {
    $areaQuery = "SELECT DISTINCT Area FROM Masjid WHERE City = ?";
    $stmt = $conn->prepare($areaQuery);
    $stmt->bind_param("s", $selectedCity);
    $stmt->execute();
    $result = $stmt->get_result();
    while($row = $result->fetch_assoc()) {
        $areas[] = $row['Area'];
    }
}

// Load masjids based on selected city and area
$masjids = array();
if (!empty($selectedCity) && !empty($selectedArea)) {
    $query = "SELECT M.MasjidID, M.Name, M.Address,
                     IFNULL(P.IsEnabled, 0) AS IsEnabled
              FROM Masjid M
              LEFT JOIN MasjidNotificationPreference P 
                  ON M.MasjidID = P.MasjidID AND P.UserID = ?
              WHERE M.City = ? AND M.Area = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iss", $userId, $selectedCity, $selectedArea);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while($row = $result->fetch_assoc()) {
        $masjids[] = $row;
    }
}

// Handle toggle action
if (isset($_POST['toggleMasjid'])) {
    $masjidId = $_POST['masjidId'];
    
    // Check if preference exists
    $checkQuery = "SELECT COUNT(*) as count FROM MasjidNotificationPreference 
                   WHERE UserID = ? AND MasjidID = ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("ii", $userId, $masjidId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    if ($row['count'] > 0) {
        // Toggle existing preference
        $toggleQuery = "UPDATE MasjidNotificationPreference 
                        SET IsEnabled = 1 - IsEnabled 
                        WHERE UserID = ? AND MasjidID = ?";
        $stmt = $conn->prepare($toggleQuery);
        $stmt->bind_param("ii", $userId, $masjidId);
        $stmt->execute();
    } else {
        // Insert new preference
        $insertQuery = "INSERT INTO MasjidNotificationPreference(UserID, MasjidID, IsEnabled) 
                        VALUES (?, ?, 1)";
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param("ii", $userId, $masjidId);
        $stmt->execute();
    }
    
    // Reload the page to reflect changes
    header("Location: MasjidByNamazONOFF.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Masjid Notifications | Masjid Dekho</title>
    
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
            background: linear-gradient(135deg, #f8f9ff 0%, #e8f4ff 100%);
            min-height: 100vh;
            color: var(--text-dark);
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
        
        .page-container {
            margin-top: 6rem;
            margin-bottom: 3rem;
        }
        
        .page-title {
            font-weight: 700;
            color: var(--secondary-color);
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
            background: linear-gradient(90deg, var(--accent-color), var(--light-accent));
            border-radius: 2px;
        }
        
        .filter-row {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .form-select {
            height: 50px;
            border-radius: 10px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            padding: 0.5rem 1.5rem;
            background: rgba(255, 255, 255, 0.8);
        }
        
        .form-select:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.25rem rgba(79, 195, 161, 0.25);
        }
        
        .masjid-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        
        .masjid-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .masjid-name {
            font-weight: 700;
            color: var(--secondary-color);
            margin-bottom: 0.5rem;
        }
        
        .masjid-address {
            color: var(--text-light);
            font-size: 0.9rem;
        }
        
        .btn-toggle {
            border: none;
            border-radius: 10px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            min-width: 100px;
            text-align: center;
        }
        
        .btn-toggle.on {
            background: linear-gradient(45deg, var(--accent-color), #3aa888);
            color: white;
        }
        
        .btn-toggle.off {
            background: linear-gradient(45deg, #6c757d, #5a6268);
            color: white;
        }
        
        .btn-toggle:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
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
            
            .filter-row {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Consistent Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="Home.php">
                <i class="fas fa-mosque"></i> Masjid Dekho
            </a>
            
            <div class="d-flex ms-auto">
                <a href="Home.php" class="btn btn-outline-primary nav-btn">
                    <i class="fas fa-search"></i> Find Masjid
                </a>
                <a href="AdminLogin.php" class="btn btn-primary nav-btn ms-2">
                    <i class="fas fa-user-shield"></i> Admin
                </a>
            </div>
        </div>
    </nav>

    <form method="post" action="MasjidByNamazONOFF.php">
        <div class="container page-container">
            <h1 class="page-title">
                <i class="fas fa-bell"></i> My Masjid Notifications
            </h1>
            
            <div class="filter-row">
                <div class="row g-3">
                    <div class="col-md-6">
                        <select name="ddlCity" id="ddlCity" class="form-select" onchange="this.form.submit()">
                            <option value="">Select City</option>
                            <?php foreach ($cities as $city): ?>
                                <option value="<?php echo htmlspecialchars($city); ?>" <?php echo ($selectedCity == $city) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($city); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <select name="ddlArea" id="ddlArea" class="form-select" onchange="this.form.submit()" <?php echo empty($selectedCity) ? 'disabled' : ''; ?>>
                            <option value="">Select Area</option>
                            <?php foreach ($areas as $area): ?>
                                <option value="<?php echo htmlspecialchars($area); ?>" <?php echo ($selectedArea == $area) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($area); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            
            <?php foreach ($masjids as $masjid): ?>
                <div class="masjid-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="masjid-name">
                                <i class="fas fa-mosque text-primary"></i> <?php echo htmlspecialchars($masjid['Name']); ?>
                            </h4>
                            <p class="masjid-address mb-0">
                                <i class="fas fa-map-marker-alt text-danger me-1"></i> <?php echo htmlspecialchars($masjid['Address']); ?>
                            </p>
                        </div>
                        <button type="submit" name="toggleMasjid" class="btn-toggle <?php echo $masjid['IsEnabled'] ? 'on' : 'off'; ?>">
                            <?php echo $masjid['IsEnabled'] ? 'ON' : 'OFF'; ?>
                        </button>
                        <input type="hidden" name="masjidId" value="<?php echo $masjid['MasjidID']; ?>">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Consistent Footer -->
        <footer class="footer">
            <div class="container">
                <p>&copy; 2025 <strong style="color: var(--secondary-color);">Masjid Dekho</strong>. Personalized prayer notifications.</p>
                <div class="mt-3">
                    <a href="#" class="text-decoration-none me-3" style="color: var(--accent-color);">About</a>
                    <a href="#" class="text-decoration-none me-3" style="color: var(--accent-color);">Contact</a>
                    <a href="#" class="text-decoration-none" style="color: var(--accent-color);">Privacy</a>
                </div>
            </div>
        </footer>
    </form>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Enable area dropdown when city is selected
        document.getElementById('ddlCity').addEventListener('change', function() {
            document.getElementById('ddlArea').disabled = this.value === '';
        });
    </script>
</body>
</html>