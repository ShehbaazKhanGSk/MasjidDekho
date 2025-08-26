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

$error = "";
$success = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullName = trim($_POST['fullName']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);

    // Validate inputs
    $valid = true;
    
    if (empty($fullName)) {
        $error = "Full Name is required";
        $valid = false;
    }
    
    if (empty($email)) {
        $error = "Email is required";
        $valid = false;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
        $valid = false;
    }
    
    if (empty($phone)) {
        $error = "Phone number is required";
        $valid = false;
    } elseif (!preg_match('/^\d{10}$/', $phone)) {
        $error = "Enter valid 10-digit phone number";
        $valid = false;
    }
    
    if (empty($password)) {
        $error = "Password is required";
        $valid = false;
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
        $valid = false;
    }

    if ($valid) {
        // Check if email already exists
        $checkQuery = "SELECT COUNT(*) as count FROM Admin WHERE Email = ?";
        $stmt = $conn->prepare($checkQuery);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row['count'] > 0) {
            $error = "This email is already registered";
        } else {
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert admin
            $query = "INSERT INTO Admin (FullName, Email, PhoneNo, PasswordHash) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ssss", $fullName, $email, $phone, $hashedPassword);
            
            if ($stmt->execute()) {
                $success = "Admin registered successfully!";
                // Clear form
                $fullName = $email = $phone = $password = "";
            } else {
                $error = "Error registering admin: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Registration | Masjid Dekho</title>
    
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
            font-size: 1.5rem;
            color: white !important;
            display: flex;
            align-items: center;
        }
        
        .navbar-brand i {
            margin-right: 10px;
            font-size: 1.8rem;
        }
        
        .register-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            margin: 6rem auto 3rem;
            max-width: 500px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-top: 4px solid var(--admin-accent);
        }
        
        .page-title {
            font-weight: 700;
            color: var(--admin-accent);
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
            background: linear-gradient(90deg, var(--admin-accent), #f44336);
            border-radius: 2px;
        }
        
        .form-control {
            height: 50px;
            border-radius: 10px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            padding: 0.5rem 1.5rem;
            margin-bottom: 0.5rem;
            background: rgba(255, 255, 255, 0.8);
        }
        
        .form-control:focus {
            border-color: var(--admin-accent);
            box-shadow: 0 0 0 0.25rem rgba(211, 47, 47, 0.1);
        }
        
        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }
        
        .btn-register {
            background: linear-gradient(45deg, var(--admin-accent), #b71c1c);
            border: none;
            height: 50px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(211, 47, 47, 0.3);
        }
        
        .input-icon {
            position: relative;
        }
        
        .input-icon i {
            position: absolute;
            left: 15px;
            top: 15px;
            color: var(--admin-accent);
        }
        
        .input-icon input {
            padding-left: 45px;
        }
        
        .validation-error {
            color: #dc3545;
            font-size: 0.85rem;
            margin-top: 0.25rem;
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
            <a class="navbar-brand" href="AdminLogin.php">
                <i class="fas fa-user-shield"></i> Masjid Dekho Admin
            </a>
            <div class="d-flex ms-auto">
                <a href="AdminLogin.php" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
            </div>
        </div>
    </nav>

    <form method="post" action="AdminRegister.php" onsubmit="return validateForm()">
        <div class="container">
            <div class="register-container">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <h1 class="page-title">
                    <i class="fas fa-user-plus"></i> Admin Registration
                </h1>
                
                <div class="input-icon mb-4">
                    <i class="fas fa-user"></i>
                    <input type="text" id="fullName" name="fullName" class="form-control" 
                        placeholder="Full Name" value="<?php echo isset($_POST['fullName']) ? htmlspecialchars($_POST['fullName']) : ''; ?>">
                    <span id="errFullName" class="validation-error"></span>
                </div>
                
                <div class="input-icon mb-4">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" name="email" class="form-control" 
                        placeholder="Email Address" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    <span id="errEmail" class="validation-error"></span>
                </div>
                
                <div class="input-icon mb-4">
                    <i class="fas fa-phone"></i>
                    <input type="text" id="phone" name="phone" class="form-control" 
                        placeholder="Phone Number" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                    <span id="errPhone" class="validation-error"></span>
                </div>
                
                <div class="input-icon mb-4">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" class="form-control" 
                        placeholder="Password">
                    <span id="errPassword" class="validation-error"></span>
                </div>
                
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-register">Register Admin</button>
                </div>
                
                <div class="text-center mt-4">
                    <p>Already have an account? <a href="AdminLogin.php" style="color: var(--admin-accent);">Login here</a></p>
                </div>
            </div>
        </div>

        <!-- Consistent Footer -->
        <footer class="footer">
            <div class="container">
                <p>&copy; 2025 <strong style="color: var(--admin-accent);">Masjid Dekho</strong>. Admin Portal</p>
                <div class="mt-3">
                    <a href="#" class="text-decoration-none me-3" style="color: var(--admin-accent);">About</a>
                    <a href="#" class="text-decoration-none me-3" style="color: var(--admin-accent);">Contact</a>
                    <a href="#" class="text-decoration-none" style="color: var(--admin-accent);">Privacy</a>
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

            return isValid;
        }
    </script>
</body>
</html>