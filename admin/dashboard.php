<?php
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM contacts WHERE id = $id");
    header('Location: dashboard.php');
    exit;
}

// Handle status update
if (isset($_GET['status'])) {
    $id = intval($_GET['id']);
    $status = $_GET['status'];
    $conn->query("UPDATE contacts SET status = '$status' WHERE id = $id");
    header('Location: dashboard.php');
    exit;
}

// Get contacts
$result = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");

// Check if welcome popup should be shown
$showWelcome = false;
if (isset($_SESSION['show_welcome'])) {
    $showWelcome = true;
    unset($_SESSION['show_welcome']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - KTA Travel Agency</title>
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
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 3px solid #dc143c;
        }
        .header-content {
            max-width: 1400px;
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
            flex-shrink: 0;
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
            margin-bottom: 0.2rem;
        }
        .header-title span {
            font-size: 0.85rem;
            color: #666;
            font-weight: 500;
        }
        .btn-logout {
            background: linear-gradient(135deg, #dc143c, #ff1744);
            color: #fff;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.95rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            box-shadow: 0 4px 15px rgba(220,20,60,0.25);
        }
        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(220,20,60,0.35);
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 1.5rem;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .stat-card {
            background: #fff;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(220,20,60,0.15);
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #dc143c, #ff1744);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #fff;
            flex-shrink: 0;
        }
        .stat-info h3 {
            font-size: 1.8rem;
            color: #333;
            font-weight: 700;
        }
        .stat-info p {
            color: #666;
            font-size: 0.85rem;
        }
        .table-container {
            background: transparent;
            border-radius: 0;
            box-shadow: none;
            overflow: visible;
        }
        .table-header {
            padding: 0 0 1.5rem 0;
            background: transparent;
            color: #333;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .table-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a1a1a;
        }
        .table-header h2 i {
            color: #dc143c;
            margin-right: 0.5rem;
        }
        .messages-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.2rem;
        }
        .message-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            transition: all 0.3s;
            border: 1px solid #f0f0f0;
            position: relative;
        }
        .message-card:hover {
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        .message-card.unread {
            border-left: 4px solid #dc143c;
            background: #fffbfb;
        }
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
            gap: 1rem;
        }
        .message-user {
            flex: 1;
        }
        .message-user h3 {
            font-size: 1.1rem;
            color: #1a1a1a;
            margin-bottom: 0.3rem;
            font-weight: 600;
        }
        .message-user p {
            font-size: 0.9rem;
            color: #666;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .message-user p i {
            color: #dc143c;
            font-size: 0.85rem;
        }
        .message-badge {
            padding: 0.35rem 0.8rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .badge-new {
            background: #dc143c;
            color: #fff;
        }
        .badge-read {
            background: #e9ecef;
            color: #6c757d;
        }
        .message-content {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border: 1px solid #e9ecef;
        }
        .message-content p {
            color: #555;
            line-height: 1.6;
            font-size: 0.95rem;
            margin: 0;
        }
        .message-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }
        .message-date {
            font-size: 0.85rem;
            color: #999;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .message-date i {
            font-size: 0.8rem;
        }
        .message-actions {
            display: flex;
            gap: 0.6rem;
        }
        .btn-action {
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn-view {
            background: #007bff;
            color: #fff;
        }
        .btn-view:hover {
            background: #0056b3;
            transform: translateY(-1px);
        }
        .btn-delete {
            background: #fff;
            color: #dc3545;
            border: 1px solid #dc3545;
        }
        .btn-delete:hover {
            background: #dc3545;
            color: #fff;
            transform: translateY(-1px);
        }
        @media (min-width: 769px) and (max-width: 1200px) {
            .messages-grid {
                grid-template-columns: repeat(2, 1fr);
            }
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
            .header-title span {
                font-size: 0.75rem;
            }
            .btn-logout {
                padding: 0.7rem 1.2rem;
                font-size: 0.85rem;
            }
            .btn-logout span {
                display: none;
            }
            .container {
                padding: 1rem;
            }
            .stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.8rem;
            }
            .stat-card {
                padding: 1rem;
                flex-direction: column;
                text-align: center;
            }
            .stat-icon {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
                margin-bottom: 0.5rem;
            }
            .stat-info h3 {
                font-size: 1.6rem;
            }
            .stat-info p {
                font-size: 0.75rem;
            }
            .messages-grid {
                grid-template-columns: 1fr;
            }
            .stat-info p {
                font-size: 0.75rem;
            }
            .table-header {
                padding: 0 0 1rem 0;
            }
            .table-header h2 {
                font-size: 1.2rem;
            }
            .message-card {
                padding: 1.2rem;
            }
            .message-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .message-user h3 {
                font-size: 1rem;
            }
            .message-user p {
                font-size: 0.85rem;
            }
            .message-content {
                padding: 0.9rem;
            }
            .message-content p {
                font-size: 0.9rem;
            }
            .message-footer {
                flex-direction: column;
                align-items: flex-start;
            }
            .message-actions {
                width: 100%;
                justify-content: space-between;
            }
            .btn-action {
                flex: 1;
                justify-content: center;
                padding: 0.7rem 1rem;
                font-size: 0.8rem;
            }
        }
        .logout-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.75);
            z-index: 10000;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .logout-modal-content {
            background: #fff;
            border-radius: 25px;
            padding: 3rem 2.5rem;
            max-width: 450px;
            width: 90%;
            text-align: center;
            box-shadow: 0 25px 70px rgba(0,0,0,0.3);
            animation: slideUp 0.4s ease;
        }
        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .logout-icon {
            font-size: 5rem;
            color: #dc143c;
            margin-bottom: 1.5rem;
            animation: wave 0.6s ease;
        }
        @keyframes wave {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-15deg); }
            75% { transform: rotate(15deg); }
        }
        .logout-modal-content h3 {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 0.8rem;
            font-weight: 700;
        }
        .logout-modal-content p {
            font-size: 1.05rem;
            color: #666;
            line-height: 1.6;
            margin-bottom: 2rem;
        }
        .logout-progress {
            width: 100%;
            height: 6px;
            background: #f0f0f0;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 1.5rem;
        }
        .logout-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #dc143c, #ff1744);
            border-radius: 10px;
            animation: progress 2s ease-in-out;
        }
        @keyframes progress {
            from { width: 0%; }
            to { width: 100%; }
        }
        .delete-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 10000;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }
        .delete-modal-content {
            background: #fff;
            border-radius: 20px;
            padding: 2.5rem 2rem;
            max-width: 420px;
            width: 90%;
            text-align: center;
            box-shadow: 0 25px 70px rgba(0,0,0,0.3);
            animation: slideUp 0.4s ease;
        }
        .delete-icon {
            font-size: 4.5rem;
            color: #dc3545;
            margin-bottom: 1.2rem;
            animation: shake 0.5s ease;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
        .delete-modal-content h3 {
            font-size: 1.6rem;
            color: #333;
            margin-bottom: 0.6rem;
            font-weight: 700;
        }
        .delete-modal-content p {
            font-size: 1rem;
            color: #666;
            line-height: 1.5;
            margin-bottom: 2rem;
        }
        .delete-modal-actions {
            display: flex;
            gap: 1rem;
        }
        .modal-btn {
            flex: 1;
            padding: 0.9rem 1.5rem;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            text-decoration: none;
            display: inline-block;
        }
        .btn-cancel {
            background: #f8f9fa;
            color: #333;
            border: 2px solid #e9ecef;
        }
        .btn-cancel:hover {
            background: #e9ecef;
            transform: translateY(-2px);
        }
        .btn-confirm-delete {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: #fff;
            box-shadow: 0 4px 15px rgba(220,53,69,0.3);
        }
        .btn-confirm-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220,53,69,0.4);
        }
        @media (max-width: 480px) {
            .delete-modal-content {
                padding: 2rem 1.5rem;
            }
            .delete-icon {
                font-size: 3.5rem;
            }
            .delete-modal-content h3 {
                font-size: 1.4rem;
            }
            .delete-modal-content p {
                font-size: 0.95rem;
            }
            .modal-btn {
                padding: 0.8rem 1.2rem;
                font-size: 0.9rem;
            }
        }
        .welcome-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.75);
            z-index: 10000;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }
        .welcome-modal-content {
            background: #fff;
            border-radius: 25px;
            padding: 3rem 2.5rem;
            max-width: 450px;
            width: 90%;
            text-align: center;
            box-shadow: 0 25px 70px rgba(0,0,0,0.3);
            animation: slideUp 0.4s ease;
        }
        .welcome-icon {
            font-size: 5rem;
            color: #28a745;
            margin-bottom: 1.5rem;
            animation: bounce 0.6s ease;
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        .welcome-modal-content h3 {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 0.8rem;
            font-weight: 700;
        }
        .welcome-modal-content p {
            font-size: 1.05rem;
            color: #666;
            line-height: 1.6;
            margin-bottom: 2rem;
        }
        .welcome-progress {
            width: 100%;
            height: 6px;
            background: #f0f0f0;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 1.5rem;
        }
        .welcome-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #28a745, #20c997);
            border-radius: 10px;
            animation: progress 2s ease-in-out;
        }
        @media (max-width: 480px) {
            .logout-modal-content {
                padding: 2.5rem 2rem;
            }
            .logout-icon {
                font-size: 4rem;
            }
            .logout-modal-content h3 {
                font-size: 1.5rem;
            }
            .logout-modal-content p {
                font-size: 0.95rem;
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
                    <h1>Admin Dashboard</h1>
                    <span>KTA Travel Agency</span>
                </div>
            </div>
            <div style="display: flex; gap: 1rem; align-items: center;">
                <a href="profile.php" class="btn-logout" style="background: linear-gradient(135deg, #6c757d, #5a6268);">
                    <i class="fas fa-user-circle"></i>
                    <span>Profile</span>
                </a>
                <a href="#" onclick="showLogoutModal(event)" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="stats">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-envelope"></i></div>
                <div class="stat-info">
                    <h3><?php echo $result->num_rows; ?></h3>
                    <p>Total Messages</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-envelope-open"></i></div>
                <div class="stat-info">
                    <h3><?php echo $conn->query("SELECT COUNT(*) as c FROM contacts WHERE status='new'")->fetch_assoc()['c']; ?></h3>
                    <p>Unread Messages</p>
                </div>
            </div>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h2><i class="fas fa-inbox"></i> Contact Messages</h2>
            </div>
            <div class="messages-grid">
                <?php while ($row = $result->fetch_assoc()): ?>
                <div class="message-card <?php echo $row['status'] == 'new' ? 'unread' : ''; ?>">
                    <div class="message-header">
                        <div class="message-user">
                            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                            <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($row['email']); ?></p>
                        </div>
                        <span class="message-badge <?php echo $row['status'] == 'new' ? 'badge-new' : 'badge-read'; ?>">
                            <?php echo $row['status'] == 'new' ? 'New' : 'Read'; ?>
                        </span>
                    </div>
                    <div class="message-content">
                        <p><?php echo htmlspecialchars($row['message']); ?></p>
                    </div>
                    <div class="message-footer">
                        <span class="message-date">
                            <i class="far fa-clock"></i>
                            <?php echo date('M d, Y - h:i A', strtotime($row['created_at'])); ?>
                        </span>
                        <div class="message-actions">
                            <a href="view.php?id=<?php echo $row['id']; ?>" class="btn-action btn-view">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <a href="#" onclick="showDeleteModal(event, <?php echo $row['id']; ?>)" class="btn-action btn-delete">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <div class="logout-modal" id="logoutModal">
        <div class="logout-modal-content">
            <div class="logout-icon">
                <i class="fas fa-hand-wave"></i>
            </div>
            <h3>Thank You!</h3>
            <p>We appreciate your time managing KTA Travel Agency. You're being logged out securely.</p>
            <div class="logout-progress">
                <div class="logout-progress-bar"></div>
            </div>
        </div>
    </div>

    <div class="welcome-modal" id="welcomeModal">
        <div class="welcome-modal-content">
            <div class="welcome-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3>Welcome Back!</h3>
            <p>You've successfully logged in to KTA Travel Agency Admin Dashboard. Loading your dashboard...</p>
            <div class="welcome-progress">
                <div class="welcome-progress-bar"></div>
            </div>
        </div>
    </div>

    <div class="delete-modal" id="deleteModal">
        <div class="delete-modal-content">
            <div class="delete-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h3>Delete Message?</h3>
            <p>Are you sure you want to delete this message? This action cannot be undone.</p>
            <div class="delete-modal-actions">
                <button onclick="closeDeleteModal()" class="modal-btn btn-cancel">Cancel</button>
                <a href="#" id="confirmDeleteBtn" class="modal-btn btn-confirm-delete">Delete</a>
            </div>
        </div>
    </div>

    <script>
        function showLogoutModal(e) {
            e.preventDefault();
            const modal = document.getElementById('logoutModal');
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            
            setTimeout(() => {
                window.location.href = 'logout.php';
            }, 2000);
        }

        function showDeleteModal(e, id) {
            e.preventDefault();
            const modal = document.getElementById('deleteModal');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            confirmBtn.href = '?delete=' + id;
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }

        <?php if ($showWelcome): ?>
        window.addEventListener('DOMContentLoaded', function() {
            const welcomeModal = document.getElementById('welcomeModal');
            welcomeModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            
            setTimeout(() => {
                welcomeModal.style.display = 'none';
                document.body.style.overflow = '';
            }, 2000);
        });
        <?php endif; ?>
    </script>
</body>
</html>
