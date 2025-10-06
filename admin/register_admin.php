<?php
// Strict error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Absolute path inclusion
require __DIR__ . '/../components/connect.php';

// Session handling with security parameters
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 86400,
        'path' => '/',
        'domain' => $_SERVER['HTTP_HOST'],
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}

// Only redirect to dashboard if already logged in (not during registration)
if (isset($_SESSION['admin_id']) && !isset($_POST['submit'])) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    // Validate and sanitize inputs
    $name = trim($_POST['name'] ?? '');
    $pass = trim($_POST['pass'] ?? '');
    $cpass = trim($_POST['cpass'] ?? '');

    // Validation checks
    if (empty($name)) {
        $errors[] = 'Username is required';
    } elseif (!preg_match('/^[a-zA-Z0-9_]{4,20}$/', $name)) {
        $errors[] = 'Username must be 4-20 characters (letters, numbers, _)';
    }

    if (empty($pass)) {
        $errors[] = 'Password is required';
    } elseif (strlen($pass) < 8) {
        $errors[] = 'Password must be at least 8 characters';
    }

    if ($pass !== $cpass) {
        $errors[] = 'Passwords do not match';
    }

    // Check if username exists only if no errors so far
    if (empty($errors)) {
        try {
            $check_admin = $conn->prepare("SELECT id FROM `admins` WHERE name = ?");
            $check_admin->execute([$name]);
            
            if ($check_admin->rowCount() > 0) {
                $errors[] = 'Username already exists';
            } else {
                // Secure password hashing
                $hashed_password = password_hash($pass, PASSWORD_BCRYPT);
                
                $insert_admin = $conn->prepare("INSERT INTO `admins` (name, password, created_at) VALUES (?, ?, NOW())");
                $insert_admin->execute([$name, $hashed_password]);
                
                // Set success flag instead of immediate redirect
                $success = true;
                
                // Option 1: Auto-login the new admin
                $_SESSION['admin_id'] = $conn->lastInsertId();
                $_SESSION['admin_name'] = $name;
                
                // Option 2: Redirect to login with success message
                // $_SESSION['register_success'] = 'Registration successful! Please login';
                // header('Location: admin_login.php');
                // exit;
            }
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            $errors[] = 'Registration failed. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="stylesheet" href="../css/admin_style.css">
    <style>
        .error-box {
            background-color: #ffebee;
            border-left: 4px solid #f44336;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .success-box {
            background-color: #e8f5e9;
            border-left: 4px solid #4caf50;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<?php if (!isset($_SESSION['admin_id'])): ?>
    <section class="form-container">
        <form action="" method="post" autocomplete="off">
            <h3>Admin Registration</h3>
            
            <?php if ($success): ?>
                <div class="success-box">
                    Registration successful! Redirecting...
                    <script>
                        setTimeout(() => {
                            window.location.href = 'dashboard.php';
                        }, 2000);
                    </script>
                </div>
            <?php elseif (!empty($errors)): ?>
                <div class="error-box">
                    <?php foreach ($errors as $error): ?>
                        <p><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="input-group">
                <label for="name">Username</label>
                <input type="text" name="name" id="name" required 
                       placeholder="Enter username (4-20 chars)" 
                       pattern="[a-zA-Z0-9_]{4,20}" 
                       title="Letters, numbers, underscore only (4-20 chars)"
                       value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>"
                       class="box">
            </div>

            <div class="input-group">
                <label for="pass">Password</label>
                <input type="password" name="pass" id="pass" required
                       placeholder="Enter password (min 8 chars)"
                       minlength="8"
                       class="box">
            </div>

            <div class="input-group">
                <label for="cpass">Confirm Password</label>
                <input type="password" name="cpass" id="cpass" required
                       placeholder="Confirm your password"
                       minlength="8"
                       class="box">
            </div>

            <input type="submit" value="Register" class="btn" name="submit">
            <p class="register-link">Already have an account? <a href="admin_login.php">Login here</a></p>
        </form>
    </section>
<?php else: ?>
    <section class="form-container">
        <div class="message">
            You are already logged in as <?= htmlspecialchars($_SESSION['admin_name']) ?>.
            <a href="dashboard.php" class="btn">Go to Dashboard</a>
        </div>
    </section>
<?php endif; ?>

<script src="../js/admin_script.js"></script>
</body>
</html>