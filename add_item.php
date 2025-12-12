<?php
require_once 'config.php';
requireLogin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $quantity = (int)$_POST['quantity'];
    $price = floatval($_POST['price']);
    $description = trim($_POST['description']);
    
    // Validation
    if (empty($name) || empty($category) || $quantity < 0 || $price < 0) {
        $error = 'Please fill all required fields with valid values';
    } else {
        $inventory = json_decode(file_get_contents(INVENTORY_FILE), true);
        if (!$inventory) $inventory = [];
        
        // Create new item
        $new_item = [
            'id' => uniqid(),
            'user_id' => $_SESSION['user_id'],
            'name' => $name,
            'category' => $category,
            'quantity' => $quantity,
            'price' => $price,
            'description' => $description,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        // Add to inventory array
        $inventory[] = $new_item;
        
        // Save to file
        if (file_put_contents(INVENTORY_FILE, json_encode($inventory, JSON_PRETTY_PRINT))) {
            $success = 'Item added successfully!';
            // Clear form
            $name = $category = $description = '';
            $quantity = 0;
            $price = 0.00;
        } else {
            $error = 'Failed to add item. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Item - Universidad de Dagupan Inventory</title>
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
        <div class="card">
            <h1>Add New Item</h1>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Item Name *</label>
                    <input type="text" id="name" name="name" class="form-control" 
                           value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" 
                           required>
                </div>

                <div class="form-group">
                    <label for="category">Category *</label>
                    <select id="category" name="category" class="form-control" required>
                        <option value="">Select Category</option>
                        <option value="Electronics" <?php echo (isset($category) && $category == 'Electronics') ? 'selected' : ''; ?>>Electronics</option>
                        <option value="Clothing" <?php echo (isset($category) && $category == 'Clothing') ? 'selected' : ''; ?>>Clothing</option>
                        <option value="Books" <?php echo (isset($category) && $category == 'Books') ? 'selected' : ''; ?>>Books</option>
                        <option value="Home & Garden" <?php echo (isset($category) && $category == 'Home & Garden') ? 'selected' : ''; ?>>Home & Garden</option>
                        <option value="Sports" <?php echo (isset($category) && $category == 'Sports') ? 'selected' : ''; ?>>Sports</option>
                        <option value="Other" <?php echo (isset($category) && $category == 'Other') ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity *</label>
                    <input type="number" id="quantity" name="quantity" class="form-control" 
                           value="<?php echo isset($quantity) ? $quantity : 0; ?>" 
                           min="0" required>
                </div>

                <div class="form-group">
                    <label for="price">Price per Unit (₱) *</label>
                    <input type="number" id="price" name="price" class="form-control" 
                           value="<?php echo isset($price) ? number_format($price, 2) : '0.00'; ?>" 
                           min="0" step="0.01" required>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="3"><?php echo isset($description) ? htmlspecialchars($description) : ''; ?></textarea>
                </div>

                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-gold"><i class="fas fa-save"></i> Add Item</button>
                    <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                </div>
            </form>
        </div>
    </main>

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