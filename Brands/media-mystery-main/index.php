<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from gatsbypress.com/about by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 28 Apr 2026 16:49:24 GMT -->

<head>

    <title>GATSBY PRESS | USA's Leading Press Release Company</title>

    <?php include "../includes/meta.php" ?>
</head>

<body data-mobile-nav-trigger-alignment="right" data-mobile-nav-align="left" data-mobile-nav-style="minimal"
    data-mobile-nav-shceme="gray" data-mobile-header-scheme="gray" data-mobile-nav-breakpoint="1199">

    <div class="mobile-banner">
        <a href="contact.html" class="buy-now-button">Get Featured</a>
    </div>
    <div class="desktop-bubble d-none d-md-block" data-custom-animations="true"
        data-ca-options='{"triggerHandler":"inview", "animationTarget":"this", "duration":"1000", "delay":"75", "easing":"easeOutQuint", "direction":"forward", "initValues":{"translateX":50, "opacity":0}, "animations":{"translateX":0, "opacity":1}}'>
        <a href="contact.html" data-localscroll="true"
            class="btn-mobile-block btn btn-solid btn-sm text-uppercase btn-md circle btn-bordered border-thin btn-gradient font-weight-bold px-2 hidden-xs"
            style="zoom: 0.87;">
            <span>
                <span class="btn-gradient-bg"></span>
                <span class="btn-txt">Get Featured</span>
                <span class="btn-gradient-bg btn-gradient-bg-hover"></span>
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xml:space="preserve"
                    class="btn-gradient-border" width="100%" height="100%">
                    <defs>
                        <lineargradient id="svg-border-3" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%"></stop>
                            <stop offset="100%"></stop>
                        </lineargradient>
                    </defs>
                    <rect x="0.5" y="0.5" rx="29.5" ry="29.5" width="100%" height="100%" stroke="url(#svg-border-3)">
                    </rect>
                </svg>
            </span>
        </a>
    </div>

    <div id="wrap">

        <?php include "../includes/header.php" ?>

        <style>
            @media (min-width: 992px) {
                .col-md-3 {
                    width: 33% !important;
                }
            }
        </style>









        <style>


            .container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 20px;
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

            @keyframes float {

                0%,
                100% {
                    transform: translateY(0);
                }

                50% {
                    transform: translateY(-20px);
                }
            }

            @keyframes pulse {

                0%,
                100% {
                    transform: scale(1);
                }

                50% {
                    transform: scale(1.05);
                }
            }

            @keyframes shimmer {
                0% {
                    transform: translateX(-100%);
                }

                100% {
                    transform: translateX(100%);
                }
            }

            @keyframes bounce {

                0%,
                20%,
                50%,
                80%,
                100% {
                    transform: translateY(0);
                }

                40% {
                    transform: translateY(-10px);
                }

                60% {
                    transform: translateY(-5px);
                }
            }

            .fade-in-up {
                opacity: 0;
                transform: translateY(30px);
                transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .fade-in-up.visible {
                opacity: 1;
                transform: translateY(0);
            }

            /* Hero Section */
            .hero-section {
                position: relative;
                background: #ffffff;
                color: #1a1a1a;
                padding: 120px 0 80px;
                text-align: center;
                overflow: hidden;
                min-height: 100vh;
                display: flex;
                align-items: center;
                border-bottom: 1px solid #f0f0f0;
            }

            .hero-bg-animation {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: #f8f9fa;
                opacity: 0.5;
            }

            .floating-elements {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                pointer-events: none;
            }

            .floating-element {
                position: absolute;
                width: 100px;
                height: 100px;
                background: #f1f3f4;
                border-radius: 50%;
                animation: float 6s ease-in-out infinite;
            }

            .floating-element:nth-child(1) {
                top: 20%;
                left: 10%;
                animation-delay: 0s;
                width: 80px;
                height: 80px;
            }

            .floating-element:nth-child(2) {
                top: 60%;
                right: 15%;
                animation-delay: 2s;
                width: 120px;
                height: 120px;
            }

            .floating-element:nth-child(3) {
                bottom: 30%;
                left: 20%;
                animation-delay: 4s;
                width: 60px;
                height: 60px;
            }

            .floating-element:nth-child(4) {
                top: 40%;
                right: 40%;
                animation-delay: 1s;
                width: 90px;
                height: 90px;
            }

            .hero-content {
                position: relative;
                z-index: 2;
                max-width: 800px;
                margin: 0 auto;
            }

            .hero-title {
                font-size: 4rem;
                font-weight: 800;
                margin-bottom: 30px;
                letter-spacing: -0.02em;
                color: #1a1a1a;
                animation: fadeInUp 1s ease-out;
            }

            .hero-description {
                font-size: 1.4rem;
                margin-bottom: 50px;
                color: #666666;
                line-height: 1.7;
                animation: fadeInUp 1s ease-out 0.3s both;
            }

            .hero-stats {
                display: flex;
                justify-content: center;
                gap: 60px;
                margin-top: 60px;
                animation: fadeInUp 1s ease-out 0.6s both;
            }

            .hero-stat {
                text-align: center;
            }

            .hero-stat .stat-number {
                display: block;
                font-size: 2.5rem;
                font-weight: 700;
                margin-bottom: 5px;
                color: #1a1a1a;
            }

            .hero-stat .stat-label {
                font-size: 0.9rem;
                color: #666666;
                text-transform: uppercase;
                letter-spacing: 1px;
            }

            .scroll-indicator {
                position: absolute;
                bottom: 30px;
                left: 50%;
                transform: translateX(-50%);
                z-index: 2;
            }

            .scroll-arrow {
                width: 30px;
                height: 30px;
                border: 2px solid #1a1a1a;
                border-top: none;
                border-right: none;
                transform: rotate(-45deg);
                animation: bounce 2s infinite;
            }

            /* Section Styling */
            .section-header {
                text-align: center;
                margin-bottom: 80px;
            }

            .section-title {
                font-size: 3rem;
                font-weight: 700;
                margin-bottom: 20px;
                color: #1a1a1a;
            }

            .section-subtitle {
                font-size: 1.2rem;
                color: #666666;
                margin-bottom: 60px;
                max-width: 600px;
                margin-left: auto;
                margin-right: auto;
            }

            .section-badge {
                display: inline-block;
                background: #1a1a1a;
                color: white;
                padding: 8px 20px;
                border-radius: 50px;
                font-size: 0.85rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 1px;
                margin-bottom: 20px;
            }

            /* About Content Section */
            .about-content {
                padding: 120px 0;
            }

            .about-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 80px;
                align-items: center;
                margin-bottom: 120px;
            }

            .about-text h3 {
                font-size: 2.5rem;
                font-weight: 700;
                margin-bottom: 30px;
                color: #1a1a1a;
            }

            .about-text p {
                font-size: 1.1rem;
                color: #666666;
                line-height: 1.8;
                margin-bottom: 25px;
            }

            .progress-indicators {
                display: flex;
                gap: 30px;
                margin-top: 40px;
            }

            .progress-item {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 15px 20px;
                background: #f8f9fa;
                border-radius: 12px;
                border: 1px solid #e9ecef;
            }

            .progress-icon {
                font-size: 1.2rem;
                color: #1a1a1a;
            }

            .feature-list {
                margin-top: 30px;
            }

            .feature-item {
                display: flex;
                align-items: center;
                gap: 15px;
                margin-bottom: 15px;
                padding: 10px 0;
            }

            .feature-icon {
                font-size: 1.2rem;
                color: #1a1a1a;
            }

            .about-image {
                position: relative;
            }

            .image-container {
                position: relative;
                border-radius: 20px;
                overflow: hidden;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
                transform: perspective(1000px) rotateY(-5deg);
                transition: transform 0.5s ease;
            }

            .image-container:hover {
                transform: perspective(1000px) rotateY(0deg) scale(1.02);
            }

            .image-container img {
                width: 100%;
                height: 400px;
                object-fit: cover;
                transition: transform 0.5s ease;
            }

            .image-overlay {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(26, 26, 26, 0.1);
                opacity: 0;
                transition: opacity 0.3s ease;
            }

            .image-container:hover .image-overlay {
                opacity: 1;
            }

            .about-grid-reverse .about-text {
                order: 2;
            }

            .about-grid-reverse .about-image {
                order: 1;
            }

            .about-grid-reverse .image-container {
                transform: perspective(1000px) rotateY(5deg);
            }

            .about-grid-reverse .image-container:hover {
                transform: perspective(1000px) rotateY(0deg) scale(1.02);
            }

            /* Mission & Vision Section */
            .mission-vision {
                padding: 120px 0;
                background: #f8f9fa;
                position: relative;
            }

            .mission-vision::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 1px;
                background: #e9ecef;
            }

            .mission-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
                gap: 40px;
                margin-top: 80px;
            }

            .mission-card {
                background: white;
                border-radius: 20px;
                padding: 50px 40px;
                text-align: center;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
                transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
                border: 1px solid #e9ecef;
                position: relative;
                overflow: hidden;
            }

            .mission-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
                transition: left 0.5s ease;
            }

            .mission-card:hover::before {
                left: 100%;
            }

            .mission-card:hover {
                transform: translateY(-10px);
                box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15);
            }

            .mission-icon {
                position: relative;
                width: 100px;
                height: 100px;
                margin: 0 auto 30px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 2.5rem;
                border-radius: 50%;
                background: #1a1a1a;
                color: white;
            }

            .icon-bg {
                position: absolute;
                top: -10px;
                left: -10px;
                right: -10px;
                bottom: -10px;
                background: #1a1a1a;
                border-radius: 50%;
                opacity: 0.2;
                animation: pulse 3s ease-in-out infinite;
            }

            .mission-title {
                font-size: 1.6rem;
                font-weight: 700;
                margin-bottom: 20px;
                color: #1a1a1a;
            }

            .mission-description {
                color: #666666;
                line-height: 1.7;
                font-size: 1rem;
            }

            /* Values Section */
            .values-section {
                padding: 120px 0;
            }

            .values-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 40px;
                margin-top: 80px;
            }

            .value-item {
                text-align: center;
                padding: 40px 30px;
                background: white;
                border-radius: 16px;
                transition: all 0.3s ease;
                border: 1px solid #f0f0f0;
            }

            .value-item:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            }

            .value-icon {
                width: 80px;
                height: 80px;
                background: #f8f9fa;
                border: 2px solid #1a1a1a;
                border-radius: 50%;
                margin: 0 auto 25px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 700;
                color: #1a1a1a;
                font-size: 1.8rem;
            }

            .value-title {
                font-size: 1.3rem;
                font-weight: 600;
                margin-bottom: 15px;
                color: #1a1a1a;
            }

            .value-description {
                color: #666666;
                font-size: 0.95rem;
                line-height: 1.6;
            }

            /* Team Section */
            .team-section {
                padding: 120px 0;
                background: #f8f9fa;
            }

            .team-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 40px;
                margin-top: 80px;
            }

            .team-member {
                background: white;
                border-radius: 20px;
                padding: 40px 30px;
                text-align: center;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
            }

            .team-member::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(135deg, transparent 0%, rgba(26, 26, 26, 0.02) 100%);
                opacity: 0;
                transition: opacity 0.3s ease;
            }

            .team-member:hover::before {
                opacity: 1;
            }

            .team-member:hover {
                transform: translateY(-8px);
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
            }

            .member-avatar {
                width: 120px;
                height: 120px;
                background: #1a1a1a;
                border-radius: 50%;
                margin: 0 auto 25px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 2.5rem;
                font-weight: 700;
                position: relative;
            }

            .member-name {
                font-size: 1.4rem;
                font-weight: 700;
                margin-bottom: 10px;
                color: #1a1a1a;
            }

            .member-role {
                color: #666666;
                font-weight: 600;
                margin-bottom: 20px;
                font-size: 1rem;
            }

            .member-bio {
                color: #666666;
                font-size: 0.9rem;
                line-height: 1.6;
            }

            /* Stats Section */
            .stats-section {
                padding: 120px 0;
            }

            .stats-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 60px;
                margin-top: 80px;
            }

            .stat-item {
                text-align: center;
                padding: 30px 20px;
            }

            .stat-number {
                font-size: 4rem;
                font-weight: 700;
                color: #1a1a1a;
                margin-bottom: 15px;
                display: block;
            }

            .stat-label {
                font-size: 1.1rem;
                color: #666666;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 1px;
            }

            /* CTA Section */
            .cta-section {
                padding: 120px 0;
                background: #1a1a1a;
                color: white;
                text-align: center;
            }

            .cta-content h3 {
                font-size: 3rem;
                font-weight: 700;
                margin-bottom: 25px;
            }

            .cta-content p {
                font-size: 1.3rem;
                margin-bottom: 40px;
                opacity: 0.9;
                max-width: 600px;
                margin-left: auto;
                margin-right: auto;
            }

            .cta-btn {
                background: white;
                color: #1a1a1a;
                padding: 20px 40px;
                border-radius: 8px;
                text-decoration: none;
                font-weight: 700;
                font-size: 1.1rem;
                transition: all 0.3s ease;
                display: inline-block;
                border: 2px solid white;
            }

            .cta-btn:hover {
                transform: translateY(-3px);
                background: transparent;
                color: white;
                box-shadow: 0 10px 30px rgba(255, 255, 255, 0.1);
            }

            /* Background Particles */
            .particles {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                overflow: hidden;
                pointer-events: none;
            }

            .particle {
                position: absolute;
                width: 4px;
                height: 4px;
                background: #e9ecef;
                border-radius: 50%;
                animation: float 8s ease-in-out infinite;
            }

            /* Ripple Effect */
            .ripple {
                position: relative;
                overflow: hidden;
            }

            .ripple::before {
                content: '';
                position: absolute;
                top: 50%;
                left: 50%;
                width: 0;
                height: 0;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.5);
                transform: translate(-50%, -50%);
                transition: width 0.6s, height 0.6s;
            }

            .ripple:active::before {
                width: 300px;
                height: 300px;
            }

            /* Responsive Design */
            @media (max-width: 1024px) {
                .hero-title {
                    font-size: 3rem;
                }

                .section-title {
                    font-size: 2.5rem;
                }

                .about-grid {
                    gap: 60px;
                }
            }

            @media (max-width: 768px) {
                .hero-section {
                    padding: 80px 0 60px;
                    min-height: auto;
                }

                .hero-title {
                    font-size: 2.5rem;
                }

                .hero-description {
                    font-size: 1.1rem;
                }

                .hero-stats {
                    gap: 30px;
                    flex-wrap: wrap;
                }

                .section-title {
                    font-size: 2rem;
                }

                .about-grid {
                    grid-template-columns: 1fr;
                    gap: 40px;
                }

                .about-grid-reverse .about-text {
                    order: 1;
                }

                .about-grid-reverse .about-image {
                    order: 2;
                }

                .mission-grid {
                    grid-template-columns: 1fr;
                    gap: 30px;
                }

                .values-grid {
                    grid-template-columns: repeat(2, 1fr);
                    gap: 20px;
                }

                .team-grid {
                    grid-template-columns: 1fr;
                    gap: 30px;
                }

                .stats-grid {
                    grid-template-columns: repeat(2, 1fr);
                    gap: 30px;
                }

                .container {
                    padding: 0 15px;
                }

                .about-content,
                .mission-vision,
                .values-section,
                .team-section,
                .stats-section,
                .cta-section {
                    padding: 80px 0;
                }

                .progress-indicators {
                    flex-direction: column;
                    gap: 15px;
                }

                .cta-content h3 {
                    font-size: 2rem;
                }

                .cta-content p {
                    font-size: 1.1rem;
                }
            }

            @media (max-width: 480px) {
                .hero-title {
                    font-size: 2rem;
                }

                .hero-description {
                    font-size: 1rem;
                }

                .section-title {
                    font-size: 1.75rem;
                }

                .values-grid {
                    grid-template-columns: 1fr;
                    gap: 20px;
                }

                .stats-grid {
                    grid-template-columns: 1fr;
                    gap: 20px;
                }

                .about-content,
                .mission-vision,
                .values-section,
                .team-section,
                .stats-section,
                .cta-section {
                    padding: 60px 0;
                }

                .stat-number {
                    font-size: 3rem;
                }

                .cta-content h3 {
                    font-size: 1.75rem;
                }
            }
        </style>

        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-bg-animation"></div>
            <div class="floating-elements">
                <div class="floating-element"></div>
                <div class="floating-element"></div>
                <div class="floating-element"></div>
                <div class="floating-element"></div>
            </div>
            <div class="container">
                <div class="hero-content">
                    <h1 class="hero-title">ABOUT GATSBY PRESS</h1>
                    <p class="hero-description">Gatsby Press is a <b>PR Consultancy agency</b> dedicated to providing
                        solutions for premium publications and reputation management for individuals, entrepreneurs, and
                        brands with a story worth sharing. We specialize in producing stories that inspire, engage, and
                        leave a lasting impression in today’s fast-moving digital and media landscape.</p>
                    <div class="hero-stats">
                        <div class="hero-stat">
                            <span class="stat-number" data-target="10000">0</span>
                            <span class="stat-label">Happy Users</span>
                        </div>
                        <div class="hero-stat">
                            <span class="stat-number" data-target="500">0</span>
                            <span class="stat-label">Companies</span>
                        </div>
                        <div class="hero-stat">
                            <span class="stat-number" data-target="99.9">0</span>
                            <span class="stat-label">% Uptime</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="scroll-indicator">
                <div class="scroll-arrow"></div>
            </div>
        </section>

        <!-- About Content Section -->
        <section class="about-content">
            <div class="container">
                <div class="about-grid fade-in-up">
                    <div class="about-text">
                        <div class="section-badge">Our Journey</div>
                        <h3>Our Story</h3>
                        <p>The name Gatsby is inspired by <b>F. Scott Fitzgerald’s iconic novel, The Great Gatsby</b>.
                            Just like Gatsby’s dream of creating an enduring image of American prowess, we believe that
                            everyone deserves a chance to have their voice heard and their story told. At Gatsby Press,
                            we translate dreams, ideas, and experiences into powerful narratives that resonate with
                            audiences across the globe..</p>
                        <div class="progress-indicators">
                            <div class="progress-item">
                                <div class="progress-icon">🚀</div>
                                <span>Founded in 2020</span>
                            </div>
                            <div class="progress-item">
                                <div class="progress-icon">📈</div>
                                <span>Rapid Growth</span>
                            </div>
                            <div class="progress-item">
                                <div class="progress-icon">🌟</div>
                                <span>Industry Leader</span>
                            </div>
                        </div>
                    </div>
                    <div class="about-image">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&amp;ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&amp;auto=format&amp;fit=crop&amp;w=2071&amp;q=80"
                                alt="Our Story - Team Collaboration">
                            <div class="image-overlay"></div>
                        </div>
                    </div>
                </div>

                <div class="about-grid about-grid-reverse fade-in-up">
                    <div class="about-text">
                        <div class="section-badge">What We Do</div>
                        <h3>What We Do</h3>
                        <p>We provide a wide range of PR and media solutions tailored to your unique needs:</p>
                        <p>• PR Consultancy & Strategy – Producing personalized plans to shape your brand.<br>
                            • Reputation Management – Building, restoring, and protecting your public image.<br>
                            • Premium Publication Placement – Getting your story featured in top-tier magazines,
                            journals, and digital platforms.<br>
                            • Personal Branding – Helping entrepreneurs, executives, and thought leaders establish
                            authority in their industries.<br>
                            • Media Outreach – Connecting your voice with journalists, editors, and influencers who
                            matter.<br>
                            • Storytelling Excellence – Transforming your ideas into compelling narratives that
                            resonate.
                        </p>
                        <div class="progress-indicators">
                            <div class="progress-item">
                                <span class="progress-icon">✨</span>
                                <span>Intuitive Content Editor</span>
                            </div>
                            <div class="progress-item">
                                <span class="progress-icon">📊</span>
                                <span>Advanced Analytics</span>
                            </div>
                            <div class="progress-item">
                                <span class="progress-icon">🔧</span>
                                <span>Custom Integrations</span>
                            </div>
                        </div>
                    </div>
                    <div class="about-image">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&amp;ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&amp;auto=format&amp;fit=crop&amp;w=2015&amp;q=80"
                                alt="What We Do - Content Management">
                            <div class="image-overlay"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Mission & Vision Section -->
        <section class="mission-vision">
            <div class="container">
                <div class="section-header fade-in-up">
                    <h2 class="section-title">Our Mission & Vision</h2>
                    <p class="section-subtitle">Driving innovation in content management to help businesses succeed in
                        the digital age</p>
                </div>

                <div class="mission-grid">
                    <div class="mission-card fade-in-up" data-delay="100">
                        <div class="mission-icon">
                            <div class="icon-bg"></div>
                            <span>🎯</span>
                        </div>
                        <h3 class="mission-title">Our Mission</h3>
                        <p class="mission-description">To empower individuals and brands by giving them a credible and
                            creative voice in the media world; one that inspires trust, drives recognition, and builds
                            long-term influence.</p>
                    </div>
                    <div class="mission-card fade-in-up" data-delay="200">
                        <div class="mission-icon">
                            <div class="icon-bg"></div>
                            <span>💡</span>
                        </div>
                        <h3 class="mission-title">Our Approach</h3>
                        <p class="mission-description">At Gatsby Press, we don’t believe in cookie-cutter solutions.
                            Every client’s story is unique. We combine creativity, media expertise, and data-driven
                            insights to deliver measurable results.</p>
                    </div>
                    <div class="mission-card fade-in-up" data-delay="300">
                        <div class="mission-icon">
                            <div class="icon-bg"></div>
                            <span>🔮</span>
                        </div>
                        <h3 class="mission-title">Our Vision</h3>
                        <p class="mission-description">To become the leading PR consultancy that bridges powerful
                            stories with global audiences, shaping narratives that transcend boundaries and stand the
                            test of time.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Values Section -->
        <section class="values-section">
            <div class="container">
                <div class="section-header fade-in-up">
                    <h2 class="section-title">Our Core Values</h2>
                    <p class="section-subtitle">The principles that guide everything we do</p>
                </div>

                <div class="values-grid">
                    <div class="value-item fade-in-up" data-delay="100">
                        <div class="value-icon">
                            <span>🚀</span>
                        </div>
                        <h3 class="value-title">PR Consultancy</h3>
                        <p class="value-description">We provide strategic, innovative, and sustainable PR solutions that
                            deliver meaningful impact.</p>
                    </div>
                    <div class="value-item fade-in-up" data-delay="150">
                        <div class="value-icon">
                            <span>🤝</span>
                        </div>
                        <h3 class="value-title">Collaboration</h3>
                        <p class="value-description">We believe in the power of teamwork and partnership—both within our
                            team and alongside our clients.</p>
                    </div>
                    <div class="value-item fade-in-up" data-delay="200">
                        <div class="value-icon">
                            <span>🎯</span>
                        </div>
                        <h3 class="value-title">Excellence</h3>
                        <p class="value-description">We strive to achieve the highest standards in storytelling,
                            communication, and execution.</p>
                    </div>
                    <div class="value-item fade-in-up" data-delay="250">
                        <div class="value-icon">
                            <span>💪</span>
                        </div>
                        <h3 class="value-title">Integrity</h3>
                        <p class="value-description">We are committed to honesty, transparency, and ethical practices in
                            everything we do.</p>
                    </div>
                    <div class="value-item fade-in-up" data-delay="300">
                        <div class="value-icon">
                            <span>🌱</span>
                        </div>
                        <h3 class="value-title">Growth</h3>
                        <p class="value-description">We continuously learn, evolve, and innovate to help our clients—and
                            ourselves—thrive in a changing world.</p>
                    </div>
                    <div class="value-item fade-in-up" data-delay="350">
                        <div class="value-icon">
                            <span>❤️</span>
                        </div>
                        <h3 class="value-title">Customer Focus</h3>
                        <p class="value-description">We prioritize our clients’ needs, ensuring their stories are heard,
                            valued, and positioned for success.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section class="team-section">
            <div class="container">
                <div class="section-header fade-in-up">
                    <h2 class="section-title">Meet Our Team</h2>
                    <p class="section-subtitle">The passionate professionals behind GatsbyPress</p>
                </div>

                <div class="team-grid">
                    <div class="team-member fade-in-up" data-delay="100">
                        <div class="member-card">
                            <div class="member-avatar">
                                <span>EC</span>
                                <div class="avatar-bg"></div>
                            </div>
                            <div class="member-info">
                                <h3 class="member-name">Ethan Cross</h3>
                                <p class="member-role">Senior Editor & PR Stategist</p>
                                <p class="member-bio">Visionary Journalists with 5+ years in content management and
                                    digital marketing. Passionate about making technology accessible to everyone.</p>
                            </div>
                            <div class="member-overlay"></div>
                        </div>
                    </div>
                    <div class="team-member fade-in-up" data-delay="200">
                        <div class="member-card">
                            <div class="member-avatar">
                                <span>TJ</span>
                                <div class="avatar-bg"></div>
                            </div>
                            <div class="member-info">
                                <h3 class="member-name">Tyler Jones</h3>
                                <p class="member-role">PR Consultant</p>
                                <p class="member-bio">Technology expert with deep expertise in modern web frameworks and
                                    scalable architecture. Drives our technical innovation.</p>
                            </div>
                            <div class="member-overlay"></div>
                        </div>
                    </div>
                    <div class="team-member fade-in-up" data-delay="300">
                        <div class="member-card">
                            <div class="member-avatar">
                                <span>MD</span>
                                <div class="avatar-bg"></div>
                            </div>
                            <div class="member-info">
                                <h3 class="member-name">Mike Davis</h3>
                                <p class="member-role">Head of PR</p>
                                <p class="member-bio">Product strategist focused on user experience and market needs.
                                    Ensures our platform delivers real value to users.</p>
                            </div>
                            <div class="member-overlay"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="stats-section">
            <div class="stats-bg"></div>
            <div class="container">
                <div class="section-header fade-in-up">
                    <h2 class="section-title">GatsbyPress by the Numbers</h2>
                    <p class="section-subtitle">Our impact in the content management space</p>
                </div>

                <div class="stats-grid">
                    <div class="stat-item fade-in-up" data-delay="100">
                        <div class="value-icon">👥</div>
                        <div class="stat-number" data-target="100">0+</div>
                        <div class="stat-label">Active Users</div>
                    </div>
                    <div class="stat-item fade-in-up" data-delay="200">
                        <div class="value-icon">🏢</div>
                        <div class="stat-number" data-target="50">0+</div>
                        <div class="stat-label">Businesses Served</div>
                    </div>

                    <div class="stat-item fade-in-up" data-delay="400">
                        <div class="value-icon">🕐</div>
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Support</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->


        <script src="about-us.html"></script>
        <script>
            // Intersection Observer for scroll animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const delay = entry.target.getAttribute('data-delay') || 0;
                        setTimeout(() => {
                            entry.target.classList.add('visible');
                        }, delay);
                    }
                });
            }, observerOptions);

            // Counter animation function
            function animateCounter(element, target, duration = 2000) {
                const start = 0;
                const startTime = performance.now();

                function updateCounter(currentTime) {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);

                    // Easing function for smooth animation
                    const easeOutQuart = 1 - Math.pow(1 - progress, 4);

                    let current;
                    if (target.toString().includes('.')) {
                        current = (start + (target - start) * easeOutQuart).toFixed(1);
                    } else {
                        current = Math.floor(start + (target - start) * easeOutQuart);
                    }

                    element.textContent = current;

                    if (progress < 1) {
                        requestAnimationFrame(updateCounter);
                    } else {
                        element.textContent = target;
                    }
                }

                requestAnimationFrame(updateCounter);
            }

            // Parallax effect for floating elements
            function initParallax() {
                const floatingElements = document.querySelectorAll('.floating-element');

                window.addEventListener('scroll', () => {
                    const scrolled = window.pageYOffset;
                    const parallax = scrolled * 0.5;

                    floatingElements.forEach((element, index) => {
                        const speed = (index + 1) * 0.1;
                        element.style.transform = `translateY(${parallax * speed}px)`;
                    });
                });
            }

            // Smooth scroll for anchor links
            function initSmoothScroll() {
                document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                    anchor.addEventListener('click', function (e) {
                        e.preventDefault();
                        const target = document.querySelector(this.getAttribute('href'));
                        if (target) {
                            target.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }
                    });
                });
            }

            // Cursor effect for team members
            function initCursorEffect() {
                const teamMembers = document.querySelectorAll('.team-member');

                teamMembers.forEach(member => {
                    member.addEventListener('mousemove', (e) => {
                        const rect = member.getBoundingClientRect();
                        const x = e.clientX - rect.left;
                        const y = e.clientY - rect.top;

                        const centerX = rect.width / 2;
                        const centerY = rect.height / 2;

                        const rotateX = (y - centerY) / 10;
                        const rotateY = (centerX - x) / 10;

                        member.querySelector('.member-card').style.transform =
                            `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(50px)`;
                    });

                    member.addEventListener('mouseleave', () => {
                        member.querySelector('.member-card').style.transform =
                            'perspective(1000px) rotateX(0deg) rotateY(0deg) translateZ(0px)';
                    });
                });
            }

            // Typing effect for hero title
            function initTypingEffect() {
                const heroTitle = document.querySelector('.hero-title');
                const text = heroTitle.textContent;
                heroTitle.textContent = '';

                let i = 0;
                const typeWriter = () => {
                    if (i < text.length) {
                        heroTitle.textContent += text.charAt(i);
                        i++;
                        setTimeout(typeWriter, 100);
                    }
                };

                setTimeout(typeWriter, 1000);
            }

            // Dynamic background particles
            function initBackgroundParticles() {
                const hero = document.querySelector('.hero-section');
                const particleCount = 20;

                for (let i = 0; i < particleCount; i++) {
                    const particle = document.createElement('div');
                    particle.className = 'particle';
                    particle.style.cssText = `
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            top: ${Math.random() * 100}%;
            left: ${Math.random() * 100}%;
            animation: float ${3 + Math.random() * 4}s ease-in-out infinite;
            animation-delay: ${Math.random() * 2}s;
            `;
                    hero.appendChild(particle);
                }
            }

            // Performance optimized scroll handler
            let ticking = false;

            function handleScroll() {
                if (!ticking) {
                    requestAnimationFrame(() => {
                        // Add scroll-based animations here if needed
                        ticking = false;
                    });
                    ticking = true;
                }
            }

            // Initialize everything when DOM is loaded
            document.addEventListener('DOMContentLoaded', function () {
                // Initialize scroll animations
                const elementsToAnimate = document.querySelectorAll('.fade-in-up');
                elementsToAnimate.forEach(element => {
                    observer.observe(element);
                });

                // Initialize counter animations when stats section is visible
                const statsSection = document.querySelector('.stats-section');
                if (statsSection) {
                    const statsObserver = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                const counters = entry.target.querySelectorAll('.stat-number[data-target]');
                                counters.forEach(counter => {
                                    const target = parseFloat(counter.getAttribute('data-target'));
                                    animateCounter(counter, target);
                                });
                                statsObserver.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.5 });

                    statsObserver.observe(statsSection);
                }

                // Initialize hero stats counter animation
                const heroStats = document.querySelectorAll('.hero-stat .stat-number[data-target]');
                setTimeout(() => {
                    heroStats.forEach(counter => {
                        const target = parseFloat(counter.getAttribute('data-target'));
                        animateCounter(counter, target, 3000);
                    });
                }, 2000);

                // Initialize other effects
                initParallax();
                initSmoothScroll();
                initCursorEffect();
                initTypingEffect();
                initBackgroundParticles();

                // Add scroll event listener
                window.addEventListener('scroll', handleScroll, { passive: true });

                // Add window resize handler for responsive adjustments
                window.addEventListener('resize', () => {
                    // Recalculate animations if needed
                });

                // Add loading animation
                document.body.style.opacity = '0';
                setTimeout(() => {
                    document.body.style.transition = 'opacity 0.5s ease-in-out';
                    document.body.style.opacity = '1';
                }, 100);
            });

            // Add some interactive features
              document.addEventListener('DOMContentLoaded', function () {
                // Add click ripple effect to buttons
                const buttons = document.querySelectorAll('.cta-btn, .mission-card, .value-item');

                buttons.forEach(button => {
                    button.addEventListener('click', function (e) {
                        const ripple = document.createElement('span');
                        const rect = this.getBoundingClientRect();
                        const size = Math.max(rect.width, rect.height);
                        const x = e.clientX - rect.left - size / 2;
                        const y = e.clientY - rect.top - size / 2;

                        ripple.style.cssText = `
                position: absolute;
                width: ${size}px;
                height: ${size}px;
                left: ${x}px;
                top: ${y}px;
                background: rgba(255, 255, 255, 0.3);
                border-radius: 50%;
                transform: scale(0);
                animation: ripple 0.6s ease-out;
                pointer-events: none;
                z-index: 1;
              `;

                        this.style.position = 'relative';
                        this.style.overflow = 'hidden';
                        this.appendChild(ripple);

                        setTimeout(() => {
                            ripple.remove();
                        }, 600);
                    });
                });

                // Add CSS for ripple animation
                const style = document.createElement('style');
                style.textContent = `
             @keyframes ripple {
              to {
                transform: scale(2);
                opacity: 0;
            }
           }
           `;
                document.head.appendChild(style);
            });

            // Enhanced mouse tracking for cards
            document.addEventListener('DOMContentLoaded', function () {
                const cards = document.querySelectorAll('.mission-card, .value-item, .team-member');

                cards.forEach(card => {
                    card.addEventListener('mouseenter', function () {
                        this.style.transition = 'all 0.3s ease';
                    });

                    card.addEventListener('mousemove', function (e) {
                        const rect = this.getBoundingClientRect();
                        const x = e.clientX - rect.left;
                        const y = e.clientY - rect.top;

                        const centerX = rect.width / 2;
                        const centerY = rect.height / 2;

                        const rotateX = (y - centerY) / 20;
                        const rotateY = (centerX - x) / 20;

                        this.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(10px)`;
                    });

                    card.addEventListener('mouseleave', function () {
                        this.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) translateZ(0px)';
                    });
                });
            });
        </script>


        <section id="reviews" class="row pt-5 pt-md-7 pb-0 pb-md-9">

            <div class="container">
                <div class="row px-3 pl-md-0 pr-md-0">
                    <div class="lqd-column col-lg-10 col-lg-offset-1 pl-4 pr-4 pl-md-0 pr-md-0 col-md-12"
                        data-custom-animations="true"
                        data-ca-options='{"triggerHandler":"inview", "animationTarget":"all-childs", "duration":"1000", "delay":"75", "easing":"easeOutQuint", "direction":"forward", "initValues":{"translateY":30, "opacity":0}, "animations":{"translateY":0, "opacity":1}}'>
                        <header class="fancy-title mb-50 text-center text-left-mob" style="margin-top:-30px">
                            <h2 class="mt-1 mb-4 text-lh-xxs text-left-mob">Trusted by Thousands of Businesses Worldwide
                            </h2>
                            <p class="lead mb-2 pr-md-8 pl-md-8">
                                We work with people and businesses looking to get more exposure. We have worked with
                                businesses, eCommerce websites, charities, influencers, artists, musicians, and
                                creators.
                            </p>
                            <div class="mt-3 mb-0 pb-1 display-block">
                                <span class="mx-0">
                                    <span class="fa-stack bp_rating">
                                        <i class="fas fa-square fa-stack-2x"></i>
                                        <i class="fas fa-star fa-stack-1x"></i>
                                    </span>
                                    <span class="fa-stack bp_rating">
                                        <i class="fas fa-square fa-stack-2x"></i>
                                        <i class="fas fa-star fa-stack-1x"></i>
                                    </span>
                                    <span class="fa-stack bp_rating">
                                        <i class="fas fa-square fa-stack-2x"></i>
                                        <i class="fas fa-star fa-stack-1x"></i>
                                    </span>
                                    <span class="fa-stack bp_rating">
                                        <i class="fas fa-square fa-stack-2x"></i>
                                        <i class="fas fa-star fa-stack-1x"></i>
                                    </span>
                                    <span class="fa-stack bp_rating">
                                        <i class="fas fa-square fa-stack-2x"></i>
                                        <i class="fas fa-star fa-stack-1x"></i>
                                    </span>
                                </span>
                                <br>
                                <p class="mt-1">Rated <strong>Excellent</strong> 4.7</p>
                                <a href="https://www.trustpilot.com/review/Gatsbypress.com?showall=true&amp;star=1&amp;stars=3&amp;stars=4&amp;stars=5"
                                    target="_Blank"><i class="fas fa-external-link-alt"></i> See more reviews on
                                    TrustPilot</a>

                            </div>
                            <!-- <a target="_Blank" href="https://www.trustpilot.com/review/gatsbypress.com?showall=true&star=1&stars=3&stars=4&stars=5" ><img src="https://www.gatsbypress.com/assets/img/theme/review-brand-push-emoji-75.png" alt="Gatsbypress Reviews" loading="lazy" width="36px" height="34" class="pr-1"> <span style="text-decoration: underline;">Check out our reviews on TrustPilot</span></a>   -->
                        </header>
                    </div>

                </div>
            </div>

            <div class="container-fluid mb-0 mb-md-3">
                <div
                    class="carousel-container carousel-nav-floated carousel-nav-middle carousel-nav-bordered carousel-nav-circle carousel-nav-sm">

                    <div class="carousel-items row"
                        data-lqd-flickity='{ "groupCells": false, "wrapAround": true, "cellAlign": "center", "randomVerOffset":false, "autoPlay": 3500}'>


                        <div class='carousel-item col-md-3 col-sm-5 col-xs-10'>
                            <a href='https://www.trustpilot.com/review/gatsbypress.com?showall=true&amp;star=1&amp;stars=3&amp;stars=4&amp;stars=5'
                                target='_Blank' class='review-5-star'>

                                <div class='review-box'>
                                    <!--<img class='star-rating' src='https://www.gatsbypress.com/assets/img/brandpush-review-stars-5.svg'>-->
                                    <a href="https://www.trustpilot.com/reviews/686f06b7598e331937130425">
                                        <h6>GatsbyPress is the One!</h6>
                                    </a> <br>
                                    <span class='review-text'>


                                        As a poet it was not easy to find marketing partner. Especially those who
                                        understand Art and Audience. My poetry collection War Pieces Reflected really
                                        well in the PR Articles that GatsbyPress has published. GatsbyPress did great
                                        efforts. any author looking to gain visibility GatsbyPress is the one.

                                        <span style="font-weight: 700;">Joseph Roberts<br>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span></span>

                                    </span>
                                </div>
                            </a>

                            <a href='https://www.trustpilot.com/review/gatsbypress.com?showall=true&amp;star=1&amp;stars=3&amp;stars=4&amp;stars=5'
                                target='_Blank' class='review-5-star'>


                            </a>
                        </div>

                        <div class='carousel-item col-md-3 col-sm-5 col-xs-10'>
                            <a href='https://www.trustpilot.com/review/gatsbypress.com?showall=true&amp;star=1&amp;stars=3&amp;stars=4&amp;stars=5'
                                target='_Blank' class='review-5-star'>

                                <div class='review-box'>
                                    <!--<img class='star-rating' src='https://www.gatsbypress.com/assets/img/brandpush-review-stars-5.svg'>-->
                                    <a href="https://www.trustpilot.com/reviews/6855d245aa9631b54e1178ac">
                                        <h6>I came across their ad on Instagram and…</h6>
                                    </a><br>
                                    <span class='review-text'>


                                        I came across their ad on Instagram and reached out with an inquiry. They
                                        responded promptly and had my articles published on Yahoo Finance and NY Weekly
                                        within 24 hours. Highly recommended!

                                        <span style="font-weight: 700;"> Peter Peak<br>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span></span>

                                    </span>
                                </div>
                            </a>

                            <a href='https://www.trustpilot.com/review/gatsbypress.com?showall=true&amp;star=1&amp;stars=3&amp;stars=4&amp;stars=5'
                                target='_Blank' class='review-5-star'>


                            </a>
                        </div>

                        <div class='carousel-item col-md-3 col-sm-5 col-xs-10'>
                            <a href='https://www.trustpilot.com/review/gatsbypress.com?showall=true&amp;star=1&amp;stars=3&amp;stars=4&amp;stars=5'
                                target='_Blank' class='review-4-star'>

                                <div class='review-box'>
                                    <!--<img class='star-rating' src='https://www.gatsbypress.com/assets/img/brandpush-review-stars-4.svg'>-->
                                    <a href="https://www.trustpilot.com/reviews/67f02055bd21651793e0a622">
                                        <h6>Getting featured on major magazines is hard</h6>
                                    </a> <br>
                                    <span class='review-text'>


                                        I wanted to feature my business on major publications so that I grow my business
                                        model. It was great hard to do. However, their consultant Nora was able to help
                                        me exponentially. Not only did she got me featured on MSN, they also helped me
                                        with the SEO of my website! I'm getting organic clients without spending
                                        thousands on paid marketing!!!!!! Highly recommend them...

                                        <span style="font-weight: 700;">Steve Acevedo<br>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star4'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star4'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star4'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star4'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star-null'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span></span>

                                    </span>
                                </div>
                            </a>

                            <a href='https://www.trustpilot.com/review/gatsbypress.com?showall=true&amp;star=1&amp;stars=3&amp;stars=4&amp;stars=5'
                                target='_Blank' class='review-5-star'>


                            </a>
                        </div>

                        <div class='carousel-item col-md-3 col-sm-5 col-xs-10'>
                            <a href='https://www.trustpilot.com/review/gatsbypress.com?showall=true&amp;star=1&amp;stars=3&amp;stars=4&amp;stars=5'
                                target='_Blank' class='review-5-star'>

                                <div class='review-box'>
                                    <!--<img class='star-rating' src='https://www.gatsbypress.com/assets/img/brandpush-review-stars-5.svg'>-->
                                    <a href="https://www.trustpilot.com/reviews/67d9a0a59246d2fcebae3161">
                                        <h6>A satisfactory experience</h6>
                                    </a> <br>
                                    <span class='review-text'>


                                        After my book was published, I wanted to market it to the right audience. But I
                                        didn't know what I was looking for. Thanks to Nora, I was able to not only
                                        market my book but also generate 10 sales within the first month, just as they
                                        promised!

                                        <span style="font-weight: 700;">Rachel Adams<br>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span></span>

                                    </span>
                                </div>
                            </a>

                            <a href='https://www.trustpilot.com/review/gatsbypress.com?showall=true&amp;star=1&amp;stars=3&amp;stars=4&amp;stars=5'
                                target='_Blank' class='review-5-star'>


                            </a>
                        </div>

                        <div class='carousel-item col-md-3 col-sm-5 col-xs-10'>
                            <a href='https://www.trustpilot.com/review/gatsbypress.com?showall=true&amp;star=1&amp;stars=3&amp;stars=4&amp;stars=5'
                                target='_Blank' class='review-5-star'>

                                <div class='review-box'>
                                    <!--<img class='star-rating' src='https://www.gatsbypress.com/assets/img/brandpush-review-stars-5.svg'>-->
                                    <a href="https://www.trustpilot.com/reviews/67cb2f4cc44c521d771eeb93">
                                        <h6>Working with Gatsbypress for my PR…</h6>
                                    </a> <br>
                                    <span class='review-text'>


                                        Working with Gatsbypress for my PR marketing was a great experience. Their team
                                        was professional,strategic and excellent result. The campaign bosted my brands
                                        visibility and credibility, with clear communication throughout. Highly
                                        recommend their services!

                                        <span style="font-weight: 700;">kaitlin Bodden<br>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span>
                                            <span class='fa-stack bp_rating'>
                                                <i class='fas fa-square fa-stack-2x star5'></i>
                                                <i class='fas fa-star fa-stack-1x'></i>
                                            </span></span>

                                    </span>
                                </div>
                            </a>

                            <a href='https://www.trustpilot.com/review/gatsbypress.com?showall=true&amp;star=1&amp;stars=3&amp;stars=4&amp;stars=5'
                                target='_Blank' class='review-5-star'>


                            </a>
                        </div>

                    </div>
                    <!-- /.carousel-items row -->

                </div>
                <!-- /.carousel-container -->
            </div>
            <div class="container">
                <div class="row">

                </div>
            </div>

            <div class="custom-shape-divider-bottom-1621016099">
                <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 1200 120"
                    preserveaspectratio="none">
                    <path
                        d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z"
                        class="shape-fill"></path>
                </svg>
            </div>

        </section>

        <?php include "../includes/footer.php" ?>

        <?php include "../includes/scripts.php" ?>

</body>


</html>