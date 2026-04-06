<?php include 'includes/header.php'; ?>

<section id="home" class="hero">
    <div class="slider">
        <div class="slide active">
            <img src="images/slider/flight.jpg" alt="Travel">
            <div class="slide-content">
                <span class="slide-badge"><i class="fas fa-plane"></i> Travel Services</span>
                <h2>Explore the World<br>With Confidence</h2>
                <p>Discover amazing destinations worldwide with our comprehensive travel packages, flight bookings, and visa assistance. Let us make your journey unforgettable.</p>
                <a href="services.php" class="slide-btn">Explore Services <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="slide">
            <img src="images/slider/Study_in_Canada.jpg" alt="Study">
            <div class="slide-content">
                <span class="slide-badge"><i class="fas fa-graduation-cap"></i> Study in Canada</span>
                <h2>Build Your Future<br>In Canada</h2>
                <p>Get admitted to top Canadian universities with our expert guidance. We handle everything from application to visa processing for your educational success.</p>
                <a href="services.php" class="slide-btn">Start Your Journey <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="slide">
            <img src="images/slider/study-abroad-usa.jpg" alt="Study Abroad">
            <div class="slide-content">
                <span class="slide-badge"><i class="fas fa-university"></i> Study in USA</span>
                <h2>Achieve Your<br>American Dream</h2>
                <p>Access prestigious US universities with our complete admission support. From university selection to F-1 visa, we're with you every step of the way.</p>
                <a href="services.php" class="slide-btn">Get Started <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="slide">
            <img src="images/slider/france.jpg" alt="Visit">
            <div class="slide-content">
                <span class="slide-badge"><i class="fas fa-passport"></i> Visit Visa</span>
                <h2>Visit Europe<br>Hassle-Free</h2>
                <p>Fast and reliable visa processing for tourism, business, and family visits. Experience seamless travel to Europe and beyond with our expert assistance.</p>
                <a href="services.php" class="slide-btn">Apply Now <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="slide">
            <img src="images/slider/flight 2.jpg" alt="Work">
            <div class="slide-content">
                <span class="slide-badge"><i class="fas fa-briefcase"></i> Work Abroad</span>
                <h2>Global Career<br>Opportunities</h2>
                <p>Secure international work permits and find employment opportunities worldwide. We connect talented professionals with global employers.</p>
                <a href="contact.php" class="slide-btn">Contact Us Today <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
    
    <div class="slider-dots">
        <span class="dot active" onclick="goToSlide(0)"></span>
        <span class="dot" onclick="goToSlide(1)"></span>
        <span class="dot" onclick="goToSlide(2)"></span>
        <span class="dot" onclick="goToSlide(3)"></span>
        <span class="dot" onclick="goToSlide(4)"></span>
    </div>
</section>

