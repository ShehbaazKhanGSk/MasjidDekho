<?php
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

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName = $_POST['fullName'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $masjidID = $_POST['masjid'];
    
    // Check if email exists
    $checkQuery = "SELECT COUNT(*) as count FROM Imam WHERE Email = ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    if ($row['count'] > 0) {
        $error = "This email is already registered.";
    } else {
        // Hash password
        $hashedPassword = hash('sha256', $password);
        
        // Insert Imam
        $insertQuery = "INSERT INTO Imam (FullName, Email, PasswordHash, MasjidID, PhoneNumber) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param("sssis", $fullName, $email, $hashedPassword, $masjidID, $phone);
        
        if ($stmt->execute()) {
            $success = "Imam registered successfully.";
            // Clear form
            $fullName = $email = $phone = $password = "";
            $_POST = array();
        } else {
            $error = "Error registering imam: " . $conn->error;
        }
    }
}

// Load states for dropdown
$states = array();
$stateQuery = "SELECT DISTINCT State FROM Masjid ORDER BY State";
$result = $conn->query($stateQuery);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $states[] = $row['State'];
    }
}

// Handle AJAX requests for cascading dropdowns
if (isset($_GET['action'])) {
    header('Content-Type: application/json');
    
    if ($_GET['action'] == 'getCities' && isset($_GET['state'])) {
        $state = $_GET['state'];
        $cities = array();
        $cityQuery = "SELECT DISTINCT City FROM Masjid WHERE State = ? ORDER BY City";
        $stmt = $conn->prepare($cityQuery);
        $stmt->bind_param("s", $state);
        $stmt->execute();
        $result = $stmt->get_result();
        while($row = $result->fetch_assoc()) {
            $cities[] = $row['City'];
        }
        echo json_encode($cities);
        exit;
    }
    
    if ($_GET['action'] == 'getAreas' && isset($_GET['state']) && isset($_GET['city'])) {
        $state = $_GET['state'];
        $city = $_GET['city'];
        $areas = array();
        $areaQuery = "SELECT DISTINCT Area FROM Masjid WHERE State = ? AND City = ? ORDER BY Area";
        $stmt = $conn->prepare($areaQuery);
        $stmt->bind_param("ss", $state, $city);
        $stmt->execute();
        $result = $stmt->get_result();
        while($row = $result->fetch_assoc()) {
            $areas[] = $row['Area'];
        }
        echo json_encode($areas);
        exit;
    }
    
    if ($_GET['action'] == 'getMasjids' && isset($_GET['state']) && isset($_GET['city']) && isset($_GET['area'])) {
        $state = $_GET['state'];
        $city = $_GET['city'];
        $area = $_GET['area'];
        $masjids = array();
        $masjidQuery = "SELECT MasjidID, Name FROM Masjid WHERE State = ? AND City = ? AND Area = ?";
        $stmt = $conn->prepare($masjidQuery);
        $stmt->bind_param("sss", $state, $city, $area);
        $stmt->execute();
        $result = $stmt->get_result();
        while($row = $result->fetch_assoc()) {
            $masjids[] = $row;
        }
        echo json_encode($masjids);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register Imam | Masjid Dekho Admin</title>
    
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
            --imam-accent: #6f42c1;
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
            background: var(--imam-accent);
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
        
        .register-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            margin: 6rem auto 3rem;
            max-width: 600px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-top: 4px solid var(--imam-accent);
        }
        
        .page-title {
            font-weight: 700;
            color: var(--imam-accent);
            margin-bottom: 2rem;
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
            background: linear-gradient(90deg, var(--imam-accent), #5a32a3);
            border-radius: 2px;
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
            border-color: var(--imam-accent);
            box-shadow: 0 0 0 0.25rem rgba(111, 66, 193, 0.1);
        }
        
        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }
        
        .btn-register {
            background: linear-gradient(45deg, var(--imam-accent), #5a32a3);
            border: none;
            height: 50px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(111, 66, 193, 0.3);
        }
        
        .input-icon {
            position: relative;
        }
        
        .input-icon i {
            position: absolute;
            left: 15px;
            top: 15px;
            color: var(--imam-accent);
        }
        
        .input-icon input, .input-icon select {
            padding-left: 45px;
        }
        
        .validation-error {
            color: #dc3545;
            font-size: 0.85rem;
            margin-top: -0.5rem;
            margin-bottom: 1rem;
            display: block;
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
            .register-container {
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
                <i class="fas fa-user-shield"></i> Register Imam
            </a>
            <div class="d-flex ms-auto">
                <a href="AdminDashboard.php" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </nav>

    <form id="form1" method="post" action="RegisterImam.php" onsubmit="return validateForm()">
        <div class="container">
            <div class="register-container">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if (isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <h1 class="page-title">
                    <i class="fas fa-user-plus"></i> Register New Imam
                </h1>
                
                <div class="input-icon mb-4">
                    <i class="fas fa-user"></i>
                    <input type="text" id="fullName" name="fullName" class="form-control" 
                        placeholder="Full Name" value="<?php echo isset($_POST['fullName']) ? htmlspecialchars($_POST['fullName']) : ''; ?>" />
                    <span id="errFullName" class="validation-error"></span>
                </div>
                
                <div class="input-icon mb-4">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" name="email" class="form-control" 
                        placeholder="Email Address" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" />
                    <span id="errEmail" class="validation-error"></span>
                </div>
                
                <div class="input-icon mb-4">
                    <i class="fas fa-phone"></i>
                    <input type="text" id="phone" name="phone" class="form-control" 
                        placeholder="Phone Number" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" />
                    <span id="errPhone" class="validation-error"></span>
                </div>
                
                <div class="input-icon mb-4">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" class="form-control" 
                        placeholder="Password" />
                    <span id="errPassword" class="validation-error"></span>
                </div>
                
                <!-- Select State -->
                <div class="input-icon mb-4">
                    <i class="fas fa-flag"></i>
                    <select id="state" name="state" class="form-control" onchange="loadCities()">
                        <option value="0">-- Select State --</option>
                        <?php foreach ($states as $state): ?>
                            <option value="<?php echo htmlspecialchars($state); ?>"><?php echo htmlspecialchars($state); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Select City -->
                <div class="input-icon mb-4">
                    <i class="fas fa-city"></i>
                    <select id="city" name="city" class="form-control" onchange="loadAreas()" disabled>
                        <option value="0">-- Select City --</option>
                    </select>
                </div>

                <!-- Select Area -->
                <div class="input-icon mb-4">
                    <i class="fas fa-map-marker-alt"></i>
                    <select id="area" name="area" class="form-control" onchange="loadMasjids()" disabled>
                        <option value="0">-- Select Area --</option>
                    </select>
                </div>

                <!-- Select Masjid -->
                <div class="input-icon mb-4">
                    <i class="fas fa-mosque"></i>
                    <select id="masjid" name="masjid" class="form-control" disabled>
                        <option value="0">-- Select Masjid --</option>
                    </select>
                    <span id="errMasjid" class="validation-error"></span>
                </div>
                
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-register">Register Imam</button>
                </div>
            </div>
        </div>

        <!-- Consistent Footer -->
        <footer class="footer">
            <div class="container">
                <p>&copy; 2025 <strong style="color: var(--imam-accent);">Masjid Dekho</strong>. Admin Control Panel</p>
                <div class="mt-3">
                    <a href="#" class="text-decoration-none me-3" style="color: var(--imam-accent);">Help</a>
                    <a href="#" class="text-decoration-none me-3" style="color: var(--imam-accent);">Support</a>
                    <a href="#" class="text-decoration-none" style="color: var(--imam-accent);">Privacy</a>
                </div>
            </div>
        </footer>
    </form>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function validateForm() {
            let isValid = true;

            // Clear old messages
            document.querySelectorAll(".validation-error").forEach(e => e.innerText = "");

            let fullName = document.getElementById('fullName').value.trim();
            let email = document.getElementById('email').value.trim();
            let phone = document.getElementById('phone').value.trim();
            let password = document.getElementById('password').value.trim();
            let masjid = document.getElementById('masjid').value;

            if (fullName === "") {
                document.getElementById("errFullName").innerText = "Full Name is required";
                isValid = false;
            }

            if (email === "") {
                document.getElementById("errEmail").innerText = "Email is required";
                isValid = false;
            } else if (!/^\S+@\S+\.\S+$/.test(email)) {
                document.getElementById("errEmail").innerText = "Invalid email format";
                isValid = false;
            }

            if (phone === "") {
                document.getElementById("errPhone").innerText = "Phone number is required";
                isValid = false;
            } else if (!/^\d{10}$/.test(phone)) {
                document.getElementById("errPhone").innerText = "Enter valid 10-digit phone number";
                isValid = false;
            }

            if (password === "") {
                document.getElementById("errPassword").innerText = "Password is required";
                isValid = false;
            } else if (password.length < 6) {
                document.getElementById("errPassword").innerText = "Password must be at least 6 characters";
                isValid = false;
            }

            if (masjid === "0") {
                document.getElementById("errMasjid").innerText = "Please select a masjid";
                isValid = false;
            }

            return isValid;
        }

        function loadCities() {
            const stateSelect = document.getElementById('state');
            const citySelect = document.getElementById('city');
            const areaSelect = document.getElementById('area');
            const masjidSelect = document.getElementById('masjid');
            
            if (stateSelect.value === "0") {
                citySelect.innerHTML = '<option value="0">-- Select City --</option>';
                citySelect.disabled = true;
                areaSelect.innerHTML = '<option value="0">-- Select Area --</option>';
                areaSelect.disabled = true;
                masjidSelect.innerHTML = '<option value="0">-- Select Masjid --</option>';
                masjidSelect.disabled = true;
                return;
            }
            
            fetch(`RegisterImam.php?action=getCities&state=${encodeURIComponent(stateSelect.value)}`)
                .then(response => response.json())
                .then(cities => {
                    citySelect.innerHTML = '<option value="0">-- Select City --</option>';
                    cities.forEach(city => {
                        citySelect.innerHTML += `<option value="${city}">${city}</option>`;
                    });
                    citySelect.disabled = false;
                    
                    // Reset dependent dropdowns
                    areaSelect.innerHTML = '<option value="0">-- Select Area --</option>';
                    areaSelect.disabled = true;
                    masjidSelect.innerHTML = '<option value="0">-- Select Masjid --</option>';
                    masjidSelect.disabled = true;
                });
        }

        function loadAreas() {
            const stateSelect = document.getElementById('state');
            const citySelect = document.getElementById('city');
            const areaSelect = document.getElementById('area');
            const masjidSelect = document.getElementById('masjid');
            
            if (citySelect.value === "0") {
                areaSelect.innerHTML = '<option value="0">-- Select Area --</option>';
                areaSelect.disabled = true;
                masjidSelect.innerHTML = '<option value="0">-- Select Masjid --</option>';
                masjidSelect.disabled = true;
                return;
            }
            
            fetch(`RegisterImam.php?action=getAreas&state=${encodeURIComponent(stateSelect.value)}&city=${encodeURIComponent(citySelect.value)}`)
                .then(response => response.json())
                .then(areas => {
                    areaSelect.innerHTML = '<option value="0">-- Select Area --</option>';
                    areas.forEach(area => {
                        areaSelect.innerHTML += `<option value="${area}">${area}</option>`;
                    });
                    areaSelect.disabled = false;
                    
                    // Reset dependent dropdown
                    masjidSelect.innerHTML = '<option value="0">-- Select Masjid --</option>';
                    masjidSelect.disabled = true;
                });
        }

        function loadMasjids() {
            const stateSelect = document.getElementById('state');
            const citySelect = document.getElementById('city');
            const areaSelect = document.getElementById('area');
            const masjidSelect = document.getElementById('masjid');
            
            if (areaSelect.value === "0") {
                masjidSelect.innerHTML = '<option value="0">-- Select Masjid --</option>';
                masjidSelect.disabled = true;
                return;
            }
            
            fetch(`RegisterImam.php?action=getMasjids&state=${encodeURIComponent(stateSelect.value)}&city=${encodeURIComponent(citySelect.value)}&area=${encodeURIComponent(areaSelect.value)}`)
                .then(response => response.json())
                .then(masjids => {
                    masjidSelect.innerHTML = '<option value="0">-- Select Masjid --</option>';
                    masjids.forEach(masjid => {
                        masjidSelect.innerHTML += `<option value="${masjid.MasjidID}">${masjid.Name}</option>`;
                    });
                    masjidSelect.disabled = false;
                });
        }
    </script>
</body>
</html>