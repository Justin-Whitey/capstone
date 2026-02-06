<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            font-family: Arial, sans-serif;
            background: url('pics/bg.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        .overlay-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.45);
            z-index: -1;
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #4c6931, #3b5226);
            color: white;
            display: flex;
            flex-direction: column;
            padding: 30px 20px;
        }

        .sidebar h2 {
            margin-bottom: 30px;
            font-size: 24px;
            text-align: center;
        }

        .menu-link {
            display: block;
            padding: 12px;
            margin-bottom: 15px;
            text-decoration: none;
            color: white;
            background-color: rgba(255,255,255,0.08);
            border-radius: 8px;
            font-size: 16px;
            transition: 0.2s;
        }

        .menu-link:hover {
            background-color: rgba(255,255,255,0.18);
            transform: translateX(5px);
        }

        .logout-link {
            margin-top: auto;
            background-color: #dc3545;
        }

        .logout-link:hover {
            background-color: #a71d2a;
        }

        .main-content {
            flex: 1;
            margin: 30px;
            background: rgba(255, 255, 255, 0.85);
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.25);
            position: relative;
            padding: 60px 20px 20px 20px;
            backdrop-filter: blur(6px);
        }

        .dashboard-title {
            text-align: center;
            font-size: 32px;
            margin-bottom: 10px;
            color: #333;
            font-weight: bold;
        }

        .welcome-text {
            text-align: center;
            font-size: 20px;
            margin-bottom: 30px;
            color: #555;
        }

        .school-logo, .BSIS-logo {
            position: absolute;
            top: 15px;
            width: 90px;
            height: 90px;
            background: rgba(255,255,255,0.6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            backdrop-filter: blur(4px);
        }

        .school-logo { left: 20px; }
        .BSIS-logo { right: 20px; }

        .school-logo img, .BSIS-logo img {
            width: 70%;
            height: 70%;
            object-fit: contain;
        }
    </style>
</head>
<body>

<div class="overlay-bg"></div>

<div class="sidebar">
    <h2>Menu</h2>
    <a href="#" class="menu-link">Profile</a>
    <a href="#" class="menu-link">Settings</a>
    <a href="logout.php" class="menu-link logout-link">Logout</a>
</div>

<div class="main-content">
    <div class="school-logo">
        <img src="pics/cca.png" alt="School Logo">
    </div>
    <div class="BSIS-logo">
        <img src="pics/icslis.png" alt="BSIS Logo">
    </div>

    <div class="dashboard-title">Dashboard</div>
    <div class="welcome-text">
        Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> 👋
    </div>
</div>

</body>
</html>
