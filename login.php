<?php
require_once 'config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter username and password';
    } else {
        $users = json_decode(file_get_contents(USERS_FILE), true);
        
        // Find user by username
        $user = null;
        foreach ($users as $u) {
            if ($u['username'] === $username) {
                $user = $u;
                break;
            }
        }
        
        if ($user && password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            
            // Redirect to dashboard
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Invalid username or password';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Universidad de Dagupan Inventory System</title>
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
                <li><a href="register.php" class="btn"><i class="fas fa-user-plus"></i> Register</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <div class="auth-container">
            <div class="auth-header">
                <h1>Login to Inventory System</h1>
                <p>Access your university inventory dashboard</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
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
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-gold" style="width: 100%;">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </form>

                <div class="auth-footer">
                    <p>Don't have an account? <a href="register.php">Register here</a></p>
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