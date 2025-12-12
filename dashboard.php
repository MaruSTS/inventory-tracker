<?php
require_once 'config.php';
requireLogin();

// Get user's inventory
$userInventory = getUserInventory($_SESSION['user_id']);
$itemCount = count($userInventory);
$totalValue = getInventoryValue($_SESSION['user_id']);

// Calculate low stock items (quantity <= 5)
$lowStockCount = 0;
foreach ($userInventory as $item) {
    if ($item['quantity'] <= 5) {
        $lowStockCount++;
    }
}

// Sort inventory by latest added
usort($userInventory, function($a, $b) {
    return strtotime($b['created_at']) - strtotime($a['created_at']);
});

// Check for success messages from delete operation
if (isset($_SESSION['success'])) {
    $delete_success = $_SESSION['success'];
    unset($_SESSION['success']);
} else {
    $delete_success = '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Universidad de Dagupan Inventory</title>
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
                <li><span style="color: var(--accent-gold);"><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['username']); ?></span></li>
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="add_item.php"><i class="fas fa-plus-circle"></i> Add Item</a></li>
                <li><a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h1>Inventory Dashboard</h1>
        
        <?php if (!empty($delete_success)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($delete_success); ?></div>
        <?php endif; ?>
        
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Items</h3>
                <div class="stat-value"><?php echo $itemCount; ?></div>
                <div class="stat-desc">Items in inventory</div>
            </div>
            <div class="stat-card">
                <h3>Inventory Value</h3>
                <div class="stat-value"><?php echo formatPeso($totalValue); ?></div>
                <div class="stat-desc">Total worth</div>
            </div>
            <div class="stat-card">
                <h3>Low Stock Items</h3>
                <div class="stat-value"><?php echo $lowStockCount; ?></div>
                <div class="stat-desc">Quantity ≤ 5</div>
            </div>
        </div>

        <!-- Actions -->
        <div style="margin-bottom: 2rem; display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="add_item.php" class="btn btn-gold"><i class="fas fa-plus"></i> Add New Item</a>
            <a href="index.php" class="btn btn-secondary"><i class="fas fa-home"></i> Back to Home</a>
        </div>

        <!-- Inventory Table -->
        <div class="card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-boxes"></i>
                </div>
                <h2>Your Inventory Items</h2>
            </div>
            
            <?php if (empty($userInventory)): ?>
                <div style="text-align: center; padding: 3rem; color: var(--text-gray);">
                    <i class="fas fa-box-open" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                    <h3>No items in your inventory yet</h3>
                    <p>Start by adding your first inventory item</p>
                    <a href="add_item.php" class="btn btn-gold" style="margin-top: 1rem;">
                        <i class="fas fa-plus"></i> Add Your First Item
                    </a>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Item Name</th>
                                <th>Category</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total Value</th>
                                <th>Added On</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($userInventory as $item): 
                                $itemValue = $item['quantity'] * $item['price'];
                                $lowStock = $item['quantity'] <= 5;
                            ?>
                                <tr style="<?php echo $lowStock ? 'background-color: rgba(255, 71, 87, 0.1); border-left: 3px solid #ff4757;' : ''; ?>">
                                    <td>
                                        <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                        <?php if (!empty($item['description'])): ?>
                                            <br><small style="color: var(--text-gray);"><?php echo htmlspecialchars($item['description']); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="category-badge"><?php echo htmlspecialchars($item['category']); ?></span>
                                    </td>
                                    <td>
                                        <?php echo $item['quantity']; ?>
                                        <?php if ($lowStock): ?>
                                            <br><small style="color: #ff4757;"><i class="fas fa-exclamation-triangle"></i> Low Stock</small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo formatPeso($item['price']); ?></td>
                                    <td><strong><?php echo formatPeso($itemValue); ?></strong></td>
                                    <td><?php echo date('M d, Y', strtotime($item['created_at'])); ?></td>
                                    <td class="actions">
                                        <a href="edit_item.php?id=<?php echo $item['id']; ?>" class="btn" style="padding: 0.5rem 1rem; font-size: 0.9rem;">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="delete_item.php?id=<?php echo $item['id']; ?>" 
                                           class="btn btn-danger" 
                                           style="padding: 0.5rem 1rem; font-size: 0.9rem;"
                                           onclick="return confirm('Are you sure you want to delete this item?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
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
        
        updateDateTime();
        setInterval(updateDateTime, 60000);
    </script>
</body>
</html>