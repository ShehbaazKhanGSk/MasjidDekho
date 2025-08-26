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
    header("Location: AdminLogin.php");
    exit();
}

$message = "";
$masjidName = "";
$masjidID = null;
$pnlTimingVisible = false;
$pnlInsertVisible = false;

// Load masjid details
$query = "SELECT m.MasjidID, m.Name 
          FROM Imam i 
          INNER JOIN Masjid m ON i.MasjidID = m.MasjidID 
          WHERE i.ImamID = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $_SESSION['ImamID']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $_SESSION['MasjidID'] = $row['MasjidID'];
    $masjidName = $row['Name'];
    $masjidID = $row['MasjidID'];
} else {
    $message = "No Masjid assigned to this Imam.";
}

// Load namaz timings if masjid exists
if ($masjidID !== null) {
    $query = "SELECT * FROM NamazTime WHERE MasjidID = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $masjidID);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $pnlTimingVisible = true;
        $timings = $result->fetch_assoc();
    } else {
        $pnlInsertVisible = true;
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['btnInsert'])) {
        // Insert new timings
        $query = "INSERT INTO NamazTime 
                  (MasjidID, Fajr, Dhuhr, Asr, Maghrib, Isha, Jummah) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("issssss", $masjidID, 
            $_POST['txtFajrInsert'], 
            $_POST['txtDhuhrInsert'], 
            $_POST['txtAsrInsert'], 
            $_POST['txtMaghribInsert'], 
            $_POST['txtIshaInsert'], 
            $_POST['txtJummahInsert']);
        
        if ($stmt->execute()) {
            $message = "Namaz timings inserted successfully.";
            $pnlTimingVisible = true;
            $pnlInsertVisible = false;
            // Reload timings
            $query = "SELECT * FROM NamazTime WHERE MasjidID = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $masjidID);
            $stmt->execute();
            $result = $stmt->get_result();
            $timings = $result->fetch_assoc();
        } else {
            $message = "Error inserting timings: " . $conn->error;
        }
    } elseif (isset($_POST['btnUpdate'])) {
        // Update existing timings
        $query = "UPDATE NamazTime 
                  SET Fajr = ?, 
                      Dhuhr = ?, 
                      Asr = ?, 
                      Maghrib = ?, 
                      Isha = ?, 
                      Jummah = ? 
                  WHERE MasjidID = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssssssi", 
            $_POST['txtFajr'], 
            $_POST['txtDhuhr'], 
            $_POST['txtAsr'], 
            $_POST['txtMaghrib'], 
            $_POST['txtIsha'], 
            $_POST['txtJummah'], 
            $masjidID);
        
        if ($stmt->execute()) {
            $message = "Namaz timings updated successfully.";
            // Reload timings
            $query = "SELECT * FROM NamazTime WHERE MasjidID = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $masjidID);
            $stmt->execute();
            $result = $stmt->get_result();
            $timings = $result->fetch_assoc();
        } else {
            $message = "Error updating timings: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Namaz Timings | Imam Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #2c786c;
            --secondary-color: #ff9800;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
        }
        
        body {
            background-color: #f5f5f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .prayer-card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .prayer-card:hover {
            transform: translateY(-5px);
        }
        
        .prayer-header {
            background-color: var(--primary-color);
            color: white;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }
        
        .btn-edit {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        .btn-edit:hover {
            background-color: #e68a00;
            border-color: #e68a00;
        }
        
        .masjid-name {
            color: var(--primary-color);
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .timing-input {
            font-size: 1.1rem;
            text-align: center;
            font-weight: 500;
        }
        
        .action-buttons {
            min-width: 150px;
        }
        
        .status-message {
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <form id="form1" method="post">
        <div class="container py-5">
            <!-- Header Section -->
            <div class="row mb-4">
                <div class="col-12 text-center">
                    <h1 class="display-5 fw-bold mb-3">
                        <i class="bi bi-clock-history"></i> Prayer Timings Management
                    </h1>
                    <div class="d-flex justify-content-center align-items-center mb-4">
                        <div class="me-3">
                            <span class="text-muted">Masjid:</span>
                            <span class="masjid-name fs-4 ms-2"><?php echo htmlspecialchars($masjidName); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Existing Timings Section -->
                    <?php if ($pnlTimingVisible): ?>
                    <div class="card prayer-card mb-5">
                        <div class="card-header prayer-header">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-calendar-check"></i> Current Prayer Timings
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center">Fajr</th>
                                            <th class="text-center">Dhuhr</th>
                                            <th class="text-center">Asr</th>
                                            <th class="text-center">Maghrib</th>
                                            <th class="text-center">Isha</th>
                                            <th class="text-center">Jummah</th>
                                            <th class="text-center action-buttons">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <input type="time" id="txtFajr" name="txtFajr" class="form-control timing-input" 
                                                    value="<?php echo htmlspecialchars($timings['Fajr'] ?? ''); ?>" <?php echo isset($_POST['btnEdit']) ? '' : 'disabled'; ?>>
                                            </td>
                                            <td>
                                                <input type="time" id="txtDhuhr" name="txtDhuhr" class="form-control timing-input" 
                                                    value="<?php echo htmlspecialchars($timings['Dhuhr'] ?? ''); ?>" <?php echo isset($_POST['btnEdit']) ? '' : 'disabled'; ?>>
                                            </td>
                                            <td>
                                                <input type="time" id="txtAsr" name="txtAsr" class="form-control timing-input" 
                                                    value="<?php echo htmlspecialchars($timings['Asr'] ?? ''); ?>" <?php echo isset($_POST['btnEdit']) ? '' : 'disabled'; ?>>
                                            </td>
                                            <td>
                                                <input type="time" id="txtMaghrib" name="txtMaghrib" class="form-control timing-input" 
                                                    value="<?php echo htmlspecialchars($timings['Maghrib'] ?? ''); ?>" <?php echo isset($_POST['btnEdit']) ? '' : 'disabled'; ?>>
                                            </td>
                                            <td>
                                                <input type="time" id="txtIsha" name="txtIsha" class="form-control timing-input" 
                                                    value="<?php echo htmlspecialchars($timings['Isha'] ?? ''); ?>" <?php echo isset($_POST['btnEdit']) ? '' : 'disabled'; ?>>
                                            </td>
                                            <td>
                                                <input type="time" id="txtJummah" name="txtJummah" class="form-control timing-input" 
                                                    value="<?php echo htmlspecialchars($timings['Jummah'] ?? ''); ?>" <?php echo isset($_POST['btnEdit']) ? '' : 'disabled'; ?>>
                                            </td>
                                            <td class="text-center">
                                                <?php if (!isset($_POST['btnEdit'])): ?>
                                                    <button type="submit" name="btnEdit" class="btn btn-edit me-2">Edit</button>
                                                <?php else: ?>
                                                    <button type="submit" name="btnUpdate" class="btn btn-success">Update</button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Insert New Timings Section -->
                    <?php if ($pnlInsertVisible): ?>
                    <div class="card prayer-card">
                        <div class="card-header prayer-header">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-plus-circle"></i> Add New Prayer Timings
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Fajr</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-sunrise"></i></span>
                                        <input type="time" id="txtFajrInsert" name="txtFajrInsert" class="form-control timing-input">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Dhuhr</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-sun"></i></span>
                                        <input type="time" id="txtDhuhrInsert" name="txtDhuhrInsert" class="form-control timing-input">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Asr</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-brightness-high"></i></span>
                                        <input type="time" id="txtAsrInsert" name="txtAsrInsert" class="form-control timing-input">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Maghrib</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-sunset"></i></span>
                                        <input type="time" id="txtMaghribInsert" name="txtMaghribInsert" class="form-control timing-input">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Isha</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-moon-stars"></i></span>
                                        <input type="time" id="txtIshaInsert" name="txtIshaInsert" class="form-control timing-input">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Jummah</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-people-fill"></i></span>
                                        <input type="time" id="txtJummahInsert" name="txtJummahInsert" class="form-control timing-input">
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 text-center">
                                <button type="submit" name="btnInsert" class="btn btn-primary px-4 py-2">Save Timings</button>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Status Message -->
                    <?php if (!empty($message)): ?>
                    <div class="text-center mt-4">
                        <div class="status-message alert alert-<?php 
                            echo (strpos($message, 'success') !== false || strpos($message, 'updated') !== false || strpos($message, 'inserted') !== false) ? 'success' : 
                                 ((strpos($message, 'error') !== false || strpos($message, 'failed') !== false) ? 'danger' : 'info'); 
                            ?> alert-dismissible fade show d-inline-block">
                            <?php echo htmlspecialchars($message); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </form>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>