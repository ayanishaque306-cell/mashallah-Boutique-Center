<?php
// Include config file
include 'config.php';

// Start session for admin authentication
session_start();

// Admin credentials
$admin_email = "professorayanxoffical@gmail.com";
$admin_password = "adminayan123";

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    if ($email === $admin_email && $password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_email'] = $email;
        header('Location: admin.php');
        exit();
    } else {
        $login_error = "Invalid email or password!";
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit();
}

// Check if admin is logged in, if not show login page
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Login | Mashallah Boutique</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #8B4513 0%, #D2691E 100%);
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                padding: 20px;
            }
            
            .login-container {
                background: white;
                padding: 3rem 2.5rem;
                border-radius: 20px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
                width: 100%;
                max-width: 420px;
                text-align: center;
            }
            
            .login-header {
                margin-bottom: 2rem;
            }
            
            .login-header h1 {
                color: #8B4513;
                font-size: 2rem;
                margin-bottom: 0.5rem;
                font-weight: 700;
            }
            
            .login-header p {
                color: #666;
                font-size: 1rem;
            }
            
            .login-icon {
                font-size: 3.5rem;
                color: #8B4513;
                margin-bottom: 1rem;
            }
            
            .form-group {
                margin-bottom: 1.2rem;
                text-align: left;
            }
            
            .form-group label {
                display: block;
                margin-bottom: 0.5rem;
                color: #333;
                font-weight: 600;
                font-size: 0.95rem;
            }
            
            .form-control {
                width: 100%;
                padding: 0.9rem 1rem;
                border: 2px solid #ddd;
                border-radius: 10px;
                font-size: 1rem;
                transition: all 0.3s ease;
                background: #fafafa;
            }
            
            .form-control:focus {
                outline: none;
                border-color: #8B4513;
                box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
                background: white;
            }
            
            .btn {
                width: 100%;
                padding: 1rem;
                background: #8B4513;
                color: white;
                border: none;
                border-radius: 10px;
                font-size: 1.1rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 0.5rem;
                margin-top: 0.5rem;
            }
            
            .btn:hover {
                background: #a85d2a;
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(139, 69, 19, 0.3);
            }
            
            .error-message {
                background: #e74c3c;
                color: white;
                padding: 0.8rem 1rem;
                border-radius: 8px;
                margin-bottom: 1rem;
                text-align: center;
                font-size: 0.9rem;
            }
            
            .login-footer {
                margin-top: 1.5rem;
                padding-top: 1rem;
                border-top: 1px solid #eee;
                color: #666;
                font-size: 0.9rem;
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <div class="login-header">
                <div class="login-icon">
                    <i class="fas fa-crown"></i>
                </div>
                <h1>Admin Login</h1>
                <p>Mashallah Boutique Admin Panel</p>
            </div>
            
            <?php if (isset($login_error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $login_error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" required 
                           placeholder="professorayanxoffical@gmail.com">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required 
                           placeholder="Enter your password">
                </div>
                
                <button type="submit" name="login" class="btn">
                    <i class="fas fa-sign-in-alt"></i>
                    Login to Dashboard
                </button>
            </form>
            
            <div class="login-footer">
                <p>Secure Admin Access</p>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Mashallah Boutique</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #8B4513;
            --primary-light: #a85d2a;
            --secondary: #D2691E;
            --accent: #FFD700;
            --light: #FFF8DC;
            --dark: #654321;
            --text: #333333;
            --white: #FFFFFF;
            --sidebar: #2c3e50;
            --sidebar-hover: #34495e;
            --success: #27ae60;
            --danger: #e74c3c;
            --warning: #f39c12;
            --info: #3498db;
            --gray-light: #f8f9fa;
            --gray-medium: #e9ecef;
            --gray-dark: #6c757d;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 5px 20px rgba(0, 0, 0, 0.15);
            --border-radius: 10px;
            --transition: all 0.3s ease;
            --header-height: 70px;
            --sidebar-width: 280px;
            --sidebar-collapsed: 80px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--gray-light);
            display: flex;
            min-height: 100vh;
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(to bottom, var(--sidebar) 0%, #243342 100%);
            color: var(--white);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: var(--transition);
            box-shadow: var(--shadow-lg);
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 1.5rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            text-align: center;
            position: relative;
            overflow: hidden;
            height: var(--header-height);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .sidebar-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.1)"/></svg>');
            background-size: cover;
        }
        
        .sidebar-header h2 {
            font-size: 1.3rem;
            margin-bottom: 0.3rem;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .sidebar-header p {
            font-size: 0.8rem;
            opacity: 0.9;
            position: relative;
        }
        
        .sidebar-menu {
            padding: 1.5rem 0;
        }
        
        .menu-item {
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
            color: var(--white);
            transition: var(--transition);
            border-left: 4px solid transparent;
            position: relative;
            overflow: hidden;
            margin: 0.2rem 0;
        }
        
        .menu-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: var(--transition);
        }
        
        .menu-item:hover::before {
            left: 100%;
        }
        
        .menu-item:hover, .menu-item.active {
            background: var(--sidebar-hover);
            border-left-color: var(--accent);
            padding-left: 1.8rem;
        }
        
        .menu-item i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 0;
            transition: var(--transition);
        }
        
        .top-bar {
            background: var(--white);
            padding: 0 2rem;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            height: var(--header-height);
        }
        
        .top-bar h1 {
            font-size: 1.5rem;
            color: var(--primary);
            font-weight: 600;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            background: var(--gray-light);
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .user-info::before {
            content: '';
            width: 10px;
            height: 10px;
            background: var(--success);
            border-radius: 50%;
        }
        
        .content-area {
            padding: 2rem;
        }
        
        /* Content Sections */
        .content-section {
            display: none;
            animation: fadeIn 0.5s ease;
        }
        
        .content-section.active {
            display: block;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .section-header h2 {
            font-size: 1.8rem;
            color: var(--primary);
            position: relative;
            padding-bottom: 0.5rem;
        }
        
        .section-header h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--accent);
            border-radius: 2px;
        }
        
        /* Cards */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .card {
            background: var(--white);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border-top: 4px solid var(--primary);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .card h3 {
            color: var(--gray-dark);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }
        
        .card .number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--secondary);
            line-height: 1;
        }
        
        .card .card-icon {
            font-size: 2rem;
            color: var(--primary);
            opacity: 0.7;
        }
        
        .card .card-footer {
            margin-top: 1rem;
            padding-top: 0.5rem;
            border-top: 1px solid var(--gray-medium);
            font-size: 0.85rem;
            color: var(--gray-dark);
        }
        
        /* Forms */
        .form-section {
            background: var(--white);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }
        
        .form-section h3 {
            color: var(--primary);
            margin-bottom: 1.5rem;
            padding-bottom: 0.8rem;
            border-bottom: 2px solid var(--accent);
            display: inline-block;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--dark);
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid var(--gray-medium);
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 1rem;
            transition: var(--transition);
            font-family: inherit;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .btn {
            padding: 0.8rem 1.5rem;
            background: var(--primary);
            color: var(--white);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 600;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: var(--shadow);
        }
        
        .btn:hover {
            background: var(--primary-light);
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
        }
        
        .btn-success {
            background: var(--success);
        }
        
        .btn-success:hover {
            background: #219a52;
        }
        
        .btn-danger {
            background: var(--danger);
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .btn-whatsapp {
            background: #25D366;
        }
        
        .btn-whatsapp:hover {
            background: #128C7E;
        }
        
        .btn-warning {
            background: var(--warning);
        }
        
        .btn-warning:hover {
            background: #e67e22;
        }
        
        .btn-group {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        /* Tables */
        .table-container {
            background: var(--white);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }
        
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--gray-medium);
        }
        
        th {
            background: var(--gray-light);
            color: var(--dark);
            font-weight: 600;
            position: relative;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        /* Order Status */
        .order-status {
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
        }
        
        .order-status.new {
            background: var(--danger);
            color: white;
        }
        
        .order-status.processing {
            background: var(--warning);
            color: white;
        }
        
        .order-status.completed {
            background: var(--success);
            color: white;
        }
        
        /* Notifications */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            color: white;
            z-index: 1000;
            transform: translateX(120%);
            transition: var(--transition);
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        .notification.success {
            background: var(--success);
        }
        
        .notification.error {
            background: var(--danger);
        }
        
        .notification i {
            font-size: 1.2rem;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                width: var(--sidebar-collapsed);
            }
            
            .sidebar-header h2 span, 
            .sidebar-header p,
            .menu-item span {
                display: none;
            }
            
            .sidebar-header h2 {
                justify-content: center;
            }
            
            .main-content {
                margin-left: var(--sidebar-collapsed);
            }
            
            .menu-item {
                justify-content: center;
                padding: 1rem 0.5rem;
            }
            
            .menu-item:hover {
                padding-left: 0.5rem;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .top-bar {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
                height: auto;
                padding: 1rem;
            }
            
            .content-area {
                padding: 1rem;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
        }
        
        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: var(--white);
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--gray-dark);
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #ddd;
        }
        
        /* Product Image Preview */
        .image-preview {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
            border: 1px solid var(--gray-medium);
        }
        
        /* Stats Summary */
        .stats-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-item {
            background: var(--white);
            padding: 1rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            text-align: center;
        }
        
        .stat-value {
            font-size: 1.8rem;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: var(--gray-dark);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-crown"></i> <span>Admin Panel</span></h2>
            <p>Mashallah Boutique</p>
        </div>
        <div class="sidebar-menu">
            <a href="#dashboard" class="menu-item active" data-target="dashboard">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
            <a href="#products" class="menu-item" data-target="products">
                <i class="fas fa-tshirt"></i> <span>Product Management</span>
            </a>
            <a href="#orders" class="menu-item" data-target="orders">
                <i class="fas fa-shopping-cart"></i> <span>Order Management</span>
            </a>
            <a href="#customers" class="menu-item" data-target="customers">
                <i class="fas fa-users"></i> <span>Customer Management</span>
            </a>
            <a href="shop.php" class="menu-item" target="_blank">
                <i class="fas fa-eye"></i> <span>View Store</span>
            </a>
            <a href="?logout=1" class="menu-item">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <h1>Admin Dashboard</h1>
            <div class="user-info">
                <span>Hello, Admin</span>
            </div>
        </div>

        <div class="content-area">
            <!-- Dashboard -->
            <div id="dashboard" class="content-section active">
                <div class="section-header">
                    <h2>Dashboard Overview</h2>
                    <div class="btn-group">
                        <button class="btn" onclick="refreshData()">
                            <i class="fas fa-sync-alt"></i> Refresh Data
                        </button>
                    </div>
                </div>
                
                <div class="dashboard-cards">
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3>Total Products</h3>
                                <div class="number" id="totalProducts">0</div>
                            </div>
                            <div class="card-icon">
                                <i class="fas fa-tshirt"></i>
                            </div>
                        </div>
                        <div class="card-footer">Products in store</div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3>Total Orders</h3>
                                <div class="number" id="totalOrders">0</div>
                            </div>
                            <div class="card-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                        </div>
                        <div class="card-footer">Orders received</div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3>Total Revenue</h3>
                                <div class="number">Rs. <span id="totalRevenue">0</span></div>
                            </div>
                            <div class="card-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                        </div>
                        <div class="card-footer">Total earnings</div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3>Customers</h3>
                                <div class="number" id="totalCustomers">0</div>
                            </div>
                            <div class="card-icon">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                        <div class="card-footer">Registered users</div>
                    </div>
                </div>
                
                <!-- Recent Activity -->
                <div class="form-section">
                    <h3>Recent Activity</h3>
                    <div id="recentActivity">
                        <!-- Recent activity will be loaded here -->
                    </div>
                </div>
            </div>

            <!-- Product Management -->
            <div id="products" class="content-section">
                <div class="section-header">
                    <h2>Product Management</h2>
                    <div class="btn-group">
                        <button class="btn" onclick="loadProductsTable()">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                    </div>
                </div>
                
                <!-- Add Product Form -->
                <div class="form-section">
                    <h3>Add New Product</h3>
                    <form id="productForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Product Name *</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="form-group">
                                <label>Price (Rs.) *</label>
                                <input type="number" class="form-control" name="price" step="0.01" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Description *</label>
                            <textarea class="form-control" name="description" rows="3" required></textarea>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Category *</label>
                                <select class="form-control" name="category" required>
                                    <option value="1">Indian Sari</option>
                                    <option value="2">Salwar Kameez</option>
                                    <option value="3">Sharara & Gharara</option>
                                    <option value="4">Lehenga</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Badge (Optional)</label>
                                <input type="text" class="form-control" name="badge" placeholder="New, Sale, Popular, etc.">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Product Image URL *</label>
                            <input type="url" class="form-control" name="image" placeholder="https://example.com/image.jpg" required>
                            <small style="color: #666; margin-top: 0.5rem; display: block;">
                                Tip: Upload images to services like ImgBB or Imgur and paste URL here
                            </small>
                        </div>

                        <button type="submit" class="btn">
                            <i class="fas fa-plus"></i> Add Product
                        </button>
                    </form>
                </div>

                <!-- Existing Products -->
                <div class="form-section">
                    <h3>Existing Products</h3>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Category</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="productsTable">
                                <!-- Products will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Order Management -->
            <div id="orders" class="content-section">
                <div class="section-header">
                    <h2>Order Management</h2>
                    <div class="btn-group">
                        <button class="btn btn-success" onclick="refreshOrders()">
                            <i class="fas fa-sync-alt"></i> Refresh Orders
                        </button>
                        <button class="btn btn-danger" onclick="clearAllOrders()">
                            <i class="fas fa-trash"></i> Clear All Orders
                        </button>
                    </div>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Items</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="ordersTable">
                            <!-- Orders will be loaded here -->
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Customer Management -->
            <div id="customers" class="content-section">
                <div class="section-header">
                    <h2>Customer Management</h2>
                    <div class="btn-group">
                        <button class="btn" onclick="loadCustomersTable()">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                    </div>
                </div>
                <div class="form-section">
                    <h3>Customer List</h3>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>City</th>
                                    <th>Orders</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="customersTable">
                                <!-- Customers will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification -->
    <div id="notification" class="notification"></div>

    <script>
        // Category names mapping
        const categoryNames = {
            '1': 'Indian Sari',
            '2': 'Salwar Kameez', 
            '3': 'Sharara & Gharara',
            '4': 'Lehenga'
        };

        // Navigation
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function(e) {
                if (this.getAttribute('href') === '#') {
                    e.preventDefault();
                }
                
                // Update active menu item
                document.querySelectorAll('.menu-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
                
                // Show/hide sections
                const target = this.getAttribute('data-target');
                document.querySelectorAll('.content-section').forEach(section => {
                    section.classList.remove('active');
                });
                document.getElementById(target).classList.add('active');
                
                // Load data for the section
                if (target === 'products') {
                    loadProductsTable();
                } else if (target === 'orders') {
                    loadOrdersTable();
                } else if (target === 'dashboard') {
                    updateDashboard();
                } else if (target === 'customers') {
                    loadCustomersTable();
                }
            });
        });

        // Generate unique ID
        function generateId() {
            return Date.now().toString(36) + Math.random().toString(36).substr(2);
        }

        // Show notification
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
            `;
            notification.className = `notification ${type} show`;
            
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }

        // Product form submission
        document.getElementById('productForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const product = {
                id: generateId(),
                name: formData.get('name'),
                description: formData.get('description'),
                price: formData.get('price'),
                category: formData.get('category'),
                badge: formData.get('badge'),
                image: formData.get('image'),
                created_at: new Date().toISOString()
            };
            
            // Get existing products
            let products = JSON.parse(localStorage.getItem('mashallah_products')) || [];
            
            // Add new product
            products.push(product);
            
            // Save back to localStorage
            localStorage.setItem('mashallah_products', JSON.stringify(products));
            
            // Reset form
            this.reset();
            
            // Show success message
            showNotification('Product added successfully!');
            
            // Reload products table
            loadProductsTable();
            
            // Update dashboard
            updateDashboard();
        });

        // Load products table
        function loadProductsTable() {
            const productsTable = document.getElementById('productsTable');
            const products = JSON.parse(localStorage.getItem('mashallah_products')) || [];
            
            if (products.length === 0) {
                productsTable.innerHTML = `
                    <tr>
                        <td colspan="6" class="empty-state">
                            <i class="fas fa-box-open"></i>
                            <h3>No products added yet</h3>
                            <p>Add your first product using the form above</p>
                        </td>
                    </tr>
                `;
                return;
            }
            
            productsTable.innerHTML = products.map(product => `
                <tr>
                    <td>${product.id.substr(-6)}</td>
                    <td>
                        ${product.image ? 
                            `<img src="${product.image}" alt="${product.name}" class="image-preview" onerror="this.style.display='none'">` : 
                            '<i class="fas fa-tshirt" style="font-size: 1.5rem; color: #ddd;"></i>'
                        }
                    </td>
                    <td>
                        <strong>${product.name}</strong>
                        ${product.badge ? `<br><span style="background: var(--accent); color: var(--dark); padding: 0.2rem 0.5rem; border-radius: 10px; font-size: 0.8rem;">${product.badge}</span>` : ''}
                    </td>
                    <td>Rs. ${parseInt(product.price).toLocaleString()}</td>
                    <td>${categoryNames[product.category]}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-sm" onclick="editProduct('${product.id}')">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteProduct('${product.id}')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        // Delete product
        function deleteProduct(productId) {
            if (confirm('Are you sure you want to delete this product?')) {
                let products = JSON.parse(localStorage.getItem('mashallah_products')) || [];
                products = products.filter(product => product.id !== productId);
                localStorage.setItem('mashallah_products', JSON.stringify(products));
                
                showNotification('Product deleted successfully!');
                loadProductsTable();
                updateDashboard();
            }
        }

        // Edit product (placeholder)
        function editProduct(productId) {
            alert('Edit functionality will be implemented in the next version.');
        }

        // Load orders table
        function loadOrdersTable() {
            const ordersTable = document.getElementById('ordersTable');
            const orders = JSON.parse(localStorage.getItem('mashallah_orders')) || [];
            
            if (orders.length === 0) {
                ordersTable.innerHTML = `
                    <tr>
                        <td colspan="7" class="empty-state">
                            <i class="fas fa-shopping-cart"></i>
                            <h3>No orders yet</h3>
                            <p>Orders will appear here when customers place orders through the checkout page.</p>
                        </td>
                    </tr>
                `;
                return;
            }
            
            // Sort orders by date (newest first)
            orders.sort((a, b) => new Date(b.order_date) - new Date(a.order_date));
            
            ordersTable.innerHTML = orders.map(order => {
                const itemCount = order.items.reduce((sum, item) => sum + item.quantity, 0);
                const itemsText = `${itemCount} item${itemCount > 1 ? 's' : ''}`;
                
                return `
                    <tr>
                        <td><strong>${order.order_id}</strong></td>
                        <td>
                            <div style="font-weight: 600;">${order.customer.name}</div>
                            <div style="font-size: 0.9rem; color: #666;">
                                📞 ${order.customer.phone}<br>
                                📧 ${order.customer.email || 'Not provided'}<br>
                                📍 ${order.customer.city}
                            </div>
                        </td>
                        <td>
                            <strong>${itemsText}</strong><br>
                            <small style="color: #666;">${order.items[0]?.name}${order.items.length > 1 ? ` + ${order.items.length - 1} more` : ''}</small>
                        </td>
                        <td>
                            <strong>Rs. ${parseInt(order.total).toLocaleString()}</strong>
                        </td>
                        <td>
                            <span class="order-status ${order.status || 'new'}">${order.status || 'New'}</span>
                        </td>
                        <td>
                            ${new Date(order.order_date).toLocaleDateString()}<br>
                            <small style="color: #666;">${new Date(order.order_date).toLocaleTimeString()}</small>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-whatsapp" onclick="contactWhatsApp('${order.customer.phone}', '${order.order_id}')" title="WhatsApp Customer">
                                    <i class="fab fa-whatsapp"></i> WhatsApp
                                </button>
                                <button class="btn btn-sm" onclick="viewOrderDetails('${order.order_id}')" title="View Details">
                                    <i class="fas fa-eye"></i> Details
                                </button>
                                <button class="btn btn-sm btn-success" onclick="updateOrderStatus('${order.order_id}', 'processing')" title="Mark as Processing">
                                    <i class="fas fa-cog"></i> Process
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteOrder('${order.order_id}')" title="Delete Order">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // Load customers table
        function loadCustomersTable() {
            const customersTable = document.getElementById('customersTable');
            const orders = JSON.parse(localStorage.getItem('mashallah_orders')) || [];
            
            if (orders.length === 0) {
                customersTable.innerHTML = `
                    <tr>
                        <td colspan="6" class="empty-state">
                            <i class="fas fa-users"></i>
                            <h3>No customers yet</h3>
                            <p>Customer information will appear here when orders are placed.</p>
                        </td>
                    </tr>
                `;
                return;
            }
            
            // Get unique customers by phone number
            const uniqueCustomers = {};
            orders.forEach(order => {
                const phone = order.customer.phone;
                if (!uniqueCustomers[phone]) {
                    uniqueCustomers[phone] = {
                        name: order.customer.name,
                        phone: order.customer.phone,
                        email: order.customer.email || 'Not provided',
                        city: order.customer.city,
                        orderCount: 1
                    };
                } else {
                    uniqueCustomers[phone].orderCount++;
                }
            });
            
            const customers = Object.values(uniqueCustomers);
            
            customersTable.innerHTML = customers.map(customer => `
                <tr>
                    <td>${customer.name}</td>
                    <td>${customer.phone}</td>
                    <td>${customer.email}</td>
                    <td>${customer.city}</td>
                    <td>${customer.orderCount} order${customer.orderCount > 1 ? 's' : ''}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-sm btn-whatsapp" onclick="contactWhatsApp('${customer.phone}', '')" title="WhatsApp Customer">
                                <i class="fab fa-whatsapp"></i> Contact
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        // Contact customer via WhatsApp
        function contactWhatsApp(phone, orderId) {
            const message = orderId 
                ? `Hello! This is Mashallah Boutique regarding your order ${orderId}. We'd like to confirm your order details.`
                : `Hello! This is Mashallah Boutique. Thank you for being our valued customer.`;
            const whatsappUrl = `https://wa.me/${phone.replace('+', '')}?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank');
        }

        // View order details
        function viewOrderDetails(orderId) {
            const orders = JSON.parse(localStorage.getItem('mashallah_orders')) || [];
            const order = orders.find(o => o.order_id === orderId);
            
            if (order) {
                const itemsHtml = order.items.map(item => `
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: #f8f9fa; border-radius: 8px; margin-bottom: 0.5rem;">
                        <div style="flex: 1;">
                            <strong>${item.name}</strong><br>
                            <small style="color: #666;">Quantity: ${item.quantity} | Rs. ${parseInt(item.price).toLocaleString()} each</small>
                        </div>
                        <div style="font-weight: 600; color: var(--secondary);">
                            Rs. ${(parseInt(item.price) * item.quantity).toLocaleString()}
                        </div>
                    </div>
                `).join('');
                
                const customerInfo = `
                    <strong>Name:</strong> ${order.customer.name}<br>
                    <strong>Phone:</strong> ${order.customer.phone}<br>
                    <strong>Email:</strong> ${order.customer.email || 'Not provided'}<br>
                    <strong>Address:</strong> ${order.customer.address}<br>
                    <strong>City:</strong> ${order.customer.city}<br>
                    ${order.customer.message ? `<strong>Message:</strong> ${order.customer.message}<br>` : ''}
                `;
                
                const orderSummary = `
                    <strong>Subtotal:</strong> Rs. ${parseInt(order.subtotal).toLocaleString()}<br>
                    <strong>Shipping:</strong> Rs. ${parseInt(order.shipping).toLocaleString()}<br>
                    <strong>Total:</strong> Rs. ${parseInt(order.total).toLocaleString()}<br>
                    <strong>Order Date:</strong> ${new Date(order.order_date).toLocaleString()}
                `;
                
                alert(`
📦 ORDER DETAILS - ${order.order_id}

👤 CUSTOMER INFORMATION:
${customerInfo}

🛍️ ORDER ITEMS:
${itemsHtml}

💰 ORDER SUMMARY:
${orderSummary}
                `);
            }
        }

        // Update order status
        function updateOrderStatus(orderId, status) {
            let orders = JSON.parse(localStorage.getItem('mashallah_orders')) || [];
            const orderIndex = orders.findIndex(o => o.order_id === orderId);
            
            if (orderIndex !== -1) {
                orders[orderIndex].status = status;
                localStorage.setItem('mashallah_orders', JSON.stringify(orders));
                
                showNotification(`Order ${orderId} marked as ${status}`, 'success');
                loadOrdersTable();
            }
        }

        // Delete order
        function deleteOrder(orderId) {
            if (confirm('Are you sure you want to delete this order? This action cannot be undone.')) {
                let orders = JSON.parse(localStorage.getItem('mashallah_orders')) || [];
                orders = orders.filter(o => o.order_id !== orderId);
                localStorage.setItem('mashallah_orders', JSON.stringify(orders));
                
                showNotification('Order deleted successfully', 'success');
                loadOrdersTable();
                updateDashboard();
            }
        }

        // Clear all orders
        function clearAllOrders() {
            if (confirm('Are you sure you want to delete ALL orders? This action cannot be undone.')) {
                localStorage.removeItem('mashallah_orders');
                showNotification('All orders cleared', 'success');
                loadOrdersTable();
                updateDashboard();
            }
        }

        // Refresh orders
        function refreshOrders() {
            loadOrdersTable();
            showNotification('Orders refreshed', 'success');
        }

        // Update dashboard statistics
        function updateDashboard() {
            const products = JSON.parse(localStorage.getItem('mashallah_products')) || [];
            const orders = JSON.parse(localStorage.getItem('mashallah_orders')) || [];
            
            // Calculate total revenue
            const totalRevenue = orders.reduce((sum, order) => sum + parseFloat(order.total || 0), 0);
            
            // Count unique customers (by phone number)
            const uniqueCustomers = new Set(orders.map(order => order.customer.phone)).size;
            
            document.getElementById('totalProducts').textContent = products.length;
            document.getElementById('totalOrders').textContent = orders.length;
            document.getElementById('totalRevenue').textContent = totalRevenue.toLocaleString();
            document.getElementById('totalCustomers').textContent = uniqueCustomers;
            
            // Update recent activity
            updateRecentActivity(orders);
        }
        
        // Update recent activity
        function updateRecentActivity(orders) {
            const recentActivity = document.getElementById('recentActivity');
            
            if (orders.length === 0) {
                recentActivity.innerHTML = `
                    <div class="empty-state" style="padding: 1rem;">
                        <i class="fas fa-clock"></i>
                        <p>No recent activity</p>
                    </div>
                `;
                return;
            }
            
            // Get recent orders (last 5)
            const recentOrders = orders
                .sort((a, b) => new Date(b.order_date) - new Date(a.order_date))
                .slice(0, 5);
            
            recentActivity.innerHTML = recentOrders.map(order => `
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; border-bottom: 1px solid var(--gray-medium);">
                    <div>
                        <strong>New order #${order.order_id}</strong>
                        <p style="color: #666; margin: 0.3rem 0;">From ${order.customer.name} in ${order.customer.city}</p>
                        <small style="color: #999;">${new Date(order.order_date).toLocaleString()}</small>
                    </div>
                    <div style="text-align: right;">
                        <strong style="color: var(--secondary);">Rs. ${parseInt(order.total).toLocaleString()}</strong>
                        <div style="margin-top: 0.3rem;">
                            <span class="order-status ${order.status || 'new'}">${order.status || 'New'}</span>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        // Refresh all data
        function refreshData() {
            loadProductsTable();
            loadOrdersTable();
            loadCustomersTable();
            updateDashboard();
            showNotification('All data refreshed', 'success');
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadProductsTable();
            loadOrdersTable();
            updateDashboard();
            
            // Auto-refresh orders every 30 seconds
            setInterval(() => {
                if (document.getElementById('orders').classList.contains('active')) {
                    loadOrdersTable();
                }
            }, 30000);
        });
    </script>
</body>
</html>