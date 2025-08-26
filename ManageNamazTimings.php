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

$message = "";
$selectedMasjid = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['submit'])) {
        $masjidId = $_POST['masjid'];
        $fajr = $_POST['fajr'];
        $dhuhr = $_POST['dhuhr'];
        $asr = $_POST['asr'];
        $maghrib = $_POST['maghrib'];
        $isha = $_POST['isha'];
        $jummah = $_POST['jummah'];
        
        // Check if timings already exist for this masjid
        $checkQuery = "SELECT COUNT(*) as count FROM NamazTime WHERE MasjidID = ?";
        $stmt = $conn->prepare($checkQuery);
        $stmt->bind_param("i", $masjidId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row['count'] > 0) {
            // Update existing record
            $query = "UPDATE NamazTime SET Fajr=?, Dhuhr=?, Asr=?, Maghrib=?, Isha=?, Jummah=? WHERE MasjidID=?";
        } else {
            // Insert new record
            $query = "INSERT INTO NamazTime (Fajr, Dhuhr, Asr, Maghrib, Isha, Jummah, MasjidID) VALUES (?, ?, ?, ?, ?, ?, ?)";
        }
        
        $stmt = $conn->prepare($query);
        if ($row['count'] > 0) {
            $stmt->bind_param("ssssssi", $fajr, $dhuhr, $asr, $maghrib, $isha, $jummah, $masjidId);
        } else {
            $stmt->bind_param("ssssssi", $fajr, $dhuhr, $asr, $maghrib, $isha, $jummah, $masjidId);
        }
        
        if ($stmt->execute()) {
            $message = "Namaz timings updated successfully!";
        } else {
            $message = "Error updating namaz timings: " . $conn->error;
        }
    }
}

// Get all masjids for dropdown
$masjids = array();
$query = "SELECT MasjidID, Name, Area, City FROM Masjid";
$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    $masjids[] = $row;
}

