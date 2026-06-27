<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$successMessage = "";
$errorMessage = "";
$subscribeMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_contact'])) {
    $fullName = $_POST['full_name'] ?? '';
    $company = $_POST['company'] ?? '';
    $email = $_POST['email'] ?? '';
    $whatsapp = $_POST['whatsapp'] ?? '';
    $buildIdea = $_POST['build_idea'] ?? '';
    $budget = $_POST['budget'] ?? '';
    $timeline = $_POST['timeline'] ?? '';

    try {
        // DB connection
        $host = '127.0.0.1';
        $port = '3306';
        $user = 'root';
        $pass = ''; // WAMP default
        $dbName = 'qamartech';

        $pdo = new PDO("mysql:host=$host;port=$port", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create DB if not exists
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName`");
        $pdo->exec("USE `$dbName`");

        // Create table if not exists
        $tableQuery = "CREATE TABLE IF NOT EXISTS leads (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(255) NOT NULL,
            company VARCHAR(255),
            email VARCHAR(255) NOT NULL,
            whatsapp VARCHAR(255),
            build_idea TEXT NOT NULL,
            budget VARCHAR(50) NOT NULL,
            timeline VARCHAR(100) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $pdo->exec($tableQuery);

        // Insert data
        $stmt = $pdo->prepare("INSERT INTO leads (full_name, company, email, whatsapp, build_idea, budget, timeline) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$fullName, $company, $email, $whatsapp, $buildIdea, $budget, $timeline]);

        // Send Email
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 't2727895@gmail.com';
        $mail->Password   = 'jimkwofvnfokbooj';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('t2727895@gmail.com', 'QamarTech');
        $mail->addAddress('qamardeveloper1@gmail.com');
        $mail->addAddress('qamarwebdeveloper@gmail.com');

        $mail->isHTML(true);
        $mail->Subject = 'New Lead from QamarTech Website';
        $mail->Body    = "
            <h3>New Contact Request</h3>
            <p><strong>Name:</strong> $fullName</p>
            <p><strong>Company:</strong> $company</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>WhatsApp:</strong> $whatsapp</p>
            <p><strong>Budget:</strong> $budget</p>
            <p><strong>Timeline:</strong> $timeline</p>
            <p><strong>Idea:</strong><br/>$buildIdea</p>
        ";

        $mail->send();
        
        $successMessage = "Thank you! Your message has been sent successfully. We will get back to you soon.";
    } catch (Exception $e) {
        $errorMessage = "Sorry, there was an error processing your request. Please try again.";
    } catch (PDOException $e) {
        $errorMessage = "Database error. Please try again.";
    }
}

// ========== Newsletter Subscription ==========
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_subscribe'])) {
    $subEmail = $_POST['subscribe_email'] ?? '';

    if (!filter_var($subEmail, FILTER_VALIDATE_EMAIL)) {
        $subscribeMessage = "Please enter a valid email address.";
    } else {
        try {
            $host = '127.0.0.1';
            $port = '3306';
            $user = 'root';
            $pass = '';
            $dbName = 'qamartech';

            $pdo = new PDO("mysql:host=$host;port=$port", $user, $pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName`");
            $pdo->exec("USE `$dbName`");

            $pdo->exec("CREATE TABLE IF NOT EXISTS subscribers (
                id INT AUTO_INCREMENT PRIMARY KEY,
                email VARCHAR(255) NOT NULL UNIQUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");

            // Check if already subscribed
            $check = $pdo->prepare("SELECT id FROM subscribers WHERE email = ?");
            $check->execute([$subEmail]);

            if ($check->fetch()) {
                $subscribeMessage = "You're already subscribed!";
            } else {
                $stmt = $pdo->prepare("INSERT INTO subscribers (email) VALUES (?)");
                $stmt->execute([$subEmail]);
                $subscribeMessage = "Thank you for subscribing!";
            }
        } catch (PDOException $e) {
            $subscribeMessage = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QamarTech | AI-First Product Development Company</title>
    <meta name="description" content="We build intelligent, AI-first digital products. QamarTech is your long-term technology partner for enterprise solutions, MVP development, and custom AI agents.">
    
    <!-- Google Fonts: DM Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800&display=swap" rel="stylesheet">
    
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <link rel="icon" type="image/png" href="images/logo/favicon.png">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- ========== NAVIGATION ========== -->
    <nav class="navbar" id="navbar">
        <div class="nav-inner">
            <a href="#" class="brand">
                <img src="images/logo/qtech-logo.png" alt="QamarTech" class="brand-logo">
            </a>
            <div class="nav-links">
                <a href="#services">Services <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"></polyline></svg></a>
                <a href="#solutions">Solutions</a>
                <a href="#process">How We Work</a>
                <a href="#partnership">Partnership</a>
            </div>
            <div class="nav-actions">
                <a href="#contact" class="btn btn-nav-cta">Book a Call</a>
                <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-inner">
            <a href="#services">Services</a>
            <a href="#solutions">Solutions</a>
            <a href="#process">How We Work</a>
            <a href="#partnership">Partnership</a>
            <a href="#contact" class="btn btn-nav-cta" style="margin-top: 16px; width: 100%; text-align: center;">Book a Call</a>
        </div>
    </div>

    <!-- ========== HERO SECTION ========== -->
    <header class="hero-wrapper" id="home">
        <div class="hero-card">
            <div class="hero-split">
                <!-- Left: Dark content -->
                <div class="hero-left">
                    <div class="hero-breadcrumb animate-hero" data-delay="0">
                        <span>Home</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        <span>AI Product Development</span>
                    </div>
                    <div class="hero-content">
                        <div class="hero-badge animate-hero" data-delay="1">
                            <span class="badge-dot"></span>
                            TOP AI PRODUCT DEVELOPMENT COMPANY
                        </div>
                        <h1 class="hero-title animate-hero" data-delay="2">
                            Build <span class="text-highlight">Smarter Products</span> &
                            <span class="text-highlight">Scale Faster</span> with
                            AI-First Development
                        </h1>
                        <p class="hero-desc animate-hero" data-delay="3">
                            We architect intelligent digital products, custom AI agents, and automated
                            workflows that eliminate inefficiency, accelerate execution, and drive
                            measurable growth for your business.
                        </p>
                        <div class="hero-cta-group animate-hero" data-delay="4">
                            <a href="#contact" class="btn btn-hero-primary">
                                START YOUR PROJECT
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Right: Clean image -->
                <div class="hero-right">
                    <div class="hero-bg-image"></div>
                </div>
            </div>
            <!-- Trust Bar -->
            <div class="trust-bar animate-hero" data-delay="5">
                <div class="trust-bar-inner">
                    <div class="trust-item trust-item-avatars">
                        <div class="avatar-stack">
                            <img src="images/clients/tommylee.webp" alt="Tommy Lee" class="avatar" style="object-fit: cover;">
                            <img src="images/clients/gastu.webp" alt="Gastu" class="avatar" style="object-fit: cover;">
                            <img src="images/clients/swithzer.webp" alt="Swithzer" class="avatar" style="object-fit: cover;">
                            <img src="images/clients/ameera.webp" alt="Ameera" class="avatar" style="object-fit: cover;">
                        </div>
                        <div class="trust-text"><strong>85+</strong> happy clients</div>
                    </div>
                    <div class="trust-divider"></div>
                    <div class="trust-item">
                        <div class="trust-stars">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#CA8A04" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#CA8A04" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#CA8A04" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#CA8A04" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#CA8A04" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        </div>
                        <span class="trust-text"><strong>4.9/5</strong></span>
                    </div>
                    <div class="trust-divider"></div>
                    <div class="trust-item">
                        <div class="trust-text"><strong>120+</strong> projects delivered</div>
                    </div>
                    <div class="trust-divider"></div>
                    <div class="trust-item">
                        <div class="trust-text"><strong>50+</strong> AI solutions built</div>
                    </div>
                    <div class="trust-divider hide-mobile"></div>
                    <div class="trust-item hide-mobile">
                        <div class="trust-text"><strong>15K+</strong> dev hours saved</div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- ========== SECTION 2: LOGO CAROUSEL — "Powering Innovation Worldwide" ========== -->
    <section class="logos-section" id="logos">
        <div class="logos-card">
            <div class="logos-card-inner">
                <!-- Left: Title -->
                <div class="logos-header animate-on-scroll">
                    <span class="section-badge">AI-POWERED SOLUTIONS</span>
                    <h2 class="logos-title">Powering<br>Innovation<br><span class="text-highlight">Worldwide</span></h2>
                </div>
                <!-- Right: Logo Grid -->
                <div class="logos-grid animate-on-scroll">
                    <div class="logo-chip">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/><path d="M8 12l2 2 4-4"/></svg>
                        <span>OpenAI</span>
                    </div>
                    <div class="logo-chip">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 9h6v6H9z"/></svg>
                        <span>Google Cloud</span>
                    </div>
                    <div class="logo-chip">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 12c0 5.52-4.48 10-10 10S2 17.52 2 12 6.48 2 12 2"/><path d="M22 2L12 12"/><path d="M16 2h6v6"/></svg>
                        <span>AWS</span>
                    </div>
                    <div class="logo-chip">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2v20M2 12h20"/><circle cx="12" cy="12" r="4"/></svg>
                        <span>LangChain</span>
                    </div>
                    <div class="logo-chip">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                        <span>Vercel</span>
                    </div>
                    <div class="logo-chip">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                        <span>Anthropic</span>
                    </div>
                    <div class="logo-chip">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16v16H4z"/><path d="M4 12h16M12 4v16"/></svg>
                        <span>Flutter</span>
                    </div>
                    <div class="logo-chip">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="3"/><path d="M12 2a10 10 0 0 1 0 20 10 10 0 0 1 0-20"/><path d="M2 12h4M18 12h4"/></svg>
                        <span>React</span>
                    </div>
                    <div class="logo-chip">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2L2 7v10l10 5 10-5V7L12 2z"/></svg>
                        <span>PostgreSQL</span>
                    </div>
                    <div class="logo-chip">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 4H4v16h16V4z"/><path d="M12 8v8M8 12h8"/></svg>
                        <span>Pinecone</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== SECTION 3: CHALLENGES / PAIN POINTS ========== -->
    <section class="challenges-section" id="challenges">
        <div class="container">
            <div class="challenges-layout animate-on-scroll">
                <!-- Left: Problem Statement -->
                <div class="challenges-left">
                    <span class="section-badge section-badge-accent">AI DEVELOPMENT CHALLENGES</span>
                    <h2 class="challenges-title">
                        Why do so many <span class="text-highlight">AI projects</span> fail to deliver results?
                    </h2>
                    <p class="challenges-statement">
                        <strong>The problem isn't AI—it's the gap between what AI can do and what your business needs.</strong>
                    </p>
                    <p class="challenges-sub">
                        Strategy without execution is waste. You need both, from one team.
                    </p>
                </div>
                <!-- Right: Pain Point Cards -->
                <div class="challenges-right">
                    <div class="pain-card animate-on-scroll">
                        <div class="pain-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </div>
                        <div class="pain-content">
                            <h4>No clear AI strategy</h4>
                            <p>Tools bought on hype, with no plan for where they actually fit.</p>
                        </div>
                    </div>
                    <div class="pain-card animate-on-scroll">
                        <div class="pain-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </div>
                        <div class="pain-content">
                            <h4>Failed tool integrations</h4>
                            <p>Systems that never quite talk, so data still moves by hand.</p>
                        </div>
                    </div>
                    <div class="pain-card animate-on-scroll">
                        <div class="pain-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </div>
                        <div class="pain-content">
                            <h4>Stalled pilots</h4>
                            <p>Promising demos that quietly never reach production.</p>
                        </div>
                    </div>
                    <div class="pain-card animate-on-scroll">
                        <div class="pain-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </div>
                        <div class="pain-content">
                            <h4>Wasted development budgets</h4>
                            <p>Spend going out the door with nothing measurable to show.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <!-- ========== SECTION 4: SERVICES (Bento Grid) ========== -->
    <section class="section" id="services">
        <div class="container animate-on-scroll">
            <div class="section-header-centered">
                <span class="section-badge">WHAT WE DO</span>
                <h2 class="section-title">End-to-End AI & Development Capabilities</h2>
                <p class="section-desc max-w-xl mx-auto">From conceptualization to deployment, we provide a complete suite of services designed to transform your operations and engage your customers.</p>
            </div>

            <div class="bento-grid">
                <!-- Card 1: AI Product Development -->
                <div class="bento-card col-span-2 primary-gradient">
                    <div class="bento-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a4 4 0 0 1 4 4v2a4 4 0 0 1-8 0V6a4 4 0 0 1 4-4z"/><path d="M16 14v2a4 4 0 0 1-8 0v-2"/><circle cx="12" cy="20" r="2"/><path d="M12 18v-2"/></svg>
                    </div>
                    <h3>AI Product Development</h3>
                    <p>We architect custom AI agents, intelligent chatbots, and automated workflows that act as a force multiplier for your internal teams and enhance customer experiences.</p>
                </div>
                
                <!-- Card 2: MVP Acceleration -->
                <div class="bento-card">
                    <div class="bento-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"></path></svg>
                    </div>
                    <h3>MVP Acceleration</h3>
                    <p>Validate your startup idea rapidly with a production-ready Minimum Viable Product engineered for scale.</p>
                </div>

                <!-- Card 3: Business Portals & Apps -->
                <div class="bento-card">
                    <div class="bento-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
                    </div>
                    <h3>Business Portals & Apps</h3>
                    <p>Robust customer portals, admin dashboards, CRM/ERP solutions, and cross-platform Flutter applications.</p>
                </div>

                <!-- Card 4: Modernization -->
                <div class="bento-card col-span-2">
                    <div class="bento-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                    </div>
                    <h3>Product Modernization & Integration</h3>
                    <p>We breathe new life into legacy systems by improving architecture, fixing critical performance issues, and seamlessly integrating powerful AI capabilities like intelligent document processing and AI-driven search.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== SECTION 5: SOLUTIONS / HOW WE BUILD ========== -->
    <section class="section bg-slate" id="solutions">
        <div class="container animate-on-scroll">
            <div class="dual-layout">
                <div class="dual-text">
                    <span class="section-badge" style="color: var(--accent); background: rgba(202, 138, 4, 0.08); border-color: rgba(202, 138, 4, 0.2);">OUR APPROACH</span>
                    <h2 class="section-title">We build solutions, not just software.</h2>
                    <p class="section-desc">
                        Unlike traditional agencies focused merely on tech stacks, we focus on your business objectives. Whether you need to validate an idea quickly or modernize a legacy enterprise system, our AI-first approach ensures you stay ahead of the curve.
                    </p>
                    <ul class="value-props">
                        <li>
                            <div class="vp-check">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </div>
                            <span>Rapid MVP development for faster market validation.</span>
                        </li>
                        <li>
                            <div class="vp-check">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </div>
                            <span>Complete end-to-end product engineering.</span>
                        </li>
                        <li>
                            <div class="vp-check">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </div>
                            <span>Seamless AI integrations that drive automation.</span>
                        </li>
                        <li>
                            <div class="vp-check">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </div>
                            <span>A dedicated, long-term technical partnership.</span>
                        </li>
                    </ul>
                    <a href="#contact" class="btn btn-hero-primary" style="margin-top: 32px;">
                        Book a Discovery Call
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                </div>
                <div class="dual-visual">
                    <div class="solutions-image-wrapper">
                        <img src="images/AI-Automation-Agency-Landing-page-scaled.png" alt="AI Automation Agency - QamarTech Solutions" class="solutions-hero-img" loading="lazy">
                        <div class="solutions-floating-stat stat-1">
                            <strong>+34%</strong>
                            <span>Efficiency Gain</span>
                        </div>
                        <div class="solutions-floating-stat stat-2">
                            <strong>99.9%</strong>
                            <span>Uptime SLA</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== SECTION 6: PROCESS ========== -->
    <section class="section" id="process">
        <div class="container animate-on-scroll">
            <div class="section-header-centered">
                <span class="section-badge">HOW WE WORK</span>
                <h2 class="section-title">From Vision to Production in 4 Steps</h2>
                <p class="section-desc max-w-xl mx-auto">Our battle-tested process ensures every project moves from concept to launch with clarity, speed, and zero guesswork.</p>
            </div>
            <div class="process-grid">
                <div class="process-step">
                    <div class="process-number">01</div>
                    <h3>Discovery & Strategy</h3>
                    <p>We deep-dive into your business, map pain points, and define a clear AI strategy aligned with measurable outcomes.</p>
                </div>
                <div class="process-step">
                    <div class="process-number">02</div>
                    <h3>Architecture & Design</h3>
                    <p>Our team designs the system architecture, UI/UX flows, and selects the optimal technology stack for your needs.</p>
                </div>
                <div class="process-step">
                    <div class="process-number">03</div>
                    <h3>Agile Development</h3>
                    <p>We build in 2-week sprints with continuous demos, ensuring you see progress and can steer direction at every stage.</p>
                </div>
                <div class="process-step">
                    <div class="process-number">04</div>
                    <h3>Launch & Scale</h3>
                    <p>We deploy to production, monitor performance, and provide ongoing support to ensure your product scales smoothly.</p>
                </div>
            </div>
        </div>
    </section>

    

    <!-- ========== SECTION 8: TESTIMONIALS ========== -->
    <section class="section bg-slate" id="testimonials">
        <div class="container animate-on-scroll">
            <div class="section-header-centered">
                <span class="section-badge" style="color: var(--accent); background: rgba(202, 138, 4, 0.08); border-color: rgba(202, 138, 4, 0.2);">CLIENT STORIES</span>
                <h2 class="section-title">What Our Clients Say</h2>
                <p class="section-desc max-w-xl mx-auto">Real feedback from businesses we've helped transform through AI-first development.</p>
            </div>

            <div class="testimonial-slider-wrapper" style="max-width: 900px; margin: 0 auto; position: relative;">
                <div class="swiper testimonial-swiper">
                    <div class="swiper-wrapper">
                        <!-- Slide 1 -->
                        <div class="swiper-slide">
                            <div class="premium-testimonial-card">
                                <div class="testimonial-content">
                                    <blockquote>"QamarTech transformed our manual operations into a fully automated AI pipeline. What used to take our team 40 hours per week now runs in minutes."</blockquote>
                                </div>
                                <div class="testimonial-footer">
                                    <div class="testimonial-meta">
                                        <h4 class="testimonial-name">Sarah Mitchell</h4>
                                        <p class="testimonial-role">CEO at DataFlow Analytics</p>
                                        <div class="testimonial-badges">
                                            <span class="t-badge">AI Automation</span>
                                            <span class="t-badge">Data Pipeline</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Slide 2 -->
                        <div class="swiper-slide">
                            <div class="premium-testimonial-card">
                                <div class="testimonial-content">
                                    <blockquote>"They didn't just build an app—they understood our business model and designed an AI-first solution that genuinely moved the needle on revenue."</blockquote>
                                </div>
                                <div class="testimonial-footer">
                                    <div class="testimonial-meta">
                                        <h4 class="testimonial-name">Marcus Chen</h4>
                                        <p class="testimonial-role">CTO at InsurQuote Pro</p>
                                        <div class="testimonial-badges">
                                            <span class="t-badge">Custom Web Development</span>
                                            <span class="t-badge">Revenue Growth</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Slide 3 -->
                        <div class="swiper-slide">
                            <div class="premium-testimonial-card">
                                <div class="testimonial-content">
                                    <blockquote>"Working with QamarTech felt like having a senior CTO on our team. Their AI expertise and honest communication made all the difference."</blockquote>
                                </div>
                                <div class="testimonial-footer">
                                    <div class="testimonial-meta">
                                        <h4 class="testimonial-name">Amira Khalid</h4>
                                        <p class="testimonial-role">Founder at EduLearn AI</p>
                                        <div class="testimonial-badges">
                                            <span class="t-badge">Technical Consulting</span>
                                            <span class="t-badge">AI Strategy</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="swiper-pagination"></div>
                </div>
                
                <!-- Navigation -->
                <div class="swiper-navigation-wrapper">
                    <button class="swiper-btn-prev" aria-label="Previous Testimonial">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </button>
                    <button class="swiper-btn-next" aria-label="Next Testimonial">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== SECTION 9: PARTNERSHIP / PRICING ========== -->
    <section class="section" id="partnership">
        <div class="container animate-on-scroll">
            <!-- Section Header -->
            <div class="section-header-centered">
                <span class="section-badge" style="color: var(--accent); background: rgba(202, 138, 4, 0.08); border-color: rgba(202, 138, 4, 0.2);">INVESTMENT</span>
                <h2 class="section-title">Honest Pricing. Real Results.</h2>
                <p class="section-desc max-w-xl mx-auto">We don't believe in bloated quotes. Every engagement is scoped to deliver maximum value at a price that makes sense for your business.</p>
            </div>

            <!-- Value Grid -->
            <div class="pricing-value-grid">
                <!-- Card 1: How We Price -->
                <div class="pricing-value-card pv-dark">
                    <div class="pv-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                    </div>
                    <h3>Transparent, Scope-Based Pricing</h3>
                    <p>No hidden fees, no surprise invoices. We define the scope together, agree on a fixed price, and deliver exactly what's promised — on time.</p>
                    <ul class="pv-list">
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#84CC16" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Fixed-price projects from <strong>$500</strong>
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#84CC16" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Hourly consulting at <strong>$15–25/hr</strong>
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#84CC16" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Milestone-based payments
                        </li>
                    </ul>
                </div>

                <!-- Card 2: What You Get -->
                <div class="pricing-value-card">
                    <div class="pv-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                    </div>
                    <h3>What's Included — Always</h3>
                    <p>Every project comes with essentials baked in, so you never have to worry about the basics.</p>
                    <ul class="pv-list">
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#84CC16" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Free 30-min discovery call
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#84CC16" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Detailed scope & proposal document
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#84CC16" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Weekly progress updates
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#84CC16" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Post-launch support & bug fixes
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#84CC16" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Full source code ownership
                        </li>
                    </ul>
                </div>

                <!-- Card 3: Our Guarantee -->
                <div class="pricing-value-card">
                    <div class="pv-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    </div>
                    <h3>Our Guarantee</h3>
                    <p>If we fail to deliver the agreed results due to our own shortcomings, we'll make it right — up to and including a full refund.</p>
                    <ul class="pv-list">
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#84CC16" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Absolute transparency
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#84CC16" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Honest, realistic timelines
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#84CC16" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Results-backed delivery
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom CTA -->
            <div class="pricing-bottom-cta">
                <p>Every project is unique. Let's discuss your scope and find the right approach.</p>
                <a href="#contact" class="btn btn-hero-primary">
                    Get a Free Quote
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- ========== SECTION 10: FAQ ========== -->
    <section class="section bg-slate" id="faq">
        <div class="container animate-on-scroll">
            <div class="section-header-centered">
                <span class="section-badge">FAQ</span>
                <h2 class="section-title">Frequently Asked Questions</h2>
                <p class="section-desc max-w-xl mx-auto">Everything you need to know about working with QamarTech.</p>
            </div>
            <div class="faq-grid">
                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>What types of projects does QamarTech handle?</span>
                        <svg class="faq-chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </button>
                    <div class="faq-answer">
                        <p>We handle a wide range of projects including AI product development, custom chatbots and agents, MVP builds, enterprise portals, CRM/ERP systems, mobile apps (Flutter), and legacy system modernization.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>How long does a typical project take?</span>
                        <svg class="faq-chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </button>
                    <div class="faq-answer">
                        <p>Timeline depends on scope. A simple MVP can be ready in 4-6 weeks. A more complex enterprise solution typically takes 3-6 months. We always provide honest, transparent timelines upfront.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>Do you offer ongoing support after launch?</span>
                        <svg class="faq-chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </button>
                    <div class="faq-answer">
                        <p>Absolutely. We offer dedicated ongoing support, monitoring, and iterative improvements. Most of our clients stay with us as long-term technology partners rather than one-off project vendors.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>What makes QamarTech different from other agencies?</span>
                        <svg class="faq-chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </button>
                    <div class="faq-answer">
                        <p>We're AI-first, not AI-added. Every solution we build has intelligence baked in from day one. We also offer a results guarantee—if we fail to deliver due to our own shortcomings, we make it right.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>Can you work with our existing tech stack?</span>
                        <svg class="faq-chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </button>
                    <div class="faq-answer">
                        <p>Yes. We're technology-agnostic and experienced with Python, React, Laravel, Flutter, PostgreSQL, MongoDB, AWS, and more. We'll work with whatever stack makes the most sense for your goals.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>How do we get started?</span>
                        <svg class="faq-chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </button>
                    <div class="faq-answer">
                        <p>Simply click "Book a Call" or reach out via email. We'll schedule a free discovery session where we learn about your project, discuss feasibility, and provide a clear proposal—no commitment required.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== SECTION 11: FINAL CTA & CONTACT FORM ========== -->
    <section class="section cta-section" id="contact" style="background: var(--bg-main); padding-top: 100px; padding-bottom: 100px;">
        <div class="container animate-on-scroll">
            
            <div class="contact-card-wrapper">
                <!-- Left Side: Info & Features -->
                <div class="contact-left">
                    <div class="contact-bg-icon">
                        <svg width="240" height="240" viewBox="0 0 24 24" fill="none" stroke="#84CC16" stroke-width="0.8" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.15;">
                            <rect x="5" y="2" width="14" height="20" rx="7" ry="7"></rect>
                            <line x1="12" y1="6" x2="12" y2="10"></line>
                        </svg>
                    </div>
                    
                    <span class="contact-subtitle">BOOK YOUR FREE CONSULTATION</span>
                    <h2 class="contact-title">Get In Touch</h2>
                    <p class="contact-desc">Tell us where you are stuck and pick a time that works. 30 minutes, no pitch. We will recommend the right audit for your scope.</p>
                    
                    <ul class="contact-features">
                        <li>
                            <svg viewBox="0 0 24 24" class="check-icon"><circle cx="12" cy="12" r="12" fill="#84CC16"/><path d="M10 15.5l-3.5-3.5 1.41-1.41L10 12.67l5.59-5.59L17 8.5z" fill="white"/></svg>
                            Free 30-minute consultation
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" class="check-icon"><circle cx="12" cy="12" r="12" fill="#84CC16"/><path d="M10 15.5l-3.5-3.5 1.41-1.41L10 12.67l5.59-5.59L17 8.5z" fill="white"/></svg>
                            No pitch, no obligation
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" class="check-icon"><circle cx="12" cy="12" r="12" fill="#84CC16"/><path d="M10 15.5l-3.5-3.5 1.41-1.41L10 12.67l5.59-5.59L17 8.5z" fill="white"/></svg>
                            A tailored audit recommendation for your scope
                        </li>
                    </ul>
                </div>

                <!-- Right Side: Form -->
                <div class="contact-right">
                    <div class="contact-progress">
                        <div class="progress-bar"></div>
                    </div>
                    
                    <?php if (!empty($successMessage)): ?>
                        <div style="background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 20px; border-radius: 8px; margin-bottom: 24px; text-align: center; border: 1px solid rgba(16, 185, 129, 0.2);">
                            <strong><?php echo $successMessage; ?></strong>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($errorMessage)): ?>
                        <div style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 20px; border-radius: 8px; margin-bottom: 24px; text-align: center; border: 1px solid rgba(239, 68, 68, 0.2);">
                            <strong><?php echo $errorMessage; ?></strong>
                        </div>
                    <?php endif; ?>
                    
                    <form action="#contact" method="POST" class="contact-form">
                        
                        <div class="form-group">
                            <label>Your name</label>
                            <input type="text" name="full_name" required placeholder="Full name" class="form-input">
                        </div>
                        
                        <div class="form-group">
                            <label>Your email</label>
                            <input type="email" name="email" required placeholder="name@company.com" class="form-input">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Company <span class="opt-label">(optional)</span></label>
                                <input type="text" name="company" placeholder="Company Name" class="form-input">
                            </div>
                            <div class="form-group">
                                <label>WhatsApp <span class="opt-label">(optional)</span></label>
                                <input type="text" name="whatsapp" placeholder="+1 234 567 890" class="form-input">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>What we can do for you?</label>
                            <textarea name="build_idea" required rows="3" placeholder="Tell us about your needs." class="form-input"></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Budget Range</label>
                                <select name="budget" required class="form-input form-select">
                                    <option value="" disabled selected>Select an option</option>
                                    <option value="<$1k">&lt;$1k</option>
                                    <option value="$1k–5k">$1k–5k</option>
                                    <option value="$5k–10k">$5k–10k</option>
                                    <option value="$10k+">$10k+</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Timeline</label>
                                <select name="timeline" required class="form-input form-select">
                                    <option value="" disabled selected>Select an option</option>
                                    <option value="ASAP">ASAP</option>
                                    <option value="1-3 months">1-3 months</option>
                                    <option value="3-6 months">3-6 months</option>
                                    <option value="Flexible">Flexible</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-submit-row">
                            <button type="submit" name="submit_contact" class="btn contact-submit-btn">
                                CONTINUE
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Floating CTA Bar (Fixed Bottom) -->
    <div class="floating-cta-bar" id="floatingCta">
        <div class="floating-cta-inner">
            <div class="floating-cta-left">
                <div class="floating-cta-badge">
                    Clutch
                    <div style="font-size: 0.65rem; font-weight: normal; margin-top: 2px;">
                        4.9 ★★★★★<br>Reviews 13
                    </div>
                </div>
                <img src="images/clients/tommylee.webp" alt="Client Avatar" class="cta-avatar">
                <div class="floating-cta-text">
                    <strong>Ready to Automate Smarter?</strong>
                    <span>Automate workflows to save time and improve business performance</span>
                </div>
            </div>
            <a href="#contact" class="btn cta-white-btn">
                AUTOMATE MY BUSINESS
            </a>
        </div>
    </div>

    <!-- ========== MODALS ========== -->
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal" id="privacyModal">
            <div class="modal-header">
                <h3>Privacy Policy</h3>
                <button class="modal-close" aria-label="Close">&times;</button>
            </div>
            <div class="modal-body">
                <p><strong>Last updated:</strong> June 2026</p>
                <h4>1. Information We Collect</h4>
                <p>We collect information you provide directly, such as your name, email address, company name, and project details when you fill out our contact form. We also collect anonymous usage data through standard web analytics.</p>
                <h4>2. How We Use Your Information</h4>
                <p>We use your information to respond to inquiries, provide our services, improve our website, and send occasional updates if you have opted in. We do not sell your personal data to third parties.</p>
                <h4>3. Data Security</h4>
                <p>We implement industry-standard security measures to protect your data. However, no method of transmission over the Internet is 100% secure.</p>
                <h4>4. Third-Party Services</h4>
                <p>We may use third-party tools (e.g., Google Analytics, email services) that process data under their own privacy policies.</p>
                <h4>5. Contact</h4>
                <p>For questions about this policy, contact us at <a href="mailto:qamardeveloper1@gmail.com">qamardeveloper1@gmail.com</a>.</p>
            </div>
        </div>
        <div class="modal" id="termsModal">
            <div class="modal-header">
                <h3>Terms of Service</h3>
                <button class="modal-close" aria-label="Close">&times;</button>
            </div>
            <div class="modal-body">
                <p><strong>Last updated:</strong> June 2026</p>
                <h4>1. Scope of Services</h4>
                <p>QamarTech provides AI-first product development, consulting, and related services as agreed upon in a project-specific scope document.</p>
                <h4>2. Intellectual Property</h4>
                <p>Upon full payment, you retain full ownership of all custom code, designs, and deliverables created specifically for your project. QamarTech retains the right to use generalized methodologies and pre-existing tools.</p>
                <h4>3. Payment Terms</h4>
                <p>Payment terms are defined per project. Typical terms include milestone-based payments or fixed-price schedules as outlined in the project proposal.</p>
                <h4>4. Confidentiality</h4>
                <p>Both parties agree to keep confidential information private and not disclose it to third parties without consent.</p>
                <h4>5. Limitation of Liability</h4>
                <p>QamarTech's liability is limited to the amount paid for the specific project giving rise to the claim. We are not liable for indirect or consequential damages.</p>
                <h4>6. Contact</h4>
                <p>For questions about these terms, contact us at <a href="mailto:qamardeveloper1@gmail.com">qamardeveloper1@gmail.com</a>.</p>
            </div>
        </div>
    </div>

    <!-- ========== FOOTER ========== -->
    <footer class="footer">
        <div class="container">
            <div class="footer-top">
                <div class="footer-brand-col">
                    <a href="#" class="brand text-white">
                        <img src="images/logo/qtech-white-logo.png" alt="QamarTech" class="brand-logo-footer">
                    </a>
                    <p class="footer-tagline">AI-driven product engineering for forward-thinking companies.</p>
                </div>
                <div class="footer-subscribe" id="footer-subscribe">
                    <h4>Stay Updated</h4>
                    <p>Get the latest on AI product development and industry insights.</p>
                    <?php if (!empty($subscribeMessage)): ?>
                        <div class="subscribe-message"><?php echo $subscribeMessage; ?></div>
                    <?php endif; ?>
                    <form class="subscribe-form" action="#footer-subscribe" method="POST">
                        <input type="email" name="subscribe_email" placeholder="Your email address" required class="subscribe-input">
                        <button type="submit" name="submit_subscribe" class="subscribe-btn">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="copyright">&copy; 2026 QamarTech. All rights reserved.</p>
                <div class="footer-bottom-links">
                    <a href="#" class="modal-trigger" data-modal="privacy">Privacy Policy</a>
                    <a href="#" class="modal-trigger" data-modal="terms">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
