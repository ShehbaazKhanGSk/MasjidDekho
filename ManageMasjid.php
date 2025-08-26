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

// Initialize variables
$message = "";
$messageColor = "text-success"; // Default to success color

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["btnRegister"])) {
    // Get form data
    $name = trim($_POST["txtName"]);
    $address = trim($_POST["txtAddress"]);
    $area = trim($_POST["txtArea"]);
    $city = trim($_POST["txtCity"]);
    $state = trim($_POST["txtState"]);
    $pincode = trim($_POST["txtPincode"]);
    $country = trim($_POST["txtCountry"]);
    $mapLink = trim($_POST["txtMapLink"]);

    // Validate required fields
    if (empty($name) || empty($city) || empty($state) || empty($pincode)) {
        $message = "Please fill all required fields (marked with *)";
        $messageColor = "text-danger";
    } elseif (!preg_match('/^\d{6}$/', $pincode)) {
        $message = "Please enter a valid 6-digit Pincode";
        $messageColor = "text-danger";
    } else {
        // Prepare and execute SQL
        $stmt = $conn->prepare("INSERT INTO Masjid (Name, Address, Area, City, State, Pincode, Country, GoogleMapLink) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $name, $address, $area, $city, $state, $pincode, $country, $mapLink);

        if ($stmt->execute()) {
            $message = "Masjid registered successfully!";
            $messageColor = "text-success";
            
            // Clear form fields
            $_POST = array();
        } else {
            $message = "Error: " . $stmt->error;
            $messageColor = "text-danger";
        }
        
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Masjid | Masjid Dekho Admin</title>
    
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
        
        .form-header {
            font-weight: 700;
            color: var(--admin-accent);
            margin-bottom: 2rem;
            text-align: center;
            position: relative;
        }
        
        .form-header:after {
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
        
        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }
        
        .btn-register {
            background: linear-gradient(45deg, var(--accent-color), #3aa888);
            border: none;
            height: 50px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
            color: white;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 195, 161, 0.3);
            color: white;
        }
        
        .required-field::after {
            content: " *";
            color: var(--admin-accent);
        }
        
        .message {
            text-align: center;
            margin-top: 1.5rem;
            font-weight: 500;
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
    <script>
        function validateForm() {
            const requiredFields = ["txtName", "txtCity", "txtState", "txtPincode"];
            for (let id of requiredFields) {
                const field = document.getElementById(id);
                if (field.value.trim() === "") {
                    alert("Please fill all required fields (marked with *)");
                    field.focus();
                    return false;
                }
            }

            const pin = document.getElementById("txtPincode").value;
            if (!/^\d{6}$/.test(pin)) {
                alert("Please enter a valid 6-digit Pincode.");
                return false;
            }

            return true;
        }
    </script>
</head>
<body>
    <!-- Admin Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="AdminDashboard.php">
                <i class="fas fa-mosque"></i> Masjid Dekho Admin
            </a>
            <div class="d-flex ms-auto">
                <a href="AdminDashboard.php" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </nav>

    <form method="post" action="ManageMasjid.php" onsubmit="return validateForm();">
        <div class="container">
            <div class="form-container">
                <h3 class="form-header">
                    <i class="fas fa-mosque"></i> Register Masjid
                </h3>

                <div class="mb-3">
                    <label class="form-label required-field">Masjid Name</label>
                    <input type="text" id="txtName" name="txtName" class="form-control" placeholder="Enter masjid name" 
                           value="<?php echo isset($_POST['txtName']) ? htmlspecialchars($_POST['txtName']) : ''; ?>" />
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <input type="text" id="txtAddress" name="txtAddress" class="form-control" placeholder="Enter full address" 
                           value="<?php echo isset($_POST['txtAddress']) ? htmlspecialchars($_POST['txtAddress']) : ''; ?>" />
                </div>

                <div class="mb-3">
                    <label class="form-label">Area</label>
                    <input type="text" id="txtArea" name="txtArea" class="form-control" placeholder="Enter area/locality" 
                           value="<?php echo isset($_POST['txtArea']) ? htmlspecialchars($_POST['txtArea']) : ''; ?>" />
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required-field">City</label>
                        <input type="text" id="txtCity" name="txtCity" class="form-control" placeholder="Enter city" 
                               value="<?php echo isset($_POST['txtCity']) ? htmlspecialchars($_POST['txtCity']) : ''; ?>" />
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required-field">State</label>
                        <input type="text" id="txtState" name="txtState" class="form-control" placeholder="Enter state" 
                               value="<?php echo isset($_POST['txtState']) ? htmlspecialchars($_POST['txtState']) : ''; ?>" />
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required-field">Pincode</label>
                        <input type="text" id="txtPincode" name="txtPincode" class="form-control" placeholder="6-digit pincode" maxlength="6" 
                               value="<?php echo isset($_POST['txtPincode']) ? htmlspecialchars($_POST['txtPincode']) : ''; ?>" />
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Country</label>
                        <input type="text" id="txtCountry" name="txtCountry" class="form-control" value="India" readonly />
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Google Map Link</label>
                    <textarea id="txtMapLink" name="txtMapLink" class="form-control" rows="3" 
                              placeholder="Paste Google Maps embed link or URL"><?php echo isset($_POST['txtMapLink']) ? htmlspecialchars($_POST['txtMapLink']) : ''; ?></textarea>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" name="btnRegister" class="btn btn-register">Register Masjid</button>
                </div>

                <?php if (!empty($message)): ?>
                    <div class="message <?php echo $messageColor; ?>"><?php echo $message; ?></div>
                <?php endif; ?>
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
    </form>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>