<!-- About Us Section -->
<section class="about-us">
    <div class="about-container">
        <div class="about-header" data-scroll>
            <span class="section-badge">About KTA Travel Agency</span>
            <h2 class="section-title">Your Trusted Partner for Global Opportunities</h2>
        </div>
        
        <div class="about-grid">
            <div class="about-image" data-scroll>
                <img src="images/logo/logo.jpeg" alt="About KTA Travel Agency">
                <div class="about-badge-overlay">
                    <i class="fas fa-globe"></i>
                    <span>Connecting You to the World</span>
                </div>
            </div>
            
            <div class="about-text-content" data-scroll>
                <p class="about-text">At KTA Travel Agency, we specialize in making your international dreams a reality. Whether you're planning to <strong>travel</strong> the world, <strong>study abroad</strong> in prestigious universities, <strong>visit</strong> family and friends, or <strong>work internationally</strong>, we provide comprehensive support every step of the way.</p>
                <p class="about-text">With years of experience in <strong>visa processing</strong>, <strong>immigration services</strong>, and <strong>travel consultancy</strong>, we have helped thousands of clients achieve their goals. Our expert team handles everything from <strong>university admissions</strong>, <strong>flight bookings</strong>, <strong>visa applications</strong>, to <strong>work permits</strong>.</p>
                
                <div class="about-features">
                    <div class="feature-item" data-scroll>
                        <div class="feature-icon"><i class="fas fa-check-circle"></i></div>
                        <div>
                            <h4>Expert Guidance</h4>
                            <p>Professional consultation for all your travel needs</p>
                        </div>
                    </div>
                    <div class="feature-item" data-scroll>
                        <div class="feature-icon"><i class="fas fa-check-circle"></i></div>
                        <div>
                            <h4>Fast Processing</h4>
                            <p>Quick and reliable visa and document processing</p>
                        </div>
                    </div>
                    <div class="feature-item" data-scroll>
                        <div class="feature-icon"><i class="fas fa-check-circle"></i></div>
                        <div>
                            <h4>24/7 Support</h4>
                            <p>Always available to assist you with any questions</p>
                        </div>
                    </div>
                    <div class="feature-item" data-scroll>
                        <div class="feature-icon"><i class="fas fa-check-circle"></i></div>
                        <div>
                            <h4>High Success Rate</h4>
                            <p>Proven track record in visa and admission approvals</p>
                        </div>
                    </div>
                </div>

                <a href="contact.php" class="about-btn" data-scroll>Get Started Today <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<section id="services" class="services">
    <div class="about-container">
        <div class="services-header" data-scroll>
            <span class="section-badge">What We Offer</span>
            <h2 class="section-title">Our Services</h2>
            <p class="section-subtitle">Comprehensive solutions for all your international travel, education, and immigration needs</p>
        </div>
        
        <div class="services-grid">
            <div class="service-card" data-scroll>
                <div class="service-icon-wrapper">
                    <div class="service-icon">✈️</div>
                </div>
                <h3>Travel Services</h3>
                <p>Explore the world with our comprehensive travel packages, flight bookings, and visa assistance for your perfect journey.</p>
                <a href="javascript:void(0)" class="service-link" onclick="openServiceModal('travel')">View Details <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card" data-scroll>
                <div class="service-icon-wrapper">
                    <div class="service-icon">🎓</div>
                </div>
                <h3>Study Abroad</h3>
                <p>Pursue your education dreams with our expert guidance, university placements, and complete admission support worldwide.</p>
                <a href="javascript:void(0)" class="service-link" onclick="openServiceModal('study')">View Details <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card" data-scroll>
                <div class="service-icon-wrapper">
                    <div class="service-icon">🌍</div>
                </div>
                <h3>Visit Visa</h3>
                <p>Seamless visa processing for tourism, business, and family visits with fast and reliable documentation services.</p>
                <a href="javascript:void(0)" class="service-link" onclick="openServiceModal('visit')">View Details <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card" data-scroll>
                <div class="service-icon-wrapper">
                    <div class="service-icon">💼</div>
                </div>
                <h3>Work Permits</h3>
                <p>Professional assistance for work visas, employment opportunities, and international career advancement globally.</p>
                <a href="javascript:void(0)" class="service-link" onclick="openServiceModal('work')">View Details <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- Service Details Modal -->
<div id="serviceModal" class="service-modal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeServiceModal()">&times;</span>
        <div id="modalBody"></div>
    </div>
</div>

