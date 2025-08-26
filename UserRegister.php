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
$messageColor = "text-danger"; // Default to error color

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["btnRegister"])) {
    $fullName = trim($_POST["fullName"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = trim($_POST["password"]);
    $address = trim($_POST["address"]);
    $city = trim($_POST["city"]);
    $state = trim($_POST["state"]);
    $pincode = trim($_POST["pincode"]);

    // Validate required fields
    if (empty($fullName) || empty($email) || empty($password)) {
        $message = "Name, Email, and Password are required.";
    } else {
        // Check if email already exists
        $checkEmail = $conn->prepare("SELECT COUNT(*) FROM Users WHERE Email = ?");
        $checkEmail->bind_param("s", $email);
        $checkEmail->execute();
        $checkEmail->bind_result($exists);
        $checkEmail->fetch();
        $checkEmail->close();

        if ($exists > 0) {
            $message = "This email is already registered.";
        } else {
            // Hash the password
            $hashedPassword = hash('sha256', $password);

            // Insert new user
            $stmt = $conn->prepare("INSERT INTO Users (FullName, Email, PhoneNo, PasswordHash, Address, City, State, Pincode) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssss", $fullName, $email, $phone, $hashedPassword, $address, $city, $state, $pincode);

            if ($stmt->execute()) {
                $message = "Registration successful! Redirecting to login...";
                $messageColor = "text-success";
                header("Refresh: 2; URL=UserLogin.php");
            } else {
                $message = "Registration failed. Please try again.";
            }
            $stmt->close();
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>User Registration | Masjid Dekho</title>
    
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
        
        .navbar-brand i {
            margin-right: 10px;
            font-size: 1.8rem;
            color: var(--accent-color);
        }
        
        .register-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            margin: 6rem auto 3rem;
            max-width: 700px;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .page-title {
            font-weight: 700;
            color: var(--secondary-color);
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
            background: linear-gradient(90deg, var(--accent-color), var(--light-accent));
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
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.25rem rgba(79, 195, 161, 0.25);
        }
        
        .btn-register {
            background: linear-gradient(45deg, var(--accent-color), #3aa888);
            border: none;
            height: 50px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            margin-top: 1rem;
            transition: all 0.3s ease;
            color: white;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 195, 161, 0.3);
            color: white;
        }
        
        .input-icon {
            position: relative;
        }
        
        .input-icon i {
            position: absolute;
            left: 15px;
            top: 15px;
            color: var(--accent-color);
        }
        
        .input-icon input {
            padding-left: 45px;
        }
        
        .message {
            text-align: center;
            margin-top: 1.5rem;
            font-weight: 500;
        }
        
        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--text-light);
        }
        
        .login-link a {
            color: var(--secondary-color);
            font-weight: 600;
            text-decoration: none;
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
    <!-- Consistent Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="Home.php">
                <i class="fas fa-mosque"></i> Masjid Dekho
            </a>
            
            <div class="d-flex ms-auto">
                <a href="MasjidByNamazONOFF.php" class="btn btn-outline-primary nav-btn">
                    <i class="fas fa-home"></i> My Masjid
                </a>
                <a href="AdminLogin.php" class="btn btn-primary nav-btn ms-2">
                    <i class="fas fa-user-shield"></i> Admin
                </a>
            </div>
        </div>
    </nav>

    <form method="post" action="UserRegister.php">
        <div class="container">
            <div class="register-container">
                <h1 class="page-title">User Registration</h1>
                
                <div class="input-icon mb-3">
                    <i class="fas fa-user"></i>
                    <input type="text" id="fullName" name="fullName" class="form-control" placeholder="Full Name" required>
                </div>
                
                <div class="input-icon mb-3">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Email" required>
                </div>
                
                <div class="input-icon mb-3">
                    <i class="fas fa-phone"></i>
                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="Phone Number" required>
                </div>
                
                <div class="input-icon mb-3">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                
                <div class="input-icon mb-3">
                    <i class="fas fa-map-marker-alt"></i>
                    <input type="text" id="address" name="address" class="form-control" placeholder="Address" required>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="input-icon mb-3">
                            <i class="fas fa-city"></i>
                            <input type="text" id="city" name="city" class="form-control" placeholder="City" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-icon mb-3">
                            <i class="fas fa-flag"></i>
                            <input type="text" id="state" name="state" class="form-control" placeholder="State" required>
                        </div>
                    </div>
                </div>
                
                <div class="input-icon mb-3">
                    <i class="fas fa-map-pin"></i>
                    <input type="text" id="pincode" name="pincode" class="form-control" placeholder="Pincode" required>
                </div>
                
                <button type="submit" name="btnRegister" class="btn btn-register">Register</button>
                
                <?php if (!empty($message)): ?>
                    <div class="message <?php echo $messageColor; ?>"><?php echo $message; ?></div>
                <?php endif; ?>
                
                <div class="login-link">
                    Already have an account? <a href="UserLogin.php">Login here</a>
                </div>
            </div>
        </div>
    </form>

    <!-- Consistent Footer -->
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