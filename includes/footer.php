    <footer>
        <div class="footer-container">
            <div class="footer-top">
                <div class="footer-grid">
                    <div class="footer-about">
                        <div class="footer-logo">
                            <img src="images/logo/logo.jpeg" alt="KTA Travel Agency">
                            <h3>KTA TRAVEL AGENCY</h3>
                        </div>
                        <p>Your trusted partner for global opportunities. We specialize in travel, study abroad, work permits, and visa services worldwide.</p>
                        <div class="social-links">
                            <a href="https://www.facebook.com/profile.php?id=61571109853710" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.instagram.com/kta_travel_agency1/" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="https://www.tiktok.com/@ktatravelagency1" target="_blank"><i class="fab fa-tiktok"></i></a>
                            <a href="https://wa.me/250780528140" target="_blank"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>

                    <div class="footer-links">
                        <h4>Quick Links</h4>
                        <ul>
                            <li><a href="index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                            <li><a href="services.php"><i class="fas fa-chevron-right"></i> Services</a></li>
                            <li><a href="team.php"><i class="fas fa-chevron-right"></i> Our Team</a></li>
                            <li><a href="contact.php"><i class="fas fa-chevron-right"></i> Contact Us</a></li>
                        </ul>
                    </div>

                    <div class="footer-offices">
                        <h4>Global Offices</h4>
                        <ul>
                            <li><i class="fas fa-map-marker-alt"></i> <strong>Rwanda:</strong> Kigali</li>
                            <li><i class="fas fa-map-marker-alt"></i> <strong>Mauritius:</strong> Port Louis</li>
                            <li><i class="fas fa-map-marker-alt"></i> <strong>Qatar:</strong> Doha</li>
                            <li><i class="fas fa-map-marker-alt"></i> <strong>USA:</strong> Arizona</li>
                        </ul>
                    </div>

                    <div class="footer-contact">
                        <h4>Contact Us</h4>
                        <ul>
                            <li><a href="tel:+250792831294"><i class="fas fa-phone"></i> Rwanda: +250 792 831 294</a></li>
                            <li><a href="tel:+23058251776"><i class="fas fa-phone"></i> Mauritius: +230 5825 1776</a></li>
                            <li><a href="tel:+97472019192"><i class="fas fa-phone"></i> Qatar: +974 7201 9192</a></li>
                            <li><a href="tel:+15203027080"><i class="fas fa-phone"></i> USA: +1 (520) 302-7080</a></li>
                            <li><a href="mailto:ktatravelagency1@gmail.com"><i class="fas fa-envelope"></i> ktatravelagency1@gmail.com</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-bottom-content">
                    <p>&copy; <?php echo date('Y'); ?> KTA Travel Agency. All Rights Reserved.</p>
                    <p>Designed with <i class="fas fa-heart"></i> for travelers</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/250792831294?text=Hello%20KTA%20Travel%20Agency!%20I'm%20interested%20in%20learning%20more%20about%20your%20services.%20Can%20you%20help%20me%20with%20travel,%20study%20abroad,%20or%20visa%20assistance?" target="_blank" class="whatsapp-float" id="whatsappFloat">
        <i class="fab fa-whatsapp"></i>
        <span class="whatsapp-tooltip">Chat with us!</span>
    </a>

    <style>
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #25D366, #128C7E);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 25px rgba(37, 211, 102, 0.4);
            z-index: 9999;
            transition: all 0.3s ease;
            animation: pulse 2s infinite;
            text-decoration: none;
        }
        .whatsapp-float:hover {
            transform: scale(1.1) translateY(-5px);
            box-shadow: 0 12px 35px rgba(37, 211, 102, 0.6);
        }
        .whatsapp-float i {
            font-size: 32px;
            color: #fff;
        }
        .whatsapp-tooltip {
            position: absolute;
            right: 75px;
            background: #fff;
            color: #333;
            padding: 10px 15px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        .whatsapp-tooltip::after {
            content: '';
            position: absolute;
            right: -8px;
            top: 50%;
            transform: translateY(-50%);
            border: 8px solid transparent;
            border-left-color: #fff;
        }
        .whatsapp-float:hover .whatsapp-tooltip {
            opacity: 1;
            visibility: visible;
            right: 80px;
        }
        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 8px 25px rgba(37, 211, 102, 0.4);
            }
            50% {
                box-shadow: 0 8px 35px rgba(37, 211, 102, 0.7);
            }
        }
        @media (max-width: 768px) {
            .whatsapp-float {
                bottom: 20px;
                right: 20px;
                width: 55px;
                height: 55px;
            }
            .whatsapp-float i {
                font-size: 28px;
            }
            .whatsapp-tooltip {
                display: none;
            }
        }
    </style>

    <script src="js/script.js"></script>
</body>
</html>
