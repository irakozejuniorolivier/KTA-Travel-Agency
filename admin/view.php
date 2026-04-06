<?php
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM contacts WHERE id = $id");
$contact = $result->fetch_assoc();

if (!$contact) {
    header('Location: dashboard.php');
    exit;
}

// Mark as read
$conn->query("UPDATE contacts SET status = 'read' WHERE id = $id AND status = 'new'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Contact - KTA Travel Agency</title>
    <link rel="icon" type="image/jpeg" href="../images/logo/logo.jpeg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: #f5f7fa;
        }
        .header { 
            background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
            padding: 1.5rem 2rem;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            border-bottom: 3px solid #dc143c;
        }
        .header h1 {
            font-size: 1.5rem;
            color: #1a1a1a;
            font-weight: 700;
        }
        .header h1 i {
            color: #dc143c;
            margin-right: 0.5rem;
        }
        .container { 
            max-width: 900px; 
            margin: 2rem auto; 
            padding: 0 1.5rem;
        }
        .back-btn { 
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: #fff;
            color: #333;
            padding: 0.8rem 1.5rem;
            border-radius: 10px;
            text-decoration: none;
            margin-bottom: 1.5rem;
            border: 2px solid #e9ecef;
            font-weight: 600;
            transition: all 0.3s;
        }
        .back-btn:hover {
            background: #f8f9fa;
            border-color: #dc143c;
            color: #dc143c;
            transform: translateX(-5px);
        }
        .contact-card { 
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .contact-header { 
            background: linear-gradient(135deg, #dc143c, #ff1744);
            color: #fff;
            padding: 2rem;
        }
        .contact-header h2 {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }
        .contact-header p {
            opacity: 0.9;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .contact-body {
            padding: 2rem;
        }
        .info-group { 
            margin-bottom: 1.8rem;
            padding-bottom: 1.8rem;
            border-bottom: 1px solid #f0f0f0;
        }
        .info-group:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .info-group label { 
            display: block;
            color: #666;
            font-size: 0.85rem;
            margin-bottom: 0.6rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .info-group .value {
            color: #333;
            font-size: 1rem;
            line-height: 1.6;
        }
        .info-group a {
            color: #007bff;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .info-group a:hover {
            color: #0056b3;
            text-decoration: underline;
        }
        .message-box { 
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid #dc143c;
            color: #333;
            line-height: 1.8;
        }
        .delete-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: #dc3545;
            color: #fff;
            padding: 0.9rem 1.8rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            margin-top: 1.5rem;
        }
        .delete-btn:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220,53,69,0.3);
        }
        @media (max-width: 768px) {
            .header {
                padding: 1.2rem 1rem;
            }
            .header h1 {
                font-size: 1.2rem;
            }
            .container {
                padding: 0 1rem;
                margin: 1.5rem auto;
            }
            .contact-header {
                padding: 1.5rem;
            }
            .contact-header h2 {
                font-size: 1.4rem;
            }
            .contact-body {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-envelope-open"></i> Message Details</h1>
    </div>
    <div class="container">
        <a href="dashboard.php" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
        <div class="contact-card">
            <div class="contact-header">
                <h2><?php echo htmlspecialchars($contact['name']); ?></h2>
                <p>
                    <i class="far fa-clock"></i>
                    <?php echo date('F d, Y - h:i A', strtotime($contact['created_at'])); ?>
                </p>
            </div>
            <div class="contact-body">
                <div class="info-group">
                    <label>Email Address</label>
                    <div class="value">
                        <a href="mailto:<?php echo $contact['email']; ?>">
                            <i class="fas fa-envelope"></i>
                            <?php echo htmlspecialchars($contact['email']); ?>
                        </a>
                    </div>
                </div>
                <div class="info-group">
                    <label>Phone Number</label>
                    <div class="value">
                        <a href="tel:<?php echo $contact['phone']; ?>">
                            <i class="fas fa-phone"></i>
                            <?php echo htmlspecialchars($contact['phone']); ?>
                        </a>
                    </div>
                </div>
                <div class="info-group">
                    <label>Subject</label>
                    <div class="value"><?php echo htmlspecialchars($contact['subject']); ?></div>
                </div>
                <div class="info-group">
                    <label>Message</label>
                    <div class="message-box"><?php echo nl2br(htmlspecialchars($contact['message'])); ?></div>
                </div>
                <a href="#" onclick="showDeleteModal(event, <?php echo $contact['id']; ?>)" class="delete-btn">
                    <i class="fas fa-trash"></i> Delete Message
                </a>
            </div>
        </div>
    </div>

    <div class="delete-modal" id="deleteModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.7);z-index:10000;align-items:center;justify-content:center;">
        <div style="background:#fff;border-radius:20px;padding:2.5rem 2rem;max-width:420px;width:90%;text-align:center;box-shadow:0 25px 70px rgba(0,0,0,0.3);">
            <div style="font-size:4.5rem;color:#dc3545;margin-bottom:1.2rem;">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h3 style="font-size:1.6rem;color:#333;margin-bottom:0.6rem;font-weight:700;">Delete Message?</h3>
            <p style="font-size:1rem;color:#666;line-height:1.5;margin-bottom:2rem;">Are you sure you want to delete this message? This action cannot be undone.</p>
            <div style="display:flex;gap:1rem;">
                <button onclick="closeDeleteModal()" style="flex:1;padding:0.9rem 1.5rem;border-radius:10px;font-size:1rem;font-weight:600;cursor:pointer;background:#f8f9fa;color:#333;border:2px solid #e9ecef;">Cancel</button>
                <a href="dashboard.php?delete=<?php echo $contact['id']; ?>" style="flex:1;padding:0.9rem 1.5rem;border-radius:10px;font-size:1rem;font-weight:600;background:linear-gradient(135deg,#dc3545,#c82333);color:#fff;text-decoration:none;display:inline-block;box-shadow:0 4px 15px rgba(220,53,69,0.3);">Delete</a>
            </div>
        </div>
    </div>

    <script>
        function showDeleteModal(e, id) {
            e.preventDefault();
            document.getElementById('deleteModal').style.display = 'flex';
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }
    </script>
</body>
</html>
