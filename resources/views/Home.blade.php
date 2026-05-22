<!DOCTYPE html>
<html lang="zxx">

@include('components.head')
<body>
    <!--! ================================================================ !-->
    <!--! [Start] Navigation Menu !-->
    <!--! ================================================================ !-->
    @include('components.nav')
    <!--! ================================================================ !-->
    <!--! [End] Navigation Menu !-->
    <!--! ================================================================ !-->
    
    <!--! ================================================================ !-->
    <!--! [Start] Header !-->
    <!--! ================================================================ !-->
    @include('components.header')
    <!--! ================================================================ !-->
    <!--! [End] Header !-->
    <!--! ================================================================ !-->
    
    <!--! ================================================================ !-->
    <!--! [Start] Main Content !-->
    <!--! ================================================================ !-->
    <main @class(['nxl-container'])>
        <div @class(['nxl-content'])>
            <!-- [ Main Content ] start -->
            <div @class(['main-content'])>
                <style>
                    /* Hero Section */
                    .hero-section {
                        background: linear-gradient(135deg, #8B0000 0%, #B22222 50%, #DC143C 100%);
                        border-radius: 24px;
                        padding: 60px;
                        margin-bottom: 40px;
                        position: relative;
                        overflow: hidden;
                        box-shadow: 0 10px 40px rgba(139, 0, 0, 0.2);
                    }

                    .hero-content {
                        position: relative;
                        z-index: 2;
                        max-width: 800px;
                    }

                    .hero-section h1 {
                        color: #ffffff;
                        font-size: 48px;
                        font-weight: 600;
                        margin-bottom: 20px;
                        line-height: 1.2;
                    }

                    .hero-subtitle {
                        color: rgba(255, 255, 255, 0.95);
                        font-size: 20px;
                        line-height: 1.5;
                    }

                    .hero-decoration {
                        position: absolute;
                        right: 60px;
                        top: 50%;
                        transform: translateY(-50%);
                        opacity: 0.6;
                    }

                    /* Content Section */
                    .content-section {
                        background-color: #ffffff;
                        border-radius: 16px;
                        padding: 50px;
                        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
                    }

                    .description {
                        margin-bottom: 50px;
                    }

                    .description p {
                        color: #4a4a4a;
                        font-size: 16px;
                        margin-bottom: 20px;
                        line-height: 1.7;
                    }

                    .description .highlight {
                        color: #8B0000;
                        font-weight: 600;
                        font-size: 17px;
                    }

                    /* Feature Cards */
                    .feature-cards {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                        gap: 24px;
                        margin-bottom: 50px;
                    }

                    .feature-card {
                        background-color: #ffffff;
                        border: 1px solid #e5e5e5;
                        border-radius: 12px;
                        padding: 30px;
                        transition: all 0.3s ease;
                        cursor: pointer;
                    }

                    .feature-card:hover {
                        border-color: #8B0000;
                        box-shadow: 0 8px 24px rgba(139, 0, 0, 0.1);
                        transform: translateY(-4px);
                    }

                    .card-icon {
                        width: 56px;
                        height: 56px;
                        border-radius: 12px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        margin-bottom: 20px;
                        transition: transform 0.3s ease;
                    }

                    .feature-card:hover .card-icon {
                        transform: scale(1.1);
                    }

                    .icon-blue {
                        background-color: #e3f2fd;
                        color: #1976d2;
                    }

                    .icon-green {
                        background-color: #e8f5e9;
                        color: #388e3c;
                    }

                    .icon-purple {
                        background-color: #f3e5f5;
                        color: #7b1fa2;
                    }

                    .icon-orange {
                        background-color: #fff3e0;
                        color: #f57c00;
                    }

                    .feature-card h3 {
                        color: #1a1a1a;
                        font-size: 20px;
                        font-weight: 600;
                        margin-bottom: 12px;
                    }

                    .feature-card p {
                        color: #666;
                        font-size: 15px;
                        line-height: 1.5;
                    }

                    /* Footer Info */
                    .footer-info {
                        background-color: #f9f9f9;
                        border-radius: 12px;
                        padding: 30px;
                        text-align: center;
                        border: 1px solid #e5e5e5;
                    }

                    .footer-info p {
                        color: #666;
                        font-size: 14px;
                        margin-bottom: 8px;
                    }

                    .footer-info p:last-child {
                        margin-bottom: 0;
                    }

                    .footer-info strong {
                        color: #333;
                        font-weight: 600;
                    }

                    /* Responsive Design */
                    @media (max-width: 1024px) {
                        .hero-section {
                            padding: 50px 40px;
                        }

                        .hero-section h1 {
                            font-size: 40px;
                        }

                        .hero-decoration {
                            right: 40px;
                        }
                    }

                    @media (max-width: 768px) {
                        .hero-section {
                            padding: 40px 30px;
                        }

                        .hero-section h1 {
                            font-size: 32px;
                        }

                        .hero-subtitle {
                            font-size: 18px;
                        }

                        .hero-decoration {
                            display: none;
                        }

                        .content-section {
                            padding: 30px;
                        }

                        .feature-cards {
                            grid-template-columns: 1fr;
                            gap: 20px;
                        }
                    }

                    @media (max-width: 480px) {
                        .hero-section {
                            padding: 30px 20px;
                        }

                        .hero-section h1 {
                            font-size: 28px;
                        }

                        .hero-subtitle {
                            font-size: 16px;
                        }

                        .content-section {
                            padding: 24px 20px;
                        }

                        .description p {
                            font-size: 15px;
                        }

                        .feature-card {
                            padding: 24px;
                        }
                    }
                </style>

                <!-- Hero Section -->
                <div class="hero-section">
                    <div class="hero-content">
                        <h1>Welcome to the LMI Competency Framework</h1>
                        <p class="hero-subtitle">The Group-wide reference point for defining the skills, behaviours, and capabilities required to succeed at LMI Holdings.</p>
                    </div>
                    <div class="hero-decoration">
                        <svg width="200" height="240" viewBox="0 0 200 240" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="100" cy="80" r="60" stroke="rgba(255,255,255,0.15)" stroke-width="3" fill="none"/>
                            <circle cx="100" cy="80" r="40" stroke="rgba(255,255,255,0.1)" stroke-width="2" fill="none"/>
                            <path d="M100 140 L70 240 L100 220 L130 240 Z" fill="rgba(255,255,255,0.1)" stroke="rgba(255,255,255,0.15)" stroke-width="2"/>
                        </svg>
                    </div>
                </div>

                <!-- Content Section -->
                <div class="content-section">
                    <div class="description">
                        <p>This framework reflects our commitment to building a high-performing, future-ready workforce by clearly articulating what excellence looks like across roles and levels. It provides a common language for performance, development, and career progression, ensuring consistency while supporting the diverse needs of our businesses.</p>

                        <p>The LMI Competency Framework guides how we recruit, develop, assess, and grow our people. It aligns individual capability with business strategy and supports informed decisions on learning investments, talent development, and succession planning.</p>

                        <p>As a living framework, it evolves with our strategy, our people, and the environments in which we operate. We encourage all employees and leaders to actively use the framework as a tool for continuous learning, professional growth, and shared accountability for performance.</p>

                        <p class="highlight">Together, this framework helps us develop the capabilities that drive sustainable success for LMI Holdings.</p>
                    </div>

                    <!-- Feature Cards -->
                    <div class="feature-cards">
                        <div class="feature-card">
                            <div class="card-icon icon-blue">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/>
                                    <circle cx="12" cy="12" r="5" stroke="currentColor" stroke-width="2"/>
                                    <circle cx="12" cy="12" r="1.5" fill="currentColor"/>
                                </svg>
                            </div>
                            <h3>Competency Model</h3>
                            <p>Explore core, leadership, and functional competencies that define success</p>
                        </div>

                        <div class="feature-card">
                            <div class="card-icon icon-green">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7 17L17 7M17 7H9M17 7V15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <h3>Proficiency Levels</h3>
                            <p>Understand the five levels from awareness to expert mastery</p>
                        </div>

                        <div class="feature-card">
                            <div class="card-icon icon-purple">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2"/>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <h3>Assessment</h3>
                            <p>Conduct competency assessments and track employee progress</p>
                        </div>

                        <div class="feature-card">
                            <div class="card-icon icon-orange">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="8" r="7" stroke="currentColor" stroke-width="2"/>
                                    <path d="M12 15v6M8.5 19h7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    <circle cx="12" cy="8" r="2" fill="currentColor"/>
                                </svg>
                            </div>
                            <h3>Gap Analysis</h3>
                            <p>Identify skill gaps and receive learning recommendations</p>
                        </div>
                    </div>

                    <!-- Footer Info -->
                    <div class="footer-info">
                        <p><strong>Version:</strong> 1.0.0 | <strong>Contact:</strong> L&D Unit - LMI Holdings</p>
                        <p>For support or feedback, please contact the Learning & Development team</p>
                    </div>
                </div>
            </div>
            <!-- [ Main Content ] end -->
        </div>
        
        <!-- [ Footer ] start -->
        @include('components.footer')
        <!-- [ Footer ] end -->
    </main>
    <!--! ================================================================ !-->
    <!--! [End] Main Content !-->
    <!--! ================================================================ !-->

    <!--! ================================================================ !-->
    <!--! Footer Script !-->
    <!--! ================================================================ !-->
    @include('components.dashboard_scripts')
</body>
</html>