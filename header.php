<?php
// Get current page name
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FMS - <?php echo ucfirst(str_replace('.php', '', $current_page)); ?> | Faculty Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --black: #000000;
            --light-yellow: #FFF9E6;
            --brownish-yellow: #D4A373;
        }

        body {
            background-color: var(--light-yellow);
            color: var(--black);
        }

        /* Header & Navigation */
        header {
            background-color: var(--black);
            padding: 1rem 5%;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo {
            color: var(--light-yellow);
            font-size: 1.5rem;
            font-weight: bold;
            text-decoration: none;
        }

        .logo span {
            color: var(--brownish-yellow);
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
            align-items: center;
        }

        .nav-menu a {
            color: var(--light-yellow);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
            padding: 0.5rem 0;
        }

        .nav-menu a:hover, .nav-menu a.active {
            color: var(--brownish-yellow);
            border-bottom: 2px solid var(--brownish-yellow);
        }

        .user-info {
            color: var(--brownish-yellow);
            font-weight: bold;
            margin-right: 1rem;
        }

        .logout-btn {
            background-color: var(--brownish-yellow);
            color: var(--black) !important;
            padding: 0.5rem 1rem !important;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        .logout-btn:hover {
            background-color: #c39363;
            border-bottom: none !important;
        }

        .login-btn, .register-btn {
            background-color: transparent;
            border: 1px solid var(--brownish-yellow);
            padding: 0.5rem 1rem !important;
            border-radius: 5px;
        }

        .login-btn:hover, .register-btn:hover {
            background-color: var(--brownish-yellow);
            color: var(--black) !important;
            border-bottom: none !important;
        }

        .menu-toggle {
            display: none;
            color: var(--light-yellow);
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Footer */
        footer {
            background-color: var(--black);
            color: var(--light-yellow);
            padding: 3rem 5% 1rem;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            color: var(--brownish-yellow);
            margin-bottom: 1rem;
        }

        .footer-section p, .footer-section a {
            color: var(--light-yellow);
            text-decoration: none;
            line-height: 1.8;
            display: block;
        }

        .footer-section a:hover {
            color: var(--brownish-yellow);
        }

        .copyright {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(212, 163, 115, 0.3);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Alert Messages */
        .alert {
            padding: 1rem;
            margin: 1rem 5%;
            border-radius: 5px;
            text-align: center;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }

            .nav-menu {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background-color: var(--black);
                flex-direction: column;
                padding: 1rem;
                gap: 1rem;
                text-align: center;
            }

            .nav-menu.active {
                display: flex;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="nav-container">
            <a href="index.php" class="logo">Faculty<span>MS</span></a>
            <div class="menu-toggle" onclick="toggleMenu()">☰</div>
            <ul class="nav-menu">
                <li><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Home</a></li>
                <li><a href="services.php" class="<?php echo $current_page == 'services.php' ? 'active' : ''; ?>">Services</a></li>
                <li><a href="equipment.php" class="<?php echo $current_page == 'equipment.php' ? 'active' : ''; ?>">Equipment</a></li>
                <li><a href="about.php" class="<?php echo $current_page == 'about.php' ? 'active' : ''; ?>">About Us</a></li>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><span class="user-info">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span></li>
                    <li><a href="logout.php" class="logout-btn">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="login-btn <?php echo $current_page == 'login.php' ? 'active' : ''; ?>">Login</a></li>
                    <li><a href="register.php" class="register-btn <?php echo $current_page == 'register.php' ? 'active' : ''; ?>">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </header>
    <main>