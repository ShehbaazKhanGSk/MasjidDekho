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

// Check if imam is logged in
if (!isset($_SESSION['ImamID'])) {
    header("Location: ImamLogin.php");
    exit();
}

// Load imam and masjid data
$imamId = $_SESSION['ImamID'];
$imamName = "";
$masjidName = "";
$masjidAddress = "";
$masjidCity = "";
$masjidState = "";
$googleMapLink = "#";

$query = "SELECT Imam.FullName, Masjid.Name AS MasjidName, Masjid.Address, Masjid.City, Masjid.State, Masjid.GoogleMapLink 
          FROM Imam 
          INNER JOIN Masjid ON Imam.MasjidID = Masjid.MasjidID 
          WHERE Imam.ImamID = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $imamId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $imamName = $row['FullName'];
    $masjidName = $row['MasjidName'];
    $masjidAddress = $row['Address'];
    $masjidCity = $row['City'];
    $masjidState = $row['State'];
    $googleMapLink = $row['GoogleMapLink'];
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: ImamLogin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Imam Dashboard | Masjid Dekho</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Noto+Nastaliq+Urdu&display=swap" rel="stylesheet" />
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4a6fa5;
            --secondary-color: #166088;
            --accent-color: #4fc3a1;
            --imam-accent: #6f42c1;
            --imam-dark: #5a32a3;
            --text-dark: #2b2d42;
            --text-light: #6c757d;
            --light-bg: #f8f9ff;
            --card-bg: rgba(255, 255, 255, 0.95);
        }
        
        body {
            font-family: 'Poppins', 'Noto Nastaliq Urdu', sans-serif;
            background: linear-gradient(135deg, var(--light-bg) 0%, #e8f4ff 100%);
            min-height: 100vh;
            color: var(--text-dark);
            overflow-x: hidden;
        }
        
        /* Modern Glass Navbar */
        .navbar {
            background: rgba(111, 66, 193, 0.9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 0.8rem 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
            color: white !important;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        
        .navbar-brand:hover {
            transform: translateY(-2px);
        }
        
        .navbar-brand i {
            margin-right: 10px;
            font-size: 1.5rem;
        }
        
        /* Main Content */
        .dashboard-container {
            margin-top: 5.5rem;
            margin-bottom: 3rem;
            padding: 0 1rem;
        }
        
        /* Welcome Card with Glass Effect */
        .welcome-card {
            border-radius: 20px;
            border: none;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-bottom: 2.5rem;
            background: var(--card-bg);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.4s ease;
        }
        
        .welcome-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        }
        
        .welcome-header {
            background: linear-gradient(135deg, var(--imam-accent), var(--imam-dark));
            color: white;
            padding: 1.8rem;
            position: relative;
            overflow: hidden;
        }
        
        .welcome-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            transform: rotate(30deg);
        }
        
        .welcome-header h3 {
            position: relative;
            z-index: 1;
            font-weight: 600;
            margin-bottom: 0;
        }
        
        .welcome-header i {
            margin-right: 10px;
            font-size: 1.8rem;
        }
        
        .masjid-details {
            padding: 2.2rem;
        }
        
        /* Modern Table Design */
        .detail-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }
        
        .detail-table th {
            background-color: rgba(111, 66, 193, 0.08);
            color: var(--imam-accent);
            font-weight: 600;
            padding: 12px 20px;
            width: 30%;
            border-radius: 8px 0 0 8px;
        }
        
        .detail-table td {
            background-color: rgba(248, 249, 255, 0.7);
            padding: 12px 20px;
            border-radius: 0 8px 8px 0;
            border-left: 3px solid var(--imam-accent);
        }
        
        .detail-table tr:hover td {
            background-color: rgba(111, 66, 193, 0.05);
            transform: translateX(5px);
            transition: all 0.3s ease;
        }
        
        /* Action Cards */
        .action-cards {
            margin-top: 2.5rem;
        }
        
        .action-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.04);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 100%;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        
        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--imam-accent), var(--imam-dark));
            transition: all 0.3s ease;
        }
        
        .action-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }
        
        .action-card:hover::before {
            height: 8px;
        }
        
        .card-icon {
            font-size: 2.5rem;
            color: var(--imam-accent);
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .action-card:hover .card-icon {
            transform: scale(1.1);
        }
        
        .card-title {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }
        
        .action-card p {
            color: var(--text-light);
            margin-bottom: 1.8rem;
            line-height: 1.6;
        }
        
        .btn-action {
            background: linear-gradient(135deg, var(--imam-accent), var(--imam-dark));
            border: none;
            border-radius: 10px;
            padding: 0.8rem 1.8rem;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-action:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(111, 66, 193, 0.3);
            color: white;
        }
        
        /* Map Link */
        .map-link {
            color: var(--imam-accent);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .map-link:hover {
            color: var(--imam-dark);
            text-decoration: none;
            transform: translateX(5px);
        }
        
        /* Logout Button */
        .btn-logout {
            background: linear-gradient(135deg, #dc3545, #c82333);
            border: none;
            border-radius: 10px;
            padding: 0.8rem 1.8rem;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-logout:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(220, 53, 69, 0.3);
            color: white;
        }
        
        /* Modern Footer */
        .footer {
            text-align: center;
            margin-top: 6rem;
            padding: 3rem 0 2rem;
            color: var(--text-light);
            font-size: 0.9rem;
            position: relative;
        }
        
        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
            max-width: 600px;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(111, 66, 193, 0.3), transparent);
        }
        
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        
        .footer-link {
            color: var(--imam-accent);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .footer-link:hover {
            color: var(--imam-dark);
            transform: translateY(-2px);
        }
        
        /* Floating Elements */
        .floating-elements {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            overflow: hidden;
        }
        
        .floating-element {
            position: absolute;
            border-radius: 50%;
            background: rgba(111, 66, 193, 0.05);
            filter: blur(30px);
        }
        
        /* Responsive adjustments */
        @media (max-width: 992px) {
            .dashboard-container {
                margin-top: 5rem;
            }
            
            .welcome-header h3 {
                font-size: 1.5rem;
            }
        }
        
        @media (max-width: 768px) {
            .dashboard-container {
                margin-top: 4.5rem;
            }
            
            .masjid-details {
                padding: 1.5rem;
            }
            
            .action-card {
                padding: 1.5rem;
            }
            
            .footer-links {
                flex-wrap: wrap;
                gap: 1rem;
            }
        }
        
        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
    </style>
</head>
<body>
    <!-- Floating Background Elements -->
    <div class="floating-elements">
        <div class="floating-element" style="width: 300px; height: 300px; top: 10%; left: 5%; animation: float 8s ease-in-out infinite;"></div>
        <div class="floating-element" style="width: 400px; height: 400px; bottom: 15%; right: 5%; animation: float 10s ease-in-out infinite 2s;"></div>
        <div class="floating-element" style="width: 250px; height: 250px; top: 50%; left: 30%; animation: pulse 6s ease-in-out infinite;"></div>
    </div>

    <!-- Modern Glass Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-mosque"></i> Imam Dashboard
            </a>
            <div class="d-flex">
                <a href="ImamDashboard.php?logout=true" class="btn btn-logout btn-sm">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container dashboard-container">
        <!-- Welcome Card with Animation -->
        <div class="card welcome-card" data-aos="fade-up" data-aos-duration="800">
            <div class="card-header welcome-header text-center">
                <h3><i class="fas fa-user-tie"></i> Welcome, <?php echo htmlspecialchars($imamName); ?></h3>
            </div>
            <div class="card-body masjid-details">
                <h5 class="card-title mb-4"><i class="fas fa-mosque"></i> Masjid Details</h5>
                <table class="detail-table">
                    <tr>
                        <th>Masjid Name</th>
                        <td><?php echo htmlspecialchars($masjidName); ?></td>
                    </tr>
                    <tr>
                        <th>Address</th>
                        <td><?php echo htmlspecialchars($masjidAddress); ?></td>
                    </tr>
                    <tr>
                        <th>City</th>
                        <td><?php echo htmlspecialchars($masjidCity); ?></td>
                    </tr>
                    <tr>
                        <th>State</th>
                        <td><?php echo htmlspecialchars($masjidState); ?></td>
                    </tr>
                    <tr>
                        <th>Google Map</th>
                        <td>
                            <a href="<?php echo htmlspecialchars($googleMapLink); ?>" target="_blank" class="map-link">
                                <i class="fas fa-map-marker-alt"></i> View on Map
                            </a>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Action Cards with Staggered Animation -->
        <div class="row action-cards g-4">
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="action-card">
                    <div class="card-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h5 class="card-title">Namaz Timings</h5>
                    <p>Set and update daily prayer schedules for your masjid with our intuitive interface. Ensure accurate prayer times for your community.</p>
                    <a href="ownmasjid.php" class="btn btn-action">
                        <i class="fas fa-edit"></i> Manage Timings
                    </a>
                </div>
            </div>
            
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                <div class="action-card">
                    <div class="card-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h5 class="card-title">Masjid Events</h5>
                    <p>Create and manage events, lectures, and special programs. Keep your community informed about upcoming activities.</p>
                    <a href="ManageEvents.php" class="btn btn-action">
                        <i class="fas fa-calendar-plus"></i> Manage Events
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modern Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 <strong style="color: var(--imam-accent);">Masjid Dekho</strong>. Imam Portal</p>
            <div class="footer-links">
                <a href="#" class="footer-link">
                    <i class="fas fa-question-circle"></i> Help
                </a>
                <a href="#" class="footer-link">
                    <i class="fas fa-headset"></i> Support
                </a>
                <a href="#" class="footer-link">
                    <i class="fas fa-envelope"></i> Contact
                </a>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize animations
        AOS.init({
            once: true,
            easing: 'ease-out-quart',
        });
        
        // Add hover effect to cards
        document.querySelectorAll('.action-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                const icon = card.querySelector('.card-icon');
                icon.style.transform = 'scale(1.1) rotate(5deg)';
            });
            
            card.addEventListener('mouseleave', () => {
                const icon = card.querySelector('.card-icon');
                icon.style.transform = 'scale(1)';
            });
        });
    </script>
</body>
</html>