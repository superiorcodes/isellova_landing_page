<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>Our Team - iSchoolify</title>
    
    <style>
        :root {
            --primary-color: ##325484;
            --secondary-color: #FDDFAB;
            --accent-color: #3b82f6;
            --text-dark: #1a1a2e;
            --text-light: #6b7280;
            --danger: #ff4757;
            --neon-yellow: #ffbe0b;
            --dark-void: #0a0a0a;
            --dark-card: #151515;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            height: 200px;
            background: linear-gradient(rgba(30, 58, 138, 0.85), rgba(30, 58, 138, 0.85)), 
                        url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><rect width="100" height="100" fill="%231e3a8a"/></svg>');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="1" fill="white" opacity="0.1"/></svg>');
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: left;
            max-width: 1200px;
            width: 100%;
            padding: 0 15px;
        }

        .hero-content h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 20px;
            animation: fadeInUp 0.8s ease-out;
        }

        .breadcrumb-custom {
            background: transparent;
            padding: 0;
            margin: 0;
            font-size: 1rem;
            animation: fadeInUp 0.8s ease-out 0.2s backwards;
        }

        .breadcrumb-custom a {
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }

        .breadcrumb-custom a:hover {
            color: var(--secondary-color);
        }

        .breadcrumb-custom .separator {
            margin: 0 10px;
            color: rgba(255, 255, 255, 0.6);
        }

        .breadcrumb-custom .current {
            color: rgba(255, 255, 255, 0.8);
        }

        /* Team Section */
        .team-section {
            padding: 100px 0;
            background: #f8fafc;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 50px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .team-member {
            position: relative;
            animation: fadeInUp 0.8s ease-out backwards;
        }

        .team-member:nth-child(1) { animation-delay: 0.1s; }
        .team-member:nth-child(2) { animation-delay: 0.2s; }
        .team-member:nth-child(3) { animation-delay: 0.3s; }
        .team-member:nth-child(4) { animation-delay: 0.4s; }
        .team-member:nth-child(5) { animation-delay: 0.5s; }
        .team-member:nth-child(6) { animation-delay: 0.6s; }

        .member-card {
            position: relative;
            text-align: center;
        }

        .image-wrapper {
            position: relative;
            width: 280px;
            height: 350px;
            margin: 0 auto 30px;
            border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
            overflow: hidden;
            border: 5px solid var(--accent-color);
            box-shadow: 0 15px 40px rgba(59, 130, 246, 0.2);
            transition: all 0.5s ease;
        }

        .image-wrapper:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(59, 130, 246, 0.3);
            border-color: var(--secondary-color);
        }

        .member-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .image-wrapper:hover .member-image {
            transform: scale(1.1);
        }

        .share-button {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 50px;
            height: 50px;
            background: var(--accent-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 10;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .share-button:hover {
            background: var(--secondary-color);
            transform: scale(1.1) rotate(15deg);
        }

        .member-info h3 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .member-role {
            font-size: 0.95rem;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        /* Social Links (appears on hover) */
        .social-links {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .image-wrapper:hover .social-links {
            opacity: 1;
        }

        .social-link {
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent-color);
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .social-link:hover {
            background: var(--accent-color);
            color: white;
            transform: translateY(-3px);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Floating Icons Animation */
        .floating-icon {
            position: absolute;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .icon-1 {
            top: 10%;
            right: 10%;
            font-size: 3rem;
            animation-delay: 0s;
        }

        .icon-2 {
            top: 60%;
            left: 5%;
            font-size: 2.5rem;
            animation-delay: 2s;
        }

        .icon-3 {
            bottom: 15%;
            right: 15%;
            font-size: 3.5rem;
            animation-delay: 4s;
        }

        .profile-link {
            color: #999;
            text-decoration: none;
            display: block;
            padding: 0.3rem 0;
            transition: color 0.3s;
        }

        .profile-link:hover {
            color: var(--secondary);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }

            .team-grid {
                grid-template-columns: 1fr;
                gap: 60px;
            }

            .image-wrapper {
                width: 250px;
                height: 320px;
            }
        }

        /* Footer */
        .footer {
            background: #1f2937;
            color: white;
            padding: 40px 0;
            text-align: center;
        }

        .footer p {
            margin: 0;
            opacity: 0.8;
        }

        /* Scroll to Top */
        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--accent-color);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .scroll-top:hover {
            background: var(--primary-color);
            transform: translateY(-5px);
        }

        .scroll-top.show {
            display: flex;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.html'; ?>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="breadcrumb-custom">
                <a href="/">Home</a>
                <span class="separator">›</span>
                <a href="/about">About Us</a>
                <span class="separator">›</span>
                <span class="current">Team</span>
            </div>
            <h1>Our Team</h1>
        </div>
        
        <!-- Floating Icons -->
        <i class="fas fa-dollar floating-icon icon-1"></i>
        <i class="fas fa-users floating-icon icon-2"></i>
        <i class="fas fa-briefcase floating-icon icon-3"></i>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <div class="team-grid">
                <!-- Team Member 1 -->
                <div class="team-member">
                    <div class="member-card">
                        <div class="image-wrapper">
                            <img src="../assets/img/team/real seastian.jpg" alt="Sebastian Patrick" class="member-image">
                            <button class="share-button" onclick="shareProfile('Sebastian Patrick')">
                                <i class="fas fa-share-alt"></i>
                            </button>
                            <div class="social-links">
                                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                        <div class="member-info">
                            <h3><a class="profile-link" href="profiles\sebastian">Sebastian S Patrick</a></h3>
                            <p class="member-role">Chief Executive Officer</p>
                        </div>
                    </div>
                </div>

                <!-- Team Member 2 -->
                <div class="team-member">
                    <div class="member-card">
                        <div class="image-wrapper">
                            <img src="../assets/img/team/mwinyi.jpg" alt="Mwinyi Ramadhani" class="member-image">
                            <button class="share-button" onclick="shareProfile('Mwinyi Ramadhani')">
                                <i class="fas fa-share-alt"></i>
                            </button>
                            <div class="social-links">
                                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                        <div class="member-info">
                            <h3><a class="profile-link" href="#profile">Mwinyi Ramadhani</a></h3>
                            <p class="member-role">Cyber Security Expert</p>
                        </div>
                    </div>
                </div>

                <!-- Team Member 3 -->
                <div class="team-member">
                    <div class="member-card">
                        <div class="image-wrapper">
                            <img src="../assets/img/team/farless.jpg" alt="Farles Joseph" class="member-image">
                            <button class="share-button" onclick="shareProfile('Farles Joseph')">
                                <i class="fas fa-share-alt"></i>
                            </button>
                            <div class="social-links">
                                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                        <div class="member-info">
                            <h3><a class="profile-link" href="#profile">Farles J Matondo</a></h3>
                            <p class="member-role">Product Manager</p>
                        </div>
                    </div>
                </div>

                <!-- Team Member 4 -->
                <div class="team-member">
                    <div class="member-card">
                        <div class="image-wrapper">
                            <img src="../assets/img/team/yesse.jpg" alt="Yesse Salala" class="member-image">
                            <button class="share-button" onclick="shareProfile('Yesse Salala')">
                                <i class="fas fa-share-alt"></i>
                            </button>
                            <div class="social-links">
                                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                        <div class="member-info">
                            <h3><a class="profile-link" href="#profile">Yesse Salala</a></h3>
                            <p class="member-role">Chief Technology Officer</p>
                        </div>
                    </div>
                </div>

                <!-- Team Member 5 -->
                <div class="team-member">
                    <div class="member-card">
                        <div class="image-wrapper">
                            <img src="../assets/img/team/balamatz.jpg" alt="Balama TZ" class="member-image">
                            <button class="share-button" onclick="shareProfile('Balama TZ')">
                                <i class="fas fa-share-alt"></i>
                            </button>
                            <div class="social-links">
                                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                        <div class="member-info">
                            <h3><a class="profile-link" href="#profile">Cley Balama</a></h3>
                            <p class="member-role">Head of Communications</p>
                        </div>
                    </div>
                </div>

                <!-- Team Member 6 -->
                <div class="team-member">
                    <div class="member-card">
                        <div class="image-wrapper">
                            <img src="../assets/img/team/masunga.jpg" alt="Masunga Maganga" class="member-image">
                            <button class="share-button" onclick="shareProfile('Masunga Maganga')">
                                <i class="fas fa-share-alt"></i>
                            </button>
                            <div class="social-links">
                                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                        <div class="member-info">
                            <h3><a class="profile-link" href="#profile">Masunga Maganga</a></h3>
                            <p class="member-role">Head of Visuals</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include '../includes/footer.html'; ?>
    <script>
        

        // Share profile function
        function shareProfile(name) {
            if (navigator.share) {
                navigator.share({
                    title: `${name} - iSellova Team`,
                    text: `Check out ${name}'s profile on the iSellova team!`,
                    url: window.location.href
                }).catch(err => console.log('Error sharing:', err));
            } else {
                // Fallback - copy link to clipboard
                navigator.clipboard.writeText(window.location.href);
                alert('Link copied to clipboard!');
            }
        }

        // Parallax effect for floating icons
        window.addEventListener('scroll', function() {
            const scrolled = window.scrollY;
            const icons = document.querySelectorAll('.floating-icon');
            
            icons.forEach((icon, index) => {
                const speed = 0.5 + (index * 0.2);
                icon.style.transform = `translateY(${scrolled * speed}px)`;
            });
        });
    </script>
</body>
</html>