<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Agar user login nahi hai to redirect karo
if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

// User info
$username = htmlspecialchars($_SESSION['username']);
$role     = htmlspecialchars($_SESSION['role']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f4f6f9;
        }

        /* Navbar */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #2c3e50;
            padding: 10px 25px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }

        .navbar img {
            height: 90px;
            border-radius: 8px;
        }

        .navbar a {
            color: #ecf0f1;
            text-decoration: none;
            margin-left: 20px;
            font-weight: 500;
            transition: 0.3s;
        }

        .navbar a:hover {
            color: #1abc9c;
        }

        /* Right side nav */
        .nav-links {
            display: flex;
            align-items: center;
        }

        /* Welcome message */
        .welcome {
            margin: 20px;
            padding: 15px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            font-size: 18px;
            color: #34495e;
        }

        .welcome strong {
            color: #1abc9c;
        }

        hr {
            border: none;
            height: 2px;
            background: linear-gradient(to right, #1abc9c, #3498db);
            margin: 10px 0 20px 0;
        }

        /* Responsive */
        @media(max-width: 768px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .nav-links {
                flex-wrap: wrap;
                margin-top: 10px;
            }

            .navbar a {
                margin: 8px 10px 0 0;
            }
        }

        /* Table */
        table {
            width: 95%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #ffffff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        table th, table td {
            padding: 14px 18px;
            text-align: left;
        }

        table thead {
            background: linear-gradient(to right, #1abc9c, #3498db);
            color: #fff;
        }

        table th {
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-size: 14px;
        }

        table tbody tr {
            border-bottom: 1px solid #ecf0f1;
            transition: 0.3s;
        }

        table tbody tr:hover {
            background: #f9fdfd;
            transform: scale(1.01);
        }

        table td {
            font-size: 15px;
            color: #2c3e50;
        }

        /* Zebra effect */
        table tbody tr:nth-child(even) {
            background: #f8fafa;
        }

        /* Responsive Table */
        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
                width: 100%;
            }

            thead {
                display: none;
            }

            tbody tr {
                margin-bottom: 15px;
                border-radius: 10px;
                box-shadow: 0 2px 6px rgba(0,0,0,0.08);
                background: #fff;
                padding: 10px;
            }

            tbody td {
                text-align: right;
                position: relative;
                padding-left: 50%;
            }

            tbody td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: 45%;
                text-align: left;
                font-weight: bold;
                color: #3498db;
            }
        }
    </style>
</head>
<body>

    <!-- Top Navigation -->
    <div class="navbar">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSlCs2e74gTKRizcvf969mGJaQTuS3UB-UGJkfallVz4A&s&ec=73068120" alt="logo">
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="new_demand.php">New Demand</a>
            <a href="all_demands.php">All Demands</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <!-- Welcome Message -->
    <div class="welcome">
        <p>👋 Welcome, <strong><?php echo $username; ?></strong> (<?php echo $role; ?>)</p>
    </div>
    <hr>

</body>
</html>