<section id="team" class="team">
    <div class="team-container">
        <div class="team-header" data-scroll>
            <span class="section-badge">Our Team</span>
            <h2 class="section-title">Meet Our Experts</h2>
            <p class="section-subtitle">Dedicated professionals committed to making your dreams a reality</p>
        </div>
        
        <div class="team-grid">
            <div class="team-card" data-scroll>
                <div class="team-image-wrapper">
                    <img src="images/team/General Manager - KIRENGA Lamar  0780528140.jpeg" alt="General Manager">
                    <div class="team-overlay">
                        <div class="team-social">
                            <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="https://wa.me/250780528140" target="_blank"><i class="fab fa-whatsapp"></i></a>
                            <a href="tel:0780528140"><i class="fas fa-phone"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-info">
                    <span class="team-role">General Manager</span>
                    <h3>KIRENGA Lamar</h3>
                    <div class="team-contact">
                        <i class="fas fa-phone-alt"></i>
                        <a href="tel:0780528140">0780 528 140</a>
                    </div>
                </div>
            </div>
            
            <div class="team-card" data-scroll>
                <div class="team-image-wrapper">
                    <img src="images/team/ADMISSION OFFICER- Fidel SHIMUGAYE 0783742973.jpeg" alt="Admission Officer">
                    <div class="team-overlay">
                        <div class="team-social">
                            <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="https://wa.me/250783742973" target="_blank"><i class="fab fa-whatsapp"></i></a>
                            <a href="tel:0783742973"><i class="fas fa-phone"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-info">
                    <span class="team-role">Admission Officer</span>
                    <h3>Fidel SHIMUGAYE</h3>
                    <div class="team-contact">
                        <i class="fas fa-phone-alt"></i>
                        <a href="tel:0783742973">0783 742 973</a>
                    </div>
                </div>
            </div>
            
            <div class="team-card" data-scroll>
                <div class="team-image-wrapper">
                    <img src="images/team/Receptionist -Redempta INEZA  0792831294.jpeg" alt="Receptionist">
                    <div class="team-overlay">
                        <div class="team-social">
                            <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="https://wa.me/250792831294" target="_blank"><i class="fab fa-whatsapp"></i></a>
                            <a href="tel:0792831294"><i class="fas fa-phone"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-info">
                    <span class="team-role">Receptionist</span>
                    <h3>Redempta INEZA</h3>
                    <div class="team-contact">
                        <i class="fas fa-phone-alt"></i>
                        <a href="tel:0792831294">0792 831 294</a>
                    </div>
                </div>
            </div>
            
            <div class="team-card" data-scroll>
                <div class="team-image-wrapper">
                    <img src="images/team/Umutoni Diane - Social Media and marketing - 0790338107.jpeg" alt="Social Media and Marketing">
                    <div class="team-overlay">
                        <div class="team-social">
                            <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="https://wa.me/250790338107" target="_blank"><i class="fab fa-whatsapp"></i></a>
                            <a href="tel:0790338107"><i class="fas fa-phone"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-info">
                    <span class="team-role">Social Media & Marketing</span>
                    <h3>Umutoni Diane</h3>
                    <div class="team-contact">
                        <i class="fas fa-phone-alt"></i>
                        <a href="tel:0790338107">0790 338 107</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials">
    <div class="testimonials-container">
        <div class="testimonials-header" data-scroll>
            <span class="section-badge">Success Stories</span>
            <h2 class="section-title">What Our Clients Say</h2>
            <p class="section-subtitle">Real stories from people who achieved their dreams with KTA Travel Agency</p>
        </div>
        
        <div class="testimonials-grid">
            <div class="testimonial-card" data-scroll>
                <div class="testimonial-image">
                    <img src="images/testimonial/christopher - study in malyasia.jpeg" alt="Christopher">
                    <div class="testimonial-badge">🎓 Study</div>
                </div>
                <div class="testimonial-content">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>Christopher</h3>
                    <p class="testimonial-location"><i class="fas fa-map-marker-alt"></i> Studying in Malaysia</p>
                    <p class="testimonial-text">"KTA Travel Agency made my dream of studying in Malaysia a reality. Their professional guidance and support throughout the admission process was exceptional."</p>
                </div>
            </div>
            
            <div class="testimonial-card" data-scroll>
                <div class="testimonial-image">
                    <img src="images/testimonial/Claude NDABARINZE - HE IS ON IN USA FOR WORK.jpeg" alt="Claude NDABARINZE">
                    <div class="testimonial-badge">💼 Work</div>
                </div>
                <div class="testimonial-content">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>Claude NDABARINZE</h3>
                    <p class="testimonial-location"><i class="fas fa-map-marker-alt"></i> Working in USA</p>
                    <p class="testimonial-text">"Thanks to KTA, I'm now working in the USA. They handled my work permit efficiently and provided excellent career guidance. Highly recommended!"</p>
                </div>
            </div>
            
            <div class="testimonial-card" data-scroll>
                <div class="testimonial-image">
                    <img src="images/testimonial/David IZIBYOSE he is in Mauetius on scholarship.jpeg" alt="David IZIBYOSE">
                    <div class="testimonial-badge">🎓 Scholarship</div>
                </div>
                <div class="testimonial-content">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>David IZIBYOSE</h3>
                    <p class="testimonial-location"><i class="fas fa-map-marker-alt"></i> Scholarship in Mauritius</p>
                    <p class="testimonial-text">"I'm grateful to KTA for helping me secure a scholarship in Mauritius. Their expertise in scholarship applications is unmatched."</p>
                </div>
            </div>
            
            <div class="testimonial-card" data-scroll>
                <div class="testimonial-image">
                    <img src="images/testimonial/Dieme GASANA - in Quatar for Work.jpeg" alt="Dieme GASANA">
                    <div class="testimonial-badge">💼 Work</div>
                </div>
                <div class="testimonial-content">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>Dieme GASANA</h3>
                    <p class="testimonial-location"><i class="fas fa-map-marker-alt"></i> Working in Qatar</p>
                    <p class="testimonial-text">"KTA Travel Agency helped me land my dream job in Qatar. Their work permit processing was fast and hassle-free. Thank you!"</p>
                </div>
            </div>
            
            <div class="testimonial-card" data-scroll>
                <div class="testimonial-image">
                    <img src="images/testimonial/SANO Erica Uwabera - she is in Turkey on scholarship.jpeg" alt="SANO Erica Uwabera">
                    <div class="testimonial-badge">🎓 Scholarship</div>
                </div>
                <div class="testimonial-content">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>SANO Erica Uwabera</h3>
                    <p class="testimonial-location"><i class="fas fa-map-marker-alt"></i> Scholarship in Turkey</p>
                    <p class="testimonial-text">"Studying in Turkey on scholarship was a dream come true, thanks to KTA. Their team is professional, supportive, and truly cares about your success."</p>
                </div>
            </div>
            
            <div class="testimonial-card" data-scroll>
                <div class="testimonial-image">
                    <img src="images/testimonial/Victoire also on malysia on scholarship.jpeg" alt="Victoire">
                    <div class="testimonial-badge">🎓 Scholarship</div>
                </div>
                <div class="testimonial-content">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>Victoire</h3>
                    <p class="testimonial-location"><i class="fas fa-map-marker-alt"></i> Scholarship in Malaysia</p>
                    <p class="testimonial-text">"KTA made my scholarship journey to Malaysia smooth and stress-free. I highly recommend their services to anyone seeking international opportunities."</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Partnerships Section -->
