<?php
session_start();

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
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["btnLogin"])) {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // Validate required fields
    if (empty($email) || empty($password)) {
        $message = "Please enter both Email and Password.";
    } else {
        // Hash the password
        $hashedPassword = hash('sha256', $password);

        // Check user credentials
        $stmt = $conn->prepare("SELECT UserID, FullName FROM Users WHERE Email = ? AND PasswordHash = ?");
        $stmt->bind_param("ss", $email, $hashedPassword);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $_SESSION["UserID"] = $user["UserID"];
            $_SESSION["FullName"] = $user["FullName"];
            header("Location: MasjidByNamazONOFF.php");
            exit();
        } else {
            $message = "Invalid Email or Password.";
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
    <title>User Login | Masjid Dekho</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Noto+Nastaliq+Urdu&family=Montserrat:wght@600;700&display=swap" rel="stylesheet" />
    
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --accent-color: #4cc9f0;
            --light-accent: #f72585;
            --background-light: #f8f9ff;
            --text-dark: #2b2d42;
            --text-light: #6c757d;
            --gradient-primary: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            --gradient-accent: linear-gradient(135deg, #4cc9f0 0%, #f72585 100%);
        }
        
        body {
            font-family: 'Poppins', 'Noto Nastaliq Urdu', sans-serif;
            background: var(--background-light);
            min-height: 100vh;
            color: var(--text-dark);
            display: flex;
            flex-direction: column;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
            border-bottom: 1px solid rgba(0, 0, 0, 0.03);
            padding: 0.8rem 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary-color) !important;
            display: flex;
            align-items: center;
            font-family: 'Montserrat', sans-serif;
        }
        
        .navbar-brand i {
            margin-right: 10px;
            font-size: 1.8rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .login-container {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            margin: 6rem auto 3rem;
            max-width: 480px;
            border: 1px solid rgba(0, 0, 0, 0.03);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        
        .login-container::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: var(--gradient-primary);
            opacity: 0.03;
            z-index: -1;
            border-radius: 50%;
        }
        
        .page-title {
            font-weight: 700;
            color: var(--secondary-color);
            margin-bottom: 2.5rem;
            text-align: center;
            position: relative;
            font-family: 'Montserrat', sans-serif;
            font-size: 2rem;
        }
        
        .page-title:after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 5px;
            background: var(--gradient-accent);
            border-radius: 5px;
        }
        
        .form-control {
            height: 56px;
            border-radius: 12px;
            border: 1px solid rgba(0, 0, 0, 0.08);
            padding: 0.5rem 1.5rem;
            margin-bottom: 1.5rem;
            background: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 4px rgba(76, 201, 240, 0.15);
            transform: translateY(-2px);
        }
        
        .btn-login {
            background: var(--gradient-primary);
            border: none;
            height: 56px;
            border-radius: 12px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: white;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }
        
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.3);
            color: white;
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .btn-login::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(-100%);
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .btn-login:hover::after {
            transform: translateX(0);
        }
        
        .input-icon {
            position: relative;
        }
        
        .input-icon i {
            position: absolute;
            left: 20px;
            top: 18px;
            color: var(--accent-color);
            font-size: 1.2rem;
        }
        
        .input-icon input {
            padding-left: 50px;
        }
        
        .message {
            text-align: center;
            margin-top: 1.5rem;
            font-weight: 500;
            padding: 1rem;
            border-radius: 12px;
            background: rgba(247, 37, 133, 0.1);
            color: var(--light-accent);
        }
        
        .register-link {
            text-align: center;
            margin-top: 2rem;
            color: var(--text-light);
            font-size: 1rem;
        }
        
        .register-link a {
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .register-link a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--light-accent);
            transition: width 0.3s ease;
        }
        
        .register-link a:hover {
            color: var(--secondary-color);
        }
        
        .register-link a:hover::after {
            width: 100%;
        }
        
        .footer {
            text-align: center;
            margin-top: auto;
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
            background: linear-gradient(90deg, transparent, rgba(0,0,0,0.05), transparent);
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .social-links a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            background: var(--gradient-primary);
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }
        
        /* Floating animation for decorative elements */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        .floating {
            animation: float 6s ease-in-out infinite;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .login-container {
                margin: 4rem auto 2rem;
                padding: 2rem 1.5rem;
                border-radius: 20px;
            }
            
            .page-title {
                font-size: 1.8rem;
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
                <a href="ImamLogin.php" class="btn btn-primary nav-btn ms-2">
                    <i class="fas fa-user-tie"></i> Imam
                </a>
            </div>
        </div>
    </nav>

    <form method="post" action="UserLogin.php">
        <div class="container">
            <div class="login-container floating">
                <h1 class="page-title">User Login</h1>
                
                <div class="input-icon mb-4">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Email Address" required>
                </div>
                
                <div class="input-icon mb-4">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                
                <div class="d-flex justify-content-end mb-3">
                    <a href="ForgotPassword.php" class="text-decoration-none" style="color: var(--accent-color); font-size: 0.9rem;">Forgot password?</a>
                </div>
                
                <button type="submit" name="btnLogin" class="btn btn-login mb-3">
                    <i class="fas fa-sign-in-alt me-2"></i> Login
                </button>
                
                <?php if (!empty($message)): ?>
                    <div class="message <?php echo $messageColor; ?>"><?php echo $message; ?></div>
                <?php endif; ?>
                
                <div class="register-link">
                    Don't have an account? <a href="UserRegister.php">Register here</a>
                </div>
                
                <div class="text-center mt-4 position-relative">
                    <span style="background: white; padding: 0 15px; position: relative; z-index: 1; color: var(--text-light);">or continue with</span>
                    <div style="position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: rgba(0,0,0,0.1); z-index: 0;"></div>
                </div>
                
                <div class="social-links mt-4">
                    <a href="#"><i class="fab fa-google"></i></a>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
        </div>
    </form>

    <!-- Consistent Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 <strong style="background: var(--gradient-primary); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;">Masjid Dekho</strong>. Connecting communities through faith.</p>
            <div class="mt-3">
                <a href="#" class="text-decoration-none me-3" style="color: var(--text-light);">About</a>
                <a href="#" class="text-decoration-none me-3" style="color: var(--text-light);">Contact</a>
                <a href="#" class="text-decoration-none me-3" style="color: var(--text-light);">Privacy</a>
                <a href="#" class="text-decoration-none" style="color: var(--text-light);">Terms</a>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>