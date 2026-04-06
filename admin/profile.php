<?php
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}

$success = '';
$error = '';

// Get current admin data
$admin_id = $_SESSION['admin_id'];
$stmt = $conn->prepare("SELECT username, email FROM admins WHERE id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Verify current password
    $stmt = $conn->prepare("SELECT password FROM admins WHERE id = ?");
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    if (!password_verify($current_password, $result['password'])) {
        $error = 'Current password is incorrect';
    } else {
        // Update username and email
        if (!empty($new_username)) {
            $stmt = $conn->prepare("UPDATE admins SET username = ?, email = ? WHERE id = ?");
            $stmt->bind_param("ssi", $new_username, $email, $admin_id);
            $stmt->execute();
            $_SESSION['admin_username'] = $new_username;
        }
        
        // Update password if provided
        if (!empty($new_password)) {
            if ($new_password !== $confirm_password) {
                $error = 'New passwords do not match';
            } elseif (strlen($new_password) < 6) {
                $error = 'Password must be at least 6 characters';
            } else {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE admins SET password = ? WHERE id = ?");
                $stmt->bind_param("si", $hashed, $admin_id);
                $stmt->execute();
            }
        }
        
        if (empty($error)) {
            $success = 'Profile updated successfully';
            // Refresh admin data
            $stmt = $conn->prepare("SELECT username, email FROM admins WHERE id = ?");
            $stmt->bind_param("i", $admin_id);
            $stmt->execute();
            $admin = $stmt->get_result()->fetch_assoc();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings - KTA Travel Agency</title>
    <link rel="icon" type="image/jpeg" href="../images/logo/logo.jpeg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
        }
        .header {
            background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
            padding: 1.2rem 1.5rem;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            border-bottom: 3px solid #dc143c;
        }
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 1.2rem;
        }
        .logo-circle {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid #dc143c;
            box-shadow: 0 4px 12px rgba(220,20,60,0.2);
        }
        .logo-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .header-title h1 {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #1a1a1a, #dc143c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .btn-back {
            background: linear-gradient(135deg, #dc143c, #ff1744);
            color: #fff;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            box-shadow: 0 4px 15px rgba(220,20,60,0.25);
            transition: all 0.3s;
        }
        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(220,20,60,0.35);
        }
        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }
        .profile-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .profile-header {
            background: linear-gradient(135deg, #dc143c, #ff1744);
            padding: 2rem;
            text-align: center;
            color: #fff;
        }
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 3rem;
            color: #dc143c;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        .profile-header h2 {
            font-size: 1.8rem;
            margin-bottom: 0.3rem;
        }
        .profile-header p {
            opacity: 0.9;
            font-size: 0.95rem;
        }
        .profile-body {
            padding: 2rem;
        }
        .alert {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-size: 0.95rem;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        .form-section {
            margin-bottom: 2rem;
        }
        .form-section h3 {
            color: #333;
            font-size: 1.2rem;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #f0f0f0;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            color: #555;
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        .input-wrapper {
            position: relative;
        }
        .input-wrapper .icon-left {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            pointer-events: none;
        }
        .toggle-password {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            cursor: pointer;
            font-size: 1rem;
            z-index: 10;
        }
        .toggle-password:hover {
            color: #dc143c;
        }
        .form-group input {
            width: 100%;
            padding: 0.9rem 3rem 0.9rem 3rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.3s;
            background: #f8f9fa;
        }
        .form-group input:focus {
            outline: none;
            border-color: #dc143c;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(220,20,60,0.1);
        }
        .form-note {
            font-size: 0.85rem;
            color: #666;
            margin-top: 0.4rem;
        }
        .btn-update {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #dc143c, #ff1744);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 6px 20px rgba(220,20,60,0.3);
        }
        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(220,20,60,0.4);
        }
        @media (max-width: 768px) {
            .header {
                padding: 1rem;
            }
            .header-left {
                gap: 0.8rem;
            }
            .logo-circle {
                width: 45px;
                height: 45px;
            }
            .header-title h1 {
                font-size: 1.1rem;
            }
            .btn-back {
                padding: 0.7rem 1.2rem;
                font-size: 0.85rem;
            }
            .btn-back span {
                display: none;
            }
            .container {
                padding: 0 1rem;
                margin: 1rem auto;
            }
            .profile-header {
                padding: 1.5rem;
            }
            .profile-avatar {
                width: 80px;
                height: 80px;
                font-size: 2.5rem;
            }
            .profile-header h2 {
                font-size: 1.5rem;
            }
            .profile-body {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <div class="header-left">
                <div class="logo-circle">
                    <img src="../images/logo/logo.jpeg" alt="KTA">
                </div>
                <div class="header-title">
                    <h1>Profile Settings</h1>
                </div>
            </div>
            <a href="dashboard.php" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Dashboard</span>
            </a>
        </div>
    </div>

    <div class="container">
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <h2><?php echo htmlspecialchars($_SESSION['admin_username']); ?></h2>
                <p>Administrator Account</p>
            </div>
            <div class="profile-body">
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-section">
                        <h3><i class="fas fa-user-circle"></i> Account Information</h3>
                        <div class="form-group">
                            <label>Username</label>
                            <div class="input-wrapper">
                                <input type="text" name="username" value="<?php echo htmlspecialchars($admin['username']); ?>" required>
                                <i class="fas fa-user icon-left"></i>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <div class="input-wrapper">
                                <input type="email" name="email" value="<?php echo htmlspecialchars($admin['email'] ?? ''); ?>">
                                <i class="fas fa-envelope icon-left"></i>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3><i class="fas fa-key"></i> Change Password</h3>
                        <div class="form-group">
                            <label>Current Password</label>
                            <div class="input-wrapper">
                                <input type="password" name="current_password" id="current_password" required>
                                <i class="fas fa-lock icon-left"></i>
                                <i class="fas fa-eye toggle-password" onclick="togglePassword('current_password')"></i>
                            </div>
                            <p class="form-note">Required to save any changes</p>
                        </div>
                        <div class="form-group">
                            <label>New Password</label>
                            <div class="input-wrapper">
                                <input type="password" name="new_password" id="new_password">
                                <i class="fas fa-key icon-left"></i>
                                <i class="fas fa-eye toggle-password" onclick="togglePassword('new_password')"></i>
                            </div>
                            <p class="form-note">Leave blank to keep current password</p>
                        </div>
                        <div class="form-group">
                            <label>Confirm New Password</label>
                            <div class="input-wrapper">
                                <input type="password" name="confirm_password" id="confirm_password">
                                <i class="fas fa-key icon-left"></i>
                                <i class="fas fa-eye toggle-password" onclick="togglePassword('confirm_password')"></i>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-update">
                        <i class="fas fa-save"></i> Update Profile
                    </button>
                </form>
            </div>
        </div>
    </div>
    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            const icon = input.nextElementSibling.nextElementSibling;
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
