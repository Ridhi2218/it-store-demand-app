<?php
require_once 'config.php';

// If already logged in, redirect based on role
if (isset($_SESSION['username']) && isset($_SESSION['role'])) {
    switch ($_SESSION['role']) {
        case 'user':
            header('Location: user/dashboard.php');
            exit();
        case 'adigh':
            header('Location: adigh/dashboard.php');
            exit();
        case 'it':
            header('Location: it/dashboard.php');
            exit();
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_username = trim($_POST['username']);
    $password       = $_POST['password'];

    if (empty($login_username) || empty($password)) {
        $error = "Please enter both username and password";
    } else {
        // ── MySQLi prepared statement (NOT PDO) ──────────────────────────────
        $sql  = "SELECT id, username, password, role FROM user WHERE username = ?";
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            $error = "Database error: " . $conn->error;
        } else {
            $stmt->bind_param("s", $login_username);
            $stmt->execute();
            $result = $stmt->get_result();
            $user   = $result->fetch_assoc();
            $stmt->close();

            if ($user) {
                $password_match = false;

                // 1. MD5 hash (test users and legacy)
                if ($user['password'] === md5($password)) {
                    $password_match = true;
                }
                // 2. Plain text (development only – remove in production)
                elseif ($user['password'] === $password) {
                    $password_match = true;
                }

                if ($password_match) {
                    $_SESSION['user_id']  = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role']     = $user['role'];

                    switch ($user['role']) {
                        case 'user':
                            header('Location: user/dashboard.php');
                            exit();
                        case 'adigh':
                            header('Location: adigh/dashboard.php');
                            exit();
                        case 'it':
                            header('Location: it/dashboard.php');
                            exit();
                        default:
                            header('Location: user/dashboard.php');
                            exit();
                    }
                } else {
                    $error = "❌ Invalid username or password";
                }
            } else {
                $error = "❌ Invalid username or password";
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
    <title>CFEES - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header {
            background: white;
            padding: 20px 40px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo-container img { width: 80px; height: 80px; border-radius: 50%; }

        .header-text h1 {
            font-size: 20px; color: #333; font-weight: 600;
            margin-bottom: 5px;
            font-family: 'Noto Sans Devanagari', sans-serif;
        }

        .header-text h2 { font-size: 24px; color: #000; font-weight: 700; }

        .navbar { background: linear-gradient(135deg, #165a92, #0d3d5e); height: 50px; }

        .main-container {
            flex: 1; display: flex;
            justify-content: center; align-items: center; padding: 40px 20px;
        }

        .login-container {
            background: white; padding: 40px; border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2); width: 100%; max-width: 450px;
        }

        .login-header { text-align: center; margin-bottom: 30px; }
        .login-header h1 { color: #333; font-size: 32px; margin-bottom: 10px; }
        .login-header p  { color: #666; font-size: 14px; }

        .form-group { margin-bottom: 20px; }

        .form-group label {
            display: block; margin-bottom: 8px;
            color: #333; font-weight: 600; font-size: 15px;
        }

        .form-group input {
            width: 100%; padding: 14px;
            border: 2px solid #e0e0e0; border-radius: 8px;
            font-size: 15px; transition: border-color 0.3s;
        }

        .form-group input:focus {
            outline: none; border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }

        .error-message {
            background: #fee; color: #c33; padding: 14px;
            border-radius: 8px; margin-bottom: 20px;
            border-left: 4px solid #c33; font-weight: 600;
        }

        .btn-login {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; border: none; border-radius: 8px;
            font-size: 16px; font-weight: 600; cursor: pointer;
            transition: transform 0.2s; text-transform: uppercase; letter-spacing: 0.5px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102,126,234,0.4);
        }

        .test-credentials {
            margin-top: 30px; padding: 20px;
            background: #f0f7ff; border-radius: 8px;
            border-left: 4px solid #667eea;
        }

        .test-credentials h3 { font-size: 15px; color: #667eea; margin-bottom: 12px; font-weight: 700; }

        .credential-item {
            font-size: 13px; color: #444; margin: 8px 0;
            padding: 8px; background: white; border-radius: 5px;
            border: 1px solid #d0e8ff;
        }

        .credential-item strong { color: #667eea; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo-container">
            <img src="cfees_logo.png" alt="CFEES Logo" onerror="this.style.display='none'">
        </div>
        <div class="header-text">
            <h1>अग्नि, विस्फोटक और पर्यावरण सुरक्षा केंद्र</h1>
            <h2>CENTRE FOR FIRE, EXPLOSIVE AND ENVIRONMENT SAFETY</h2>
        </div>
    </div>

    <div class="navbar"></div>

    <div class="main-container">
        <div class="login-container">
            <div class="login-header">
                <h1>Login</h1>
                <p>Please login to continue</p>
            </div>

            <?php if ($error): ?>
                <div class="error-message"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">👤 Username</label>
                    <input type="text" id="username" name="username"
                           placeholder="Enter your username" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">🔒 Password</label>
                    <input type="password" id="password" name="password"
                           placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn-login">Login</button>
            </form>

            <div class="test-credentials">
                <h3>🔑 Test Credentials:</h3>
                <div class="credential-item"><strong>User:</strong> testuser / password</div>
                <div class="credential-item"><strong>ADIGH:</strong> testadigh / password</div>
                <div class="credential-item"><strong>IT Admin:</strong> testit / password</div>
            </div>
        </div>
    </div>
</body>
</html>