<section id="partnerships" class="partnerships">
    <div class="partnerships-container">
        <div class="partnerships-header" data-scroll>
            <span class="section-badge">Our Partners</span>
            <h2 class="section-title">Trusted University Partners</h2>
            <p class="section-subtitle">We collaborate with leading educational institutions worldwide</p>
        </div>
        
        <div class="partnerships-grid">
            <div class="partner-card" data-scroll>
                <img src="images/partnerships/algoma university.jpeg" alt="Algoma University">
                <h4>Algoma University</h4>
            </div>
            <div class="partner-card" data-scroll>
                <img src="images/partnerships/final international university.jpg" alt="Final International University">
                <h4>Final International University</h4>
            </div>
            <div class="partner-card" data-scroll>
                <img src="images/partnerships/FORWARDNEXT.avif" alt="ForwardNext">
                <h4>ForwardNext</h4>
            </div>
            <div class="partner-card" data-scroll>
                <img src="images/partnerships/Mahsha-University.png" alt="Mahsha University">
                <h4>Mahsha University</h4>
            </div>
            <div class="partner-card" data-scroll>
                <img src="images/partnerships/SJK SCHOOL.png" alt="SJK School">
                <h4>SJK School</h4>
            </div>
            <div class="partner-card" data-scroll>
                <img src="images/partnerships/WHITEFIELD BUSINESS SCHOOL.png" alt="Whitefield Business School">
                <h4>Whitefield Business School</h4>
            </div>
        </div>

        <div class="ascencia-section" data-scroll>
            <h3 class="ascencia-title">ASCENCIA Business School Partners</h3>
            <div class="ascencia-grid">
                <div class="partner-card" data-scroll>
                    <img src="images/partnerships/ASCENCIA/ASCENCIA MALTA.png" alt="Ascencia Malta">
                    <h4>Ascencia Malta</h4>
                </div>
                <div class="partner-card" data-scroll>
                    <img src="images/partnerships/ASCENCIA/ASCENCIA VALENCIA.jpeg" alt="Ascencia Valencia">
                    <h4>Ascencia Valencia</h4>
                </div>
                <div class="partner-card" data-scroll>
                    <img src="images/partnerships/ASCENCIA/BUSINESS PROJECT COLLEGE.png" alt="Business Project College">
                    <h4>Business Project College</h4>
                </div>
                <div class="partner-card" data-scroll>
                    <img src="images/partnerships/ASCENCIA/COLLEGE DE PARIS.jpg" alt="College de Paris">
                    <h4>College de Paris</h4>
                </div>
                <div class="partner-card" data-scroll>
                    <img src="images/partnerships/ASCENCIA/DIGITAL COLLEGE.png" alt="Digital College">
                    <h4>Digital College</h4>
                </div>
                <div class="partner-card" data-scroll>
                    <img src="images/partnerships/ASCENCIA/ECEMA.png" alt="ECEMA">
                    <h4>ECEMA</h4>
                </div>
                <div class="partner-card" data-scroll>
                    <img src="images/partnerships/ASCENCIA/ECOLE CONTE.jpeg" alt="Ecole Conte">
                    <h4>Ecole Conte</h4>
                </div>
                <div class="partner-card" data-scroll>
                    <img src="images/partnerships/ASCENCIA/KEYCE ACADEMY.png" alt="Keyce Academy">
                    <h4>Keyce Academy</h4>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="contact">
    <div class="contact-container">
        <div class="contact-header" data-scroll>
            <span class="section-badge">Get In Touch</span>
            <h2 class="section-title">Contact Us</h2>
            <p class="section-subtitle">Have questions? We're here to help you achieve your dreams</p>
        </div>
        
        <div class="contact-content">
            <div class="contact-info-wrapper" data-scroll>
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-item-content">
                            <h3>Rwanda Office</h3>
                            <p>Kimironko near SIMBA<br>NARTAZALUS HOUSE 4th Floor<br>Kigali, Rwanda</p>
                            <a href="tel:+250792831294">+250 792 831 294</a>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <div class="contact-item-content">
                            <h3>Global Offices</h3>
                            <p>
                                <strong>Mauritius:</strong> <a href="tel:+23058251776">+230 5825 1776</a><br>
                                <strong>Qatar:</strong> <a href="tel:+97472019192">+974 7201 9192</a><br>
                                <strong>USA:</strong> <a href="tel:+15203027080">+1 (520) 302-7080</a>
                            </p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-item-content">
                            <h3>Email Us</h3>
                            <a href="mailto:ktatravelagency1@gmail.com">ktatravelagency1@gmail.com</a>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-item-content">
                            <h3>Working Hours</h3>
                            <p>Mon - Fri: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 12:00 PM<br>Sunday: Closed</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="contact-form-wrapper" data-scroll>
                <form class="contact-form" id="contactForm">
                    <h3>Send Us a Message</h3>
                    <p>Fill out the form and we'll get back to you soon</p>
                    
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" placeholder="Your full name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" placeholder="Your email address" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="Your phone number">
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" id="subject" name="subject" placeholder="Message subject" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Your Message *</label>
                        <textarea id="message" name="message" rows="5" placeholder="How can we help you?" required></textarea>
                    </div>
                    
                    <button type="submit" id="submitBtn">
                        <span class="btn-text">Send Message</span>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Success/Error Modal -->
