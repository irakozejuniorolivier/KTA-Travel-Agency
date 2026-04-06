<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KTA Travel Agency - Your Gateway to the World</title>
    <link rel="icon" type="image/jpeg" href="images/logo/logo.jpeg">
    <link rel="stylesheet" href="css/style.css?v=2.5">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .message-modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.7);z-index:10000;align-items:center;justify-content:center;animation:fadeIn 0.3s ease}.message-modal-content{background:#fff;border-radius:20px;padding:3rem 2rem;max-width:450px;width:90%;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,0.3);animation:slideUp 0.4s ease}@keyframes fadeIn{from{opacity:0}to{opacity:1}}@keyframes slideUp{from{transform:translateY(50px);opacity:0}to{transform:translateY(0);opacity:1}}.message-icon{font-size:5rem;margin-bottom:1.5rem}.message-icon.success{color:#28a745;animation:successBounce 0.6s ease}.message-icon.error{color:#dc3545;animation:errorShake 0.6s ease}@keyframes successBounce{0%,100%{transform:scale(1)}50%{transform:scale(1.2)}}@keyframes errorShake{0%,100%{transform:translateX(0)}25%{transform:translateX(-10px)}75%{transform:translateX(10px)}}.message-modal-content h3{font-size:1.8rem;color:#333;margin-bottom:1rem}.message-modal-content p{font-size:1.1rem;color:#666;line-height:1.6;margin-bottom:2rem}.message-btn{background:linear-gradient(135deg,#dc143c,#ff1744);color:#fff;border:none;padding:1rem 3rem;border-radius:50px;font-size:1.1rem;font-weight:600;cursor:pointer;transition:all 0.3s;box-shadow:0 5px 20px rgba(220,20,60,0.3)}.message-btn:hover{transform:translateY(-2px);box-shadow:0 8px 30px rgba(220,20,60,0.4)}@media (max-width:480px){.message-modal-content{padding:2rem 1.5rem}.message-icon{font-size:4rem}.message-modal-content h3{font-size:1.5rem}.message-modal-content p{font-size:1rem}.message-btn{padding:0.9rem 2.5rem;font-size:1rem}}
    </style>
</head>
<body>
    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="preloader-content">
            <div class="logo-container">
                <div class="circle-border"></div>
                <div class="circle-border-2"></div>
                <img src="images/logo/logo.jpeg" alt="KTA Travel Agency" class="preloader-logo">
            </div>
            <h2>KTA TRAVEL AGENCY</h2>
            <p>Your Gateway to the World</p>
            <div class="loading-dots">
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
            </div>
        </div>
    </div>

    <!-- Top Bar -->
    <div class="top-bar">
        <div class="top-container">
            <div class="top-left">
                <a href="tel:0792831294"><i class="fas fa-phone"></i> +250 792 831 294</a>
                <a href="mailto:ktatravelagency1@gmail.com"><i class="fas fa-envelope"></i> ktatravelagency1@gmail.com</a>
            </div>
            <div class="top-right">
                <a href="https://www.facebook.com/profile.php?id=61571109853710" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="https://www.instagram.com/kta_travel_agency1/" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="https://www.tiktok.com/@ktatravelagency1" target="_blank"><i class="fab fa-tiktok"></i></a>
                <a href="https://wa.me/250780528140" target="_blank"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header class="main-header">
        <nav class="navbar">
            <div class="nav-container">
                <a href="index.php" class="logo">
                    <img src="images/logo/logo.jpeg" alt="KTA Travel Agency">
                    <div class="logo-text">
                        <h1>KTA TRAVEL AGENCY</h1>
                        <span>Your Gateway to the World</span>
                    </div>
                </a>
                
                <ul class="nav-menu" id="navMenu">
                    <li><a href="#home" class="nav-link"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="#services" class="nav-link"><i class="fas fa-briefcase"></i> Services</a></li>
                    <li><a href="#team" class="nav-link"><i class="fas fa-users"></i> Team</a></li>
                    <li><a href="#partnerships" class="nav-link"><i class="fas fa-handshake"></i> Partners</a></li>
                    <li><a href="#contact" class="nav-link"><i class="fas fa-envelope"></i> Contact</a></li>
                </ul>

                <a href="contact.php" class="cta-btn">Get Started</a>

                <div class="menu-toggle" onclick="toggleMenu()">
                    <div class="toggle-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </div>
        </nav>
    </header>