// If masjid is selected, get its current timings
$currentTimings = array();
if (isset($_POST['masjid']) || isset($_GET['masjid'])) {
    $selectedMasjidId = isset($_POST['masjid']) ? $_POST['masjid'] : $_GET['masjid'];
    
    // Get masjid info
    foreach ($masjids as $masjid) {
        if ($masjid['MasjidID'] == $selectedMasjidId) {
            $selectedMasjid = $masjid['Name'] . " - " . $masjid['Area'] . ", " . $masjid['City'];
            break;
        }
    }
    
    // Get timings
    $query = "SELECT * FROM NamazTime WHERE MasjidID = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $selectedMasjidId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $currentTimings = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Namaz Timings | Masjid Dekho Admin</title>
    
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
        }
        
        body {
            font-family: 'Poppins', 'Noto Nastaliq Urdu', sans-serif;
            background: linear-gradient(135deg, #f8f9ff 0%, #e8f4ff 100%);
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
        
        .form-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            margin: 6rem auto 3rem;
            max-width: 700px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-top: 4px solid var(--admin-accent);
        }
        
        .page-header {
            font-weight: 700;
            color: var(--admin-accent);
            margin-bottom: 2rem;
            text-align: center;
            position: relative;
        }
        
        .page-header:after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--admin-accent), #f44336);
            border-radius: 2px;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            height: 50px;
            border-radius: 10px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            padding: 0.5rem 1.5rem;
            margin-bottom: 1.2rem;
            background: rgba(255, 255, 255, 0.8);
        }
        
        .form-control:focus {
            border-color: var(--admin-accent);
            box-shadow: 0 0 0 0.25rem rgba(211, 47, 47, 0.1);
        }
        
        .btn-submit {
            background: linear-gradient(45deg, var(--accent-color), #3aa888);
            border: none;
            height: 50px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 195, 161, 0.3);
        }
        
        .masjid-info {
            color: var(--secondary-color);
            font-weight: 600;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: rgba(74, 111, 165, 0.1);
            border-radius: 10px;
            text-align: center;
        }
        
        .namaz-time-group {
            margin-bottom: 1.5rem;
        }
        
        .namaz-icon {
            color: var(--accent-color);
            margin-right: 10px;
            font-size: 1.2rem;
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
            .form-container {
                margin: 5rem auto 2rem;
                padding: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Admin Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="AdminDashboard.php">
                <i class="fas fa-clock"></i> Namaz Timings
            </a>
            <div class="d-flex ms-auto">
                <a href="AdminDashboard.php" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </nav>

    <form method="post" action="ManageNamazTimings.php">
        <div class="container">
            <div class="form-container">
                <h1 class="page-header">
                    <i class="fas fa-mosque"></i> Manage Namaz Timings
                </h1>
                
                <div class="form-group">
                    <label class="form-label">Select Masjid</label>
                    <select name="masjid" id="masjid" class="form-control" onchange="this.form.submit()">
                        <option value="">Select Masjid</option>
                        <?php foreach ($masjids as $masjid): ?>
                            <option value="<?php echo $masjid['MasjidID']; ?>" 
                                <?php echo (isset($_POST['masjid']) && $_POST['masjid'] == $masjid['MasjidID']) || 
                                          (isset($_GET['masjid']) && $_GET['masjid'] == $masjid['MasjidID']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($masjid['Name'] . " - " . $masjid['Area'] . ", " . $masjid['City']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <?php if (!empty($selectedMasjid)): ?>
                    <div class="masjid-info">
                        <?php echo htmlspecialchars($selectedMasjid); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($message)): ?>
                    <div class="alert alert-info">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="namaz-time-group">
                            <label class="form-label"><i class="fas fa-sun namaz-icon"></i>Fajr</label>
                            <input type="time" name="fajr" class="form-control" 
                                value="<?php echo isset($currentTimings['Fajr']) ? htmlspecialchars($currentTimings['Fajr']) : ''; ?>">
                        </div>
                        
                        <div class="namaz-time-group">
                            <label class="form-label"><i class="fas fa-sun namaz-icon"></i>Dhuhr</label>
                            <input type="time" name="dhuhr" class="form-control" 
                                value="<?php echo isset($currentTimings['Dhuhr']) ? htmlspecialchars($currentTimings['Dhuhr']) : ''; ?>">
                        </div>
                        
                        <div class="namaz-time-group">
                            <label class="form-label"><i class="fas fa-sun namaz-icon"></i>Asr</label>
                            <input type="time" name="asr" class="form-control" 
                                value="<?php echo isset($currentTimings['Asr']) ? htmlspecialchars($currentTimings['Asr']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="namaz-time-group">
                            <label class="form-label"><i class="fas fa-moon namaz-icon"></i>Maghrib</label>
                            <input type="time" name="maghrib" class="form-control" 
                                value="<?php echo isset($currentTimings['Maghrib']) ? htmlspecialchars($currentTimings['Maghrib']) : ''; ?>">
                        </div>
                        
                        <div class="namaz-time-group">
                            <label class="form-label"><i class="fas fa-moon namaz-icon"></i>Isha</label>
                            <input type="time" name="isha" class="form-control" 
                                value="<?php echo isset($currentTimings['Isha']) ? htmlspecialchars($currentTimings['Isha']) : ''; ?>">
                        </div>
                        
                        <div class="namaz-time-group">
                            <label class="form-label"><i class="fas fa-star namaz-icon"></i>Jummah</label>
                            <input type="time" name="jummah" class="form-control" 
                                value="<?php echo isset($currentTimings['Jummah']) ? htmlspecialchars($currentTimings['Jummah']) : ''; ?>">
                        </div>
                    </div>
                </div>
                
                <div class="d-grid mt-4">
                    <button type="submit" name="submit" class="btn btn-submit">Update Timings</button>
                </div>
            </div>
        </div>

        <!-- Consistent Footer -->
        <footer class="footer">
            <div class="container">
                <p>&copy; 2025 <strong style="color: var(--admin-accent);">Masjid Dekho</strong>. Admin Control Panel</p>
                <div class="mt-3">
                    <a href="#" class="text-decoration-none me-3" style="color: var(--admin-accent);">Help</a>
                    <a href="#" class="text-decoration-none me-3" style="color: var(--admin-accent);">Support</a>
                    <a href="Logout.php" class="text-decoration-none" style="color: var(--admin-accent);">Logout</a>
                </div>
            </div>
        </footer>
    </form>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>