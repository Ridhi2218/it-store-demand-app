<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include config which starts the session, connects to DB, and loads helpers
require_once "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login_username = trim($_POST["username"]);
    $input_password = $_POST["password"];
    $role           = isset($_POST["role"]) ? trim($_POST["role"]) : "";

    if (empty($login_username) || empty($input_password) || empty($role)) {
        $error = "Please fill in all fields and select a role.";
    } else {
        try {
            // MySQLi prepared statement – match both username AND role
            $sql  = "SELECT id, username, password, role FROM user WHERE username = ? AND role = ?";
            $stmt = $conn->prepare($sql);

            if (!$stmt) {
                throw new Exception("Failed to prepare statement: " . $conn->error);
            }

            $stmt->bind_param("ss", $login_username, $role);
            $stmt->execute();
            $result = $stmt->get_result();
            $row    = $result->fetch_assoc();
            $stmt->close();

            if ($row) {
                $password_match = false;

                // 1. MD5 hash (test users and legacy)
                if ($row["password"] === md5($input_password)) {
                    $password_match = true;
                }
                // 2. Plain text (development only – remove in production)
                elseif ($row["password"] === $input_password) {
                    $password_match = true;
                }

                if ($password_match) {
                    $_SESSION["username"] = $row["username"];
                    $_SESSION["user_id"]  = $row["id"];
                    $_SESSION["role"]     = $row["role"];

                    switch ($row["role"]) {
                        case "user":
                            header("Location: user/dashboard.php");
                            break;
                        case "adigh":
                            header("Location: adigh/dashboard.php");
                            break;
                        case "it":
                            header("Location: it/dashboard.php");
                            break;
                        default:
                            header("Location: user/dashboard.php");
                    }
                    exit();
                } else {
                    $error = "Invalid username, password, or role!";
                }
            } else {
                $error = "Invalid username, password, or role!";
            }
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CFEES - Login</title>
    <link rel="icon" type="image/png" href="favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        html { overflow-y: scroll; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #d6e6ff 0%, #e8f2ff 100%);
            min-height: 100vh;
        }

        /* ── Header ── */
        .header {
            background: white;
            padding: 20px 40px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            display: flex; align-items: center; gap: 25px;
            position: relative; z-index: 10;
        }

        .logo-circle {
            width: 100px; height: 100px;
            background: linear-gradient(135deg, #0066cc, #003d7a);
            border-radius: 50%; display: flex;
            align-items: center; justify-content: center;
            color: white; font-size: 48px; font-weight: bold;
            box-shadow: 0 4px 15px rgba(0,102,204,0.3);
            border: 4px solid #003d7a;
        }

        .logo {
            width: 100px; height: 100px;
            border-radius: 50%; object-fit: cover;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .header-text { flex: 1; }

        .header-text h1 {
            font-size: 24px; color: #333; font-weight: 600; margin-bottom: 8px;
            font-family: 'Noto Sans Devanagari', sans-serif;
        }

        .header-text h2 {
            font-size: 30px; color: #000; font-weight: 700;
            letter-spacing: 0.5px; line-height: 1.3;
        }

        /* ── Navbar ── */
        .navbar {
            background: linear-gradient(135deg, #165a92, #0d3d5e);
            height: 50px; box-shadow: 0 3px 10px rgba(0,0,0,0.2);
            position: relative; z-index: 9;
        }

        /* ── Login card ── */
        .main-wrapper {
            min-height: calc(100vh - 220px);
            display: flex; justify-content: center; align-items: center;
            padding: 50px 20px;
        }

        .login-card {
            background: white; padding: 50px 60px 60px;
            border-radius: 20px; box-shadow: 0 15px 50px rgba(0,0,0,0.15);
            width: 100%; max-width: 500px;
            border-top: 6px solid #165a92;
        }

        .login-card h3 {
            text-align: center; font-size: 36px; color: #1a1a1a;
            margin-bottom: 40px; font-weight: 700;
        }

        /* ── Form ── */
        .form-group { margin-bottom: 28px; }

        .form-group label {
            display: flex; align-items: center;
            font-size: 17px; font-weight: 600; color: #1a1a1a; margin-bottom: 12px;
        }

        .form-group label .icon { font-size: 20px; margin-right: 10px; width: 24px; }

        .form-group input,
        .form-group select {
            width: 100%; padding: 16px 20px;
            border: 2px solid #d0d0d0; border-radius: 10px;
            font-size: 16px; transition: all 0.3s;
            background: white; font-family: inherit;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none; border-color: #165a92;
            box-shadow: 0 0 0 4px rgba(22,90,146,0.1);
        }

        .form-group select {
            cursor: pointer; appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 14 14'%3E%3Cpath fill='%23333' d='M7 10L2 5h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 18px center;
            padding-right: 45px;
        }

        .btn-login {
            width: 100%; padding: 18px;
            background: linear-gradient(135deg, #8cabc9 0%, #5a89b0 100%);
            border: none; border-radius: 10px;
            color: white; font-size: 19px; font-weight: 700;
            cursor: pointer; transition: all 0.3s; margin-top: 15px;
            text-transform: uppercase; letter-spacing: 0.5px;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #5a89b0 0%, #165a92 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(22,90,146,0.4);
        }

        .btn-login:active { transform: translateY(-1px); }

        .error-message {
            background: #fee; border: 2px solid #fcc; color: #c00;
            padding: 14px; border-radius: 8px; margin-bottom: 25px;
            text-align: center; font-size: 15px; font-weight: 600;
        }

        /* ── Test credentials ── */
        .test-credentials {
            margin-top: 30px; padding: 20px;
            background: #f0f7ff; border-radius: 10px;
            border-left: 4px solid #165a92;
        }

        .test-credentials h4 { color: #165a92; margin-bottom: 12px; font-size: 16px; }

        .credential-item {
            background: white; padding: 10px 15px; margin: 8px 0;
            border-radius: 6px; font-size: 14px; border: 1px solid #d0e8ff;
        }

        .credential-item strong { color: #165a92; }

        /* ── Footer ── */
        .footer {
            background: linear-gradient(135deg, #165a92, #0d3d5e);
            color: white; text-align: center; padding: 20px;
            font-size: 14px; margin-top: 30px;
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .header { padding: 15px 20px; flex-direction: column; text-align: center; }
            .header-text h1 { font-size: 18px; }
            .header-text h2 { font-size: 22px; }
            .login-card { padding: 40px 35px; }
            .logo, .logo-circle { width: 80px; height: 80px; }
            .logo-circle { font-size: 36px; }
            .main-wrapper { min-height: calc(100vh - 180px); padding: 30px 15px; }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <div class="logo-container">
            <?php if (file_exists('cfees_logo.png')): ?>
                <img src="cfees_logo.png" alt="CFEES Logo" class="logo">
            <?php else: ?>
                <div class="logo-circle">C</div>
            <?php endif; ?>
        </div>
        <div class="header-text">
            <h1>अग्नि, विस्फोटक और पर्यावरण सुरक्षा केंद्र</h1>
            <h2>CENTRE FOR FIRE, EXPLOSIVE AND ENVIRONMENT SAFETY</h2>
        </div>
    </div>

    <!-- Blue Navigation Bar -->
    <div class="navbar"></div>

    <!-- Login Form -->
    <div class="main-wrapper">
        <div class="login-card">
            <h3>Login</h3>

            <?php if (!empty($error)): ?>
                <div class="error-message">
                    &#10060; <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <div class="form-group">
                    <label>
                        <span class="icon">&#128100;</span>
                        Username:
                    </label>
                    <input type="text" name="username"
                           placeholder="Enter your username" required autocomplete="username">
                </div>

                <div class="form-group">
                    <label>
                        <span class="icon">&#128274;</span>
                        Password:
                    </label>
                    <input type="password" name="password"
                           placeholder="Enter your password" required autocomplete="current-password">
                </div>

                <div class="form-group">
                    <label>
                        <span class="icon">&#128101;</span>
                        Select Role:
                    </label>
                    <select name="role" required>
                        <option value="">-- Select your role --</option>
                        <option value="user"  <?php echo (isset($_POST['role']) && $_POST['role']==='user')  ? 'selected' : ''; ?>>User</option>
                        <option value="adigh" <?php echo (isset($_POST['role']) && $_POST['role']==='adigh') ? 'selected' : ''; ?>>ADIGH</option>
                        <option value="it"    <?php echo (isset($_POST['role']) && $_POST['role']==='it')    ? 'selected' : ''; ?>>IT Admin</option>
                    </select>
                </div>

                <button type="submit" class="btn-login">Login</button>
            </form>

            <!-- Test Credentials Box -->
            <div class="test-credentials">
                <h4>&#128273; Test Credentials:</h4>
                <div class="credential-item"><strong>User:</strong> testuser / password</div>
                <div class="credential-item"><strong>ADIGH:</strong> testadigh / password</div>
                <div class="credential-item"><strong>IT Admin:</strong> testit / password</div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        &copy; 2026 Centre for Fire, Explosive and Environment Safety (CFEES) &mdash; All Rights Reserved
    </div>

</body>
</html>