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
                    .about-hero-section {
                        background: linear-gradient(135deg, #8B0000 0%, #B22222 50%, #DC143C 100%);
                        border-radius: 24px;
                        padding: 60px;
                        margin-bottom: 40px;
                        position: relative;
                        overflow: hidden;
                        box-shadow: 0 10px 40px rgba(139, 0, 0, 0.2);
                    }

                    .about-hero-content {
                        position: relative;
                        z-index: 2;
                        text-align: center;
                        max-width: 900px;
                        margin: 0 auto;
                    }

                    .about-hero-section h1 {
                        color: #ffffff;
                        font-size: 48px;
                        font-weight: 600;
                        margin-bottom: 20px;
                        line-height: 1.2;
                    }

                    .about-hero-subtitle {
                        color: rgba(255, 255, 255, 0.95);
                        font-size: 20px;
                        line-height: 1.5;
                    }

                    /* Content Sections */
                    .about-content-section {
                        background-color: #ffffff;
                        border-radius: 16px;
                        padding: 50px;
                        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
                        margin-bottom: 30px;
                    }

                    .about-section-title {
                        color: #8B0000;
                        font-size: 32px;
                        font-weight: 600;
                        margin-bottom: 24px;
                        border-bottom: 3px solid #8B0000;
                        padding-bottom: 12px;
                    }

                    .about-description p {
                        color: #4a4a4a;
                        font-size: 16px;
                        margin-bottom: 20px;
                        line-height: 1.7;
                    }

                    .about-description .highlight {
                        color: #8B0000;
                        font-weight: 600;
                        font-size: 17px;
                    }

                    /* Objectives List */
                    .objectives-list {
                        margin: 30px 0;
                        padding-left: 0;
                        list-style: none;
                    }

                    .objectives-list li {
                        padding: 20px;
                        margin-bottom: 16px;
                        background-color: #f9f9f9;
                        border-left: 4px solid #8B0000;
                        border-radius: 8px;
                        color: #4a4a4a;
                        font-size: 16px;
                        line-height: 1.7;
                        transition: all 0.3s ease;
                    }

                    .objectives-list li:hover {
                        background-color: #fff;
                        box-shadow: 0 4px 12px rgba(139, 0, 0, 0.1);
                        transform: translateX(5px);
                    }

                    .objectives-list li::before {
                        content: "✓";
                        color: #8B0000;
                        font-weight: bold;
                        font-size: 20px;
                        margin-right: 12px;
                    }

                    /* Governance Box */
                    .governance-box {
                        background: linear-gradient(135deg, #8B0000 0%, #B22222 100%);
                        border-radius: 16px;
                        padding: 40px;
                        color: white;
                        margin: 30px 0;
                        box-shadow: 0 8px 24px rgba(139, 0, 0, 0.15);
                    }

                    .governance-box h3 {
                        font-size: 24px;
                        margin-bottom: 16px;
                        font-weight: 600;
                    }

                    .governance-box p {
                        font-size: 16px;
                        line-height: 1.7;
                        opacity: 0.95;
                        margin-bottom: 20px;
                    }

                    .governance-list {
                        list-style: none;
                        padding-left: 0;
                        margin-top: 20px;
                    }

                    .governance-list li {
                        padding: 12px 0;
                        font-size: 16px;
                        line-height: 1.6;
                        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
                    }

                    .governance-list li:last-child {
                        border-bottom: none;
                    }

                    .governance-list li::before {
                        content: "●";
                        color: white;
                        font-weight: bold;
                        margin-right: 12px;
                    }

                    /* Footer Info */
                    .about-footer-info {
                        background-color: #f9f9f9;
                        border-radius: 12px;
                        padding: 30px;
                        text-align: center;
                        border: 1px solid #e5e5e5;
                        margin-top: 40px;
                    }

                    .about-footer-info p {
                        color: #666;
                        font-size: 14px;
                        margin-bottom: 8px;
                    }

                    .about-footer-info p:last-child {
                        margin-bottom: 0;
                    }

                    .about-footer-info strong {
                        color: #333;
                        font-weight: 600;
                    }

                    /* Responsive Design */
                    @media (max-width: 1024px) {
                        .about-hero-section {
                            padding: 50px 40px;
                        }

                        .about-hero-section h1 {
                            font-size: 40px;
                        }
                    }

                    @media (max-width: 768px) {
                        .about-hero-section {
                            padding: 40px 30px;
                        }

                        .about-hero-section h1 {
                            font-size: 32px;
                        }

                        .about-hero-subtitle {
                            font-size: 18px;
                        }

                        .about-content-section {
                            padding: 30px;
                        }

                        .governance-box {
                            padding: 30px 25px;
                        }
                    }

                    @media (max-width: 480px) {
                        .about-hero-section {
                            padding: 30px 20px;
                        }

                        .about-hero-section h1 {
                            font-size: 28px;
                        }

                        .about-hero-subtitle {
                            font-size: 16px;
                        }

                        .about-content-section {
                            padding: 24px 20px;
                        }

                        .about-section-title {
                            font-size: 24px;
                        }

                        .governance-box {
                            padding: 24px 20px;
                        }
                    }
                </style>

                <!-- Hero Section -->
                <div class="about-hero-section">
                    <div class="about-hero-content">
                        <h1>About the LMI Competency Framework</h1>
                        <p class="about-hero-subtitle">A structured and unified approach to defining excellence across the LMI Group</p>
                    </div>
                </div>

                <!-- What is the Framework Section -->
                <div class="about-content-section">
                    <h2 class="about-section-title">What is the LMI Competency Framework?</h2>
                    <div class="about-description">
                        <p>The LMI Competency Framework is a structured and unified approach to defining the knowledge, skills, behaviours, and capabilities required for success across the LMI Group. It provides a clear foundation for how we attract, develop, assess, and retain talent in alignment with our strategic objectives.</p>

                        <p>Developed as a core pillar of the Group's Learning and Development Policy, the framework ensures consistency in people management practices while allowing flexibility to address the unique operational needs of our subsidiaries.</p>
                    </div>
                </div>

                <!-- Framework Objectives Section -->
                <div class="about-content-section">
                    <h2 class="about-section-title">The Competency Framework is Intended to:</h2>
                    <ul class="objectives-list">
                        <li>Establish a common language for defining and assessing employee capabilities.</li>
                        <li>Support recruitment, selection, and placement by ensuring the right fit between roles and competencies.</li>
                        <li>Guide learning and development initiatives to address skill gaps and build future capability.</li>
                        <li>Inform performance management by linking individual contributions to defined competency standards.</li>
                        <li>Enable career progression and succession planning through clear expectations of growth and development.</li>
                    </ul>
                    <div class="about-description">
                        <p class="highlight">This approach ensures that the Group maintains a competent, high-performance, and future-ready workforce.</p>
                    </div>
                </div>

                <!-- Governance Section -->
                <div class="about-content-section">
                    <h2 class="about-section-title">How the Framework is Governed</h2>
                    <div class="governance-box">
                        <h3>Learning & Development Unit</h3>
                        <p>The Learning & Development (L&D) Unit is the custodian of the LMI Competency Framework. L&D works in close collaboration with HR Business Partners (HRBPs) and Business Heads across the Group to ensure:</p>
                        
                        <ul class="governance-list">
                            <li>Relevance to current and future business needs.</li>
                            <li>Consistent application across subsidiaries.</li>
                            <li>Periodic review and continuous improvement.</li>
                            <li>Integration with key people processes.</li>
                        </ul>
                    </div>
                    
                    <div class="about-description">
                        <p>This collaborative governance model ensures the framework remains practical, scalable, and aligned with organizational priorities.</p>
                    </div>
                </div>

                <!-- Footer Info -->
                <div class="about-footer-info">
                    <p><strong>Contact:</strong> Learning & Development Unit - LMI Holdings</p>
                    <p>For more information about the LMI Competency Framework, please contact the L&D team</p>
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