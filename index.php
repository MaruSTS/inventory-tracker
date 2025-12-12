<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management System - Universidad de Dagupan</title>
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
                <i class="fas fa-search" style="margin-left: 0.5rem; color: var(--text-gray);"></i>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header>
        <nav class="container">
            <div class="logo-container">
                <img src="UDD_LOGO.png" alt="Universidad de Dagupan Logo" class="logo">
                <div class="logo-text">
                    <div class="university-name">UNIVERSIDAD DE DAGUPAN</div>
                    <div class="university-subtitle">Formerly Colegio de Dagupan</div>
                    <div class="tagline">ISO 21001:2018 Certified • First ISO Certified University in Region 1</div>
                </div>
            </div>
            <ul class="nav-links">
                <?php if (isLoggedIn()): ?>
                    <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="add_item.php"><i class="fas fa-plus-circle"></i> Add Item</a></li>
                    <li><a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    <li><a href="register.php" class="btn"><i class="fas fa-user-plus"></i> Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main class="container">
        <div class="hero">
            <h1>Inventory Management System</h1>
            <p>Track and manage university assets efficiently with our comprehensive inventory tracking solution. Monitor equipment, supplies, and resources across all departments.</p>
            
            <?php if (isLoggedIn()): ?>
                <?php 
                $userInventory = getUserInventory($_SESSION['user_id']);
                $itemCount = count($userInventory);
                $totalValue = getInventoryValue($_SESSION['user_id']);
                ?>
                <div style="margin-top: 2rem;">
                    <div class="stats-grid">
                        <div class="stat-card">
                            <h3>Total Items</h3>
                            <div class="stat-value"><?php echo $itemCount; ?></div>
                            <div class="stat-desc">Items in your inventory</div>
                        </div>
                        <div class="stat-card">
                            <h3>Total Value</h3>
                            <div class="stat-value">₱<?php echo number_format($totalValue, 2); ?></div>
                            <div class="stat-desc">Current inventory worth</div>
                        </div>
                    </div>
                    <div style="margin-top: 1.5rem; display: flex; gap: 1rem; justify-content: center;">
                        <a href="dashboard.php" class="btn"><i class="fas fa-tachometer-alt"></i> Go to Dashboard</a>
                        <a href="add_item.php" class="btn btn-gold"><i class="fas fa-plus"></i> Add New Item</a>
                    </div>
                </div>
            <?php else: ?>
                <div style="margin-top: 2rem;">
                    <h2 style="color: var(--accent-gold); margin-bottom: 1rem;">System Features</h2>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; margin: 1.5rem 0;">
                        <div style="background: rgba(255,255,255,0.1); padding: 1rem; border-radius: 8px;">
                            <i class="fas fa-boxes" style="color: var(--accent-gold); font-size: 1.5rem; margin-bottom: 0.5rem;"></i>
                            <h3 style="color: var(--text-white);">Track Assets</h3>
                            <p style="color: var(--text-gray); font-size: 0.9rem;">Monitor all university equipment and supplies</p>
                        </div>
                        <div style="background: rgba(255,255,255,0.1); padding: 1rem; border-radius: 8px;">
                            <i class="fas fa-chart-line" style="color: var(--accent-gold); font-size: 1.5rem; margin-bottom: 0.5rem;"></i>
                            <h3 style="color: var(--text-white);">Real-time Reports</h3>
                            <p style="color: var(--text-gray); font-size: 0.9rem;">Generate detailed inventory reports</p>
                        </div>
                        <div style="background: rgba(255,255,255,0.1); padding: 1rem; border-radius: 8px;">
                            <i class="fas fa-shield-alt" style="color: var(--accent-gold); font-size: 1.5rem; margin-bottom: 0.5rem;"></i>
                            <h3 style="color: var(--text-white);">Secure Access</h3>
                            <p style="color: var(--text-gray); font-size: 0.9rem;">Role-based access control system</p>
                        </div>
                    </div>
                    <div style="margin-top: 1.5rem; display: flex; gap: 1rem; justify-content: center;">
                        <a href="register.php" class="btn btn-gold"><i class="fas fa-user-graduate"></i> Get Started</a>
                        <a href="login.php" class="btn"><i class="fas fa-sign-in-alt"></i> Login</a>
                    </div>
                </div>
            <?php endif; ?>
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
                <h3>Inventory System</h3>
                <p>Asset Management Solution<br>
                Departmental Inventory Tracking<br>
                Real-time Monitoring</p>
            </div>
            <div class="footer-section">
                <h3>Contact</h3>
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
        // Update date and time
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
        
        // Update immediately and every minute
        updateDateTime();
        setInterval(updateDateTime, 60000);
        
        // Make search functional
        document.querySelector('.search-bar input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value.trim();
                if (searchTerm) {
                    alert('Searching for: ' + searchTerm);
                    // Implement search functionality here
                }
            }
        });
    </script>
</body>
</html>