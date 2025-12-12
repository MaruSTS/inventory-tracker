<?php
require_once 'config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'All fields are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        $users = json_decode(file_get_contents(USERS_FILE), true);
        
        // Check if user already exists
        foreach ($users as $user) {
            if ($user['username'] === $username) {
                $error = 'Username already taken';
                break;
            }
            if ($user['email'] === $email) {
                $error = 'Email already registered';
                break;
            }
        }
        
        if (empty($error)) {
            // Create new user
            $new_user = [
                'id' => uniqid(),
                'username' => $username,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            // Add to users array
            $users[] = $new_user;
            
            // Save to file
            if (file_put_contents(USERS_FILE, json_encode($users, JSON_PRETTY_PRINT))) {
                $success = 'Registration successful! You can now login.';
                // Clear form
                $username = $email = '';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Universidad de Dagupan Inventory System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Status Bar -->
    <div class="status-bar">
        <div class="status-content">
            <div class="enrollment-alert">
                <i class="fas fa-bell"></i> ENROLLMENT ONGOING - 1st Semester, A.Y. 2025-2026
            </div>
            <div class="datetime-info">
                <span id="current-date"></span>
                <span id="current-time"></span>
            </div>
            <div class="search-bar">
                <input type="text" placeholder="Search inventory...">
                <i class="fas fa-search"></i>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header>
        <nav class="container">
            <div class="logo-container">
                <img src="UDD_LOGO.png" alt="Universidad de Dagupan Logo" class="logo" 
                     onerror="this.style.display='none'; this.parentNode.classList.add('logo-fallback');">
                <div class="logo-text">
                    <div class="university-name">UNIVERSIDAD DE DAGUPAN</div>
                    <div class="university-subtitle">Formerly Colegio de Dagupan</div>
                    <div class="tagline">ISO 21001:2018 Certified • First ISO Certified University in Region 1</div>
                </div>
            </div>
            <ul class="nav-links">
                <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <div class="auth-container">
            <div class="auth-header">
                <h1>Create Account</h1>
                <p>Register to access the university inventory system</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <div class="card">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" class="form-control" 
                               value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control" 
                               value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-gold" style="width: 100%;">
                        <i class="fas fa-user-plus"></i> Register
                    </button>
                </form>

                <div class="auth-footer">
                    <p>Already have an account? <a href="login.php">Login here</a></p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Universidad de Dagupan</h3>
                <p>ISO 21001:2018 Certified<br>
                First ISO Certified University in Region 1<br>
                Formerly Colegio de Dagupan</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <p>
                    <a href="index.php" style="color: var(--text-gray); text-decoration: none;">Home</a><br>
                    <a href="login.php" style="color: var(--text-gray); text-decoration: none;">Login</a><br>
                    <a href="register.php" style="color: var(--text-gray); text-decoration: none;">Register</a>
                </p>
            </div>
            <div class="footer-section">
                <h3>Contact Support</h3>
                <p>Email: inventory@udd.edu.ph<br>
                Phone: (075) 522-2910<br>
                Hours: Mon-Fri 8:00 AM - 5:00 PM</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Universidad de Dagupan. All rights reserved.</p>
            <p>Inventory Management System v1.0</p>
        </div>
    </footer>

    <script>
        function updateDateTime() {
            const now = new Date();
            const date = now.toLocaleDateString('en-PH', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            const time = now.toLocaleTimeString('en-PH', { 
                hour: '2-digit', 
                minute: '2-digit',
                hour12: true 
            });
            
            document.getElementById('current-date').textContent = date;
            document.getElementById('current-time').textContent = time;
        }
        
        updateDateTime();
        setInterval(updateDateTime, 60000);
    </script>
</body>
</html>