<div id="messageModal" class="message-modal">
    <div class="message-modal-content">
        <div class="message-icon" id="messageIcon"></div>
        <h3 id="messageTitle"></h3>
        <p id="messageText"></p>
        <button onclick="closeMessageModal()" class="message-btn">OK</button>
    </div>
</div>

    <script>
        // Slider functionality
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.dot');
        let autoSlideInterval;

        function showSlide(n) {
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));
            
            currentSlide = (n + slides.length) % slides.length;
            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');
        }

        function changeSlide(direction) {
            showSlide(currentSlide + direction);
            resetAutoSlide();
        }

        function goToSlide(n) {
            showSlide(n);
            resetAutoSlide();
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        function resetAutoSlide() {
            clearInterval(autoSlideInterval);
            autoSlideInterval = setInterval(nextSlide, 5000);
        }

        // Start auto slide
        autoSlideInterval = setInterval(nextSlide, 5000);



        // Scroll Animations
        const scrollElements = document.querySelectorAll('[data-scroll]');

        const elementInView = (el, offset = 100) => {
            const elementTop = el.getBoundingClientRect().top;
            return elementTop <= (window.innerHeight || document.documentElement.clientHeight) - offset;
        };

        const displayScrollElement = (element) => {
            element.classList.add('scroll-in');
        };

        const handleScrollAnimation = () => {
            scrollElements.forEach((el) => {
                if (elementInView(el)) {
                    displayScrollElement(el);
                }
            });
        };

        window.addEventListener('scroll', handleScrollAnimation);
        handleScrollAnimation();

        // Service Modal
        const serviceDetails = {
            travel: {
                icon: '✈️',
                title: 'Travel Services',
                description: 'Your complete travel solution for exploring the world with confidence and ease.',
                countries: ['USA', 'Canada', 'UK', 'France', 'Germany', 'Italy', 'Spain', 'UAE', 'Turkey', 'Thailand', 'Japan', 'Australia'],
                features: [
                    'International Flight Bookings',
                    'Travel Visa Assistance',
                    'Hotel & Accommodation Booking',
                    'Travel Insurance',
                    'Tour Packages & Itinerary Planning',
                    'Airport Transfers & Transportation'
                ]
            },
            study: {
                icon: '🎓',
                title: 'Study Abroad',
                description: 'Achieve your educational dreams with our comprehensive study abroad services.',
                countries: ['Canada', 'USA', 'UK', 'Australia', 'Germany', 'France', 'Malta', 'Cyprus', 'Turkey', 'Malaysia', 'China', 'India'],
                features: [
                    'University Selection & Application',
                    'Student Visa Processing',
                    'Admission Guidance',
                    'Scholarship Assistance',
                    'Pre-Departure Orientation',
                    'Accommodation Support'
                ]
            },
            visit: {
                icon: '🌍',
                title: 'Visit Visa',
                description: 'Fast and reliable visa processing for tourism, business, and family visits worldwide.',
                countries: ['Schengen (Europe)', 'USA', 'UK', 'Canada', 'Australia', 'UAE', 'Turkey', 'China', 'Japan', 'South Korea', 'Singapore', 'Thailand'],
                features: [
                    'Tourist Visa Processing',
                    'Business Visa Assistance',
                    'Family Visit Visa',
                    'Document Preparation',
                    'Visa Interview Coaching',
                    'Fast-Track Services'
                ]
            },
            work: {
                icon: '💼',
                title: 'Work Permits',
                description: 'Professional assistance for international work opportunities and career advancement.',
                countries: ['Canada', 'USA', 'UK', 'Germany', 'Australia', 'UAE', 'Qatar', 'Saudi Arabia', 'Singapore', 'New Zealand', 'Netherlands', 'Poland'],
                features: [
                    'Work Permit Processing',
                    'Employment Visa Assistance',
                    'Job Placement Support',
                    'Resume & CV Preparation',
                    'Interview Preparation',
                    'Relocation Support'
                ]
            }
        };

        function openServiceModal(service) {
            const modal = document.getElementById('serviceModal');
            const modalBody = document.getElementById('modalBody');
            const data = serviceDetails[service];

            modalBody.innerHTML = `
                <div class="modal-icon">${data.icon}</div>
                <h2>${data.title}</h2>
                <p class="modal-description">${data.description}</p>
                
                <h3>Available Countries:</h3>
                <div class="modal-countries">
                    ${data.countries.map(country => `<span class="country-badge"><i class="fas fa-globe"></i> ${country}</span>`).join('')}
                </div>
                
                <h3>What We Offer:</h3>
                <ul class="modal-features">
                    ${data.features.map(feature => `<li><i class="fas fa-check-circle"></i> ${feature}</li>`).join('')}
                </ul>
                <a href="#contact" class="modal-btn" onclick="closeServiceModal()">Contact Us <i class="fas fa-arrow-right"></i></a>
            `;

            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeServiceModal() {
            const modal = document.getElementById('serviceModal');
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('serviceModal');
            if (event.target == modal) {
                closeServiceModal();
            }
        }

        // Contact Form Submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            const btnText = submitBtn.querySelector('.btn-text');
            const formData = new FormData(this);
            formData.append('submit_contact', '1');
            
            submitBtn.disabled = true;
            btnText.textContent = 'Sending...';
            
            fetch('submit_contact.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                submitBtn.disabled = false;
                btnText.textContent = 'Send Message';
                
                if (data.success) {
                    showMessageModal('success', 'Message Sent!', data.message);
                    document.getElementById('contactForm').reset();
                } else {
                    showMessageModal('error', 'Error!', data.message);
                }
            })
            .catch(error => {
                submitBtn.disabled = false;
                btnText.textContent = 'Send Message';
                showMessageModal('error', 'Connection Error!', 'Please check your internet connection and try again.');
            });
        });

        function showMessageModal(type, title, message) {
            const modal = document.getElementById('messageModal');
            const icon = document.getElementById('messageIcon');
            const titleEl = document.getElementById('messageTitle');
            const textEl = document.getElementById('messageText');
            
            if (type === 'success') {
                icon.innerHTML = '<i class="fas fa-check-circle"></i>';
                icon.className = 'message-icon success';
            } else {
                icon.innerHTML = '<i class="fas fa-times-circle"></i>';
                icon.className = 'message-icon error';
            }
            
            titleEl.textContent = title;
            textEl.textContent = message;
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeMessageModal() {
            const modal = document.getElementById('messageModal');
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }
    </script>

<?php include 'includes/footer.php'; ?>
