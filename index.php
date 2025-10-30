<?php
// Database configuration
$host = 'localhost';
$dbname = 'dbbbgxe6arzpgs';
$username = 'ukrfhh29eellf';
$password = 'jua2ursxz7gb';
 
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
 
// Handle form submission
$message_sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_form'])) {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);
 
    // Insert into database
    $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$name, $email, $subject, $message]);
 
    $message_sent = true;
}
 
// Determine current page
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rehan School - AI-Enabled Educational Platform</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --accent: #4cc9f0;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #4ade80;
            --warning: #facc15;
            --danger: #f87171;
            --gray: #6c757d;
            --light-gray: #e9ecef;
        }
 
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
 
        body {
            background-color: #f5f7ff;
            color: var(--dark);
            line-height: 1.6;
        }
 
        /* Header Styles */
        header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 1rem 5%;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
 
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }
 
        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
        }
 
        .logo i {
            margin-right: 10px;
            color: var(--accent);
        }
 
        nav ul {
            display: flex;
            list-style: none;
        }
 
        nav ul li {
            margin-left: 1.5rem;
        }
 
        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 0;
            position: relative;
            transition: all 0.3s ease;
        }
 
        nav ul li a:hover {
            color: var(--accent);
        }
 
        nav ul li a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--accent);
            transition: width 0.3s ease;
        }
 
        nav ul li a:hover::after {
            width: 100%;
        }
 
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }
 
        /* Main Content */
        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 5%;
        }
 
        .page-title {
            text-align: center;
            margin-bottom: 2rem;
            color: var(--secondary);
            font-size: 2.5rem;
            position: relative;
        }
 
        .page-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: var(--accent);
            margin: 0.5rem auto;
            border-radius: 2px;
        }
 
        /* Homepage Styles */
        .hero {
            background: linear-gradient(rgba(67, 97, 238, 0.9), rgba(63, 55, 201, 0.9)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 4rem 2rem;
            text-align: center;
            border-radius: 15px;
            margin-bottom: 3rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
 
        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
 
        .hero p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto 2rem;
        }
 
        .btn {
            display: inline-block;
            background: var(--accent);
            color: var(--dark);
            padding: 0.8rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid var(--accent);
        }
 
        .btn:hover {
            background: transparent;
            color: var(--accent);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
 
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
 
        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            text-align: center;
            transition: transform 0.3s ease;
        }
 
        .feature-card:hover {
            transform: translateY(-10px);
        }
 
        .feature-icon {
            width: 80px;
            height: 80px;
            background: rgba(67, 97, 238, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: var(--primary);
            font-size: 2rem;
        }
 
        .feature-card h3 {
            margin-bottom: 1rem;
            color: var(--secondary);
        }
 
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 3rem 0;
            text-align: center;
        }
 
        .stat-item {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
 
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
 
        .testimonials {
            background: white;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin: 3rem 0;
        }
 
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
 
        .testimonial {
            padding: 1.5rem;
            border-left: 4px solid var(--accent);
            background: var(--light);
            border-radius: 0 10px 10px 0;
        }
 
        .testimonial p {
            font-style: italic;
            margin-bottom: 1rem;
        }
 
        .testimonial-author {
            display: flex;
            align-items: center;
        }
 
        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--light-gray);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            color: var(--primary);
            font-weight: bold;
        }
 
        .articles {
            margin: 3rem 0;
        }
 
        .article-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
 
        .article-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
 
        .article-img {
            height: 200px;
            background: linear-gradient(45deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }
 
        .article-content {
            padding: 1.5rem;
        }
 
        .article-content h3 {
            margin-bottom: 0.5rem;
            color: var(--secondary);
        }
 
        .article-meta {
            display: flex;
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
 
        /* Curriculum Page */
        .curriculum-overview {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
        }
 
        .curriculum-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
 
        .curriculum-feature {
            text-align: center;
            padding: 1.5rem;
            background: var(--light);
            border-radius: 10px;
        }
 
        /* Facilitators Page */
        .facilitators-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }
 
        .facilitator-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            text-align: center;
        }
 
        .facilitator-img {
            height: 250px;
            background: linear-gradient(45deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
        }
 
        .facilitator-info {
            padding: 1.5rem;
        }
 
        .facilitator-info h3 {
            margin-bottom: 0.5rem;
            color: var(--secondary);
        }
 
        .facilitator-role {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 1rem;
        }
 
        .social-links {
            display: flex;
            justify-content: center;
            gap: 1rem;
        }
 
        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--light-gray);
            color: var(--dark);
            transition: all 0.3s ease;
        }
 
        .social-links a:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
        }
 
        /* Contact Page */
        .contact-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 3rem;
        }
 
        .contact-info {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
 
        .contact-info h3 {
            margin-bottom: 1.5rem;
            color: var(--secondary);
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--light-gray);
        }
 
        .contact-detail {
            display: flex;
            margin-bottom: 1.5rem;
        }
 
        .contact-icon {
            width: 50px;
            height: 50px;
            background: rgba(67, 97, 238, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            color: var(--primary);
            font-size: 1.2rem;
        }
 
        .contact-form {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
 
        .form-group {
            margin-bottom: 1.5rem;
        }
 
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
 
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            font-size: 1rem;
        }
 
        .form-group textarea {
            height: 150px;
            resize: vertical;
        }
 
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            text-align: center;
        }
 
        .alert-success {
            background: rgba(74, 222, 128, 0.2);
            color: #166534;
            border: 1px solid #4ade80;
        }
 
        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 3rem 5% 2rem;
            margin-top: 4rem;
        }
 
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }
 
        .footer-section h3 {
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }
 
        .footer-section h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--accent);
        }
 
        .footer-links {
            list-style: none;
        }
 
        .footer-links li {
            margin-bottom: 0.8rem;
        }
 
        .footer-links a {
            color: #adb5bd;
            text-decoration: none;
            transition: color 0.3s ease;
        }
 
        .footer-links a:hover {
            color: var(--accent);
        }
 
        .copyright {
            text-align: center;
            padding-top: 2rem;
            margin-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: #adb5bd;
        }
 
        /* Responsive Design */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                text-align: center;
            }
 
            nav ul {
                margin-top: 1rem;
                justify-content: center;
            }
 
            .mobile-menu-btn {
                display: block;
                position: absolute;
                top: 1rem;
                right: 1rem;
            }
 
            nav ul {
                display: none;
                width: 100%;
                flex-direction: column;
                margin-top: 1rem;
            }
 
            nav ul.show {
                display: flex;
            }
 
            nav ul li {
                margin: 0.5rem 0;
            }
 
            .hero h1 {
                font-size: 2.2rem;
            }
 
            .page-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-container">
            <div class="logo">
                <i class="fas fa-graduation-cap"></i>
                Rehan School
            </div>
            <button class="mobile-menu-btn" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            <nav>
                <ul id="navMenu">
                    <li><a href="?page=home" class="<?php echo $page === 'home' ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="?page=curriculum" class="<?php echo $page === 'curriculum' ? 'active' : ''; ?>">Curriculum</a></li>
                    <li><a href="?page=facilitators" class="<?php echo $page === 'facilitators' ? 'active' : ''; ?>">Facilitators</a></li>
                    <li><a href="?page=contact" class="<?php echo $page === 'contact' ? 'active' : ''; ?>">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>
 
    <!-- Main Content -->
    <main>
        <?php if ($page === 'home'): ?>
            <!-- Hero Section -->
            <section class="hero">
                <h1>Empowering Future Innovators</h1>
                <p>Rehan School is an AI-enabled educational platform focused on innovative curriculum and entrepreneurial skills to prepare students for the challenges of tomorrow.</p>
                <a href="?page=curriculum" class="btn">Explore Our Curriculum</a>
            </section>
 
            <!-- Unique Features -->
            <section class="features">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-robot"></i>
                    </div>
                    <h3>AI-Enabled Education</h3>
                    <p>Our curriculum integrates cutting-edge AI tools to personalize learning experiences and develop critical thinking skills.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Holistic Development</h3>
                    <p>We focus on the complete development of students - intellectual, emotional, social, and physical.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3>Entrepreneurial Focus</h3>
                    <p>Students learn to identify opportunities, solve problems, and create value through our entrepreneurship program.</p>
                </div>
            </section>
 
            <!-- Statistics -->
            <section class="stats">
                <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Team Members</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">1000+</div>
                    <div class="stat-label">Students</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">5</div>
                    <div class="stat-label">Campuses</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Success Rate</div>
                </div>
            </section>
 
            <!-- Testimonials -->
            <section class="testimonials">
                <h2 class="page-title">What They Say</h2>
                <div class="testimonial-grid">
                    <div class="testimonial">
                        <p>"Rehan School transformed my approach to learning. The AI tools helped me understand complex concepts in a way that traditional education never could."</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">AS</div>
                            <div>
                                <strong>Aisha S.</strong>
                                <div>Student, Class of 2023</div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial">
                        <p>"The entrepreneurial focus at Rehan School gave my child the confidence to start their own small business while still in school."</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">RK</div>
                            <div>
                                <strong>Rahul K.</strong>
                                <div>Parent</div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial">
                        <p>"As an educator, I've never seen a curriculum that so effectively blends technology with human-centered learning."</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">DP</div>
                            <div>
                                <strong>Dr. Priya M.</strong>
                                <div>Educational Consultant</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
 
            <!-- Latest Articles -->
            <section class="articles">
                <h2 class="page-title">Latest News</h2>
                <div class="article-grid">
                    <div class="article-card">
                        <div class="article-img">
                            <i class="fas fa-award"></i>
                        </div>
                        <div class="article-content">
                            <h3>Rehan School Wins National Innovation Award</h3>
                            <div class="article-meta">
                                <span><i class="far fa-calendar"></i> May 15, 2023</span>
                            </div>
                            <p>Our AI-powered learning platform received recognition for its innovative approach to education.</p>
                        </div>
                    </div>
                    <div class="article-card">
                        <div class="article-img">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="article-content">
                            <h3>New Campus Opening in Bangalore</h3>
                            <div class="article-meta">
                                <span><i class="far fa-calendar"></i> June 3, 2023</span>
                            </div>
                            <p>We're expanding our reach with a new state-of-the-art campus in Bangalore.</p>
                        </div>
                    </div>
                    <div class="article-card">
                        <div class="article-img">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <div class="article-content">
                            <h3>Student Startup Secures $500K Funding</h3>
                            <div class="article-meta">
                                <span><i class="far fa-calendar"></i> July 10, 2023</span>
                            </div>
                            <p>Two Rehan School students developed an AI solution for sustainable agriculture.</p>
                        </div>
                    </div>
                </div>
            </section>
 
        <?php elseif ($page === 'curriculum'): ?>
            <h2 class="page-title">Innovative Curriculum</h2>
 
            <div class="curriculum-overview">
                <h3>Our Educational Approach</h3>
                <p>At Rehan School, we believe education should prepare students not just for exams, but for life. Our curriculum is designed to integrate cutting-edge technology with essential soft skills training, creating well-rounded individuals ready to tackle real-world challenges.</p>
 
                <div class="curriculum-features">
                    <div class="curriculum-feature">
                        <i class="fas fa-laptop-code fa-2x" style="color: var(--primary); margin-bottom: 1rem;"></i>
                        <h4>AI & Technology Integration</h4>
                        <p>Students learn to leverage AI tools for research, problem-solving, and creative projects.</p>
                    </div>
                    <div class="curriculum-feature">
                        <i class="fas fa-comments fa-2x" style="color: var(--primary); margin-bottom: 1rem;"></i>
                        <h4>Communication Skills</h4>
                        <p>Emphasis on effective communication through debates, presentations, and collaborative projects.</p>
                    </div>
                    <div class="curriculum-feature">
                        <i class="fas fa-lightbulb fa-2x" style="color: var(--primary); margin-bottom: 1rem;"></i>
                        <h4>Critical Thinking</h4>
                        <p>Developing analytical skills to evaluate information and make sound decisions.</p>
                    </div>
                    <div class="curriculum-feature">
                        <i class="fas fa-handshake fa-2x" style="color: var(--primary); margin-bottom: 1rem;"></i>
                        <h4>Entrepreneurship</h4>
                        <p>Practical business skills including ideation, market research, and financial literacy.</p>
                    </div>
                </div>
            </div>
 
            <div class="curriculum-overview">
                <h3>Curriculum Structure</h3>
                <p>Our curriculum is divided into core academic subjects enhanced with our signature programs:</p>
                <ul style="margin-top: 1rem; padding-left: 1.5rem;">
                    <li style="margin-bottom: 0.8rem;"><strong>AI Literacy Program:</strong> Understanding and applying AI concepts across disciplines</li>
                    <li style="margin-bottom: 0.8rem;"><strong>Entrepreneurial Lab:</strong> Real-world business challenges and startup incubation</li>
                    <li style="margin-bottom: 0.8rem;"><strong>Holistic Development Modules:</strong> Emotional intelligence, leadership, and wellness</li>
                    <li style="margin-bottom: 0.8rem;"><strong>Global Citizenship:</strong> Cross-cultural understanding and sustainable development</li>
                </ul>
            </div>
 
        <?php elseif ($page === 'facilitators'): ?>
            <h2 class="page-title">Our Facilitators</h2>
 
            <div class="facilitators-grid">
                <div class="facilitator-card">
                    <div class="facilitator-img">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="facilitator-info">
                        <h3>Dr. Rehan Ahmed</h3>
                        <div class="facilitator-role">Founder & Principal</div>
                        <p>PhD in Educational Technology with 15+ years of experience in innovative teaching methodologies.</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
 
                <div class="facilitator-card">
                    <div class="facilitator-img">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="facilitator-info">
                        <h3>Prof. Sarah Johnson</h3>
                        <div class="facilitator-role">AI Curriculum Director</div>
                        <p>Former Google AI researcher specializing in educational applications of machine learning.</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                </div>
 
                <div class="facilitator-card">
                    <div class="facilitator-img">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="facilitator-info">
                        <h3>Mr. Rajiv Mehta</h3>
                        <div class="facilitator-role">Entrepreneurship Mentor</div>
                        <p>Serial entrepreneur who has founded 3 successful startups in the edtech space.</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
 
                <div class="facilitator-card">
                    <div class="facilitator-img">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="facilitator-info">
                        <h3>Ms. Aisha Khan</h3>
                        <div class="facilitator-role">Holistic Development Lead</div>
                        <p>Expert in emotional intelligence and mindfulness practices for adolescents.</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>
 
        <?php elseif ($page === 'contact'): ?>
            <h2 class="page-title">Contact Us</h2>
 
            <?php if ($message_sent): ?>
                <div class="alert alert-success">
                    Thank you for your message! We'll get back to you soon.
                </div>
            <?php endif; ?>
 
            <div class="contact-container">
                <div class="contact-info">
                    <h3>Get In Touch</h3>
 
                    <div class="contact-detail">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <strong>Address</strong><br>
                            123 Innovation Avenue<br>
                            Tech Park, Bangalore 560001<br>
                            Karnataka, India
                        </div>
                    </div>
 
                    <div class="contact-detail">
                        <div class="contact-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <strong>Phone</strong><br>
                            +91 98765 43210
                        </div>
                    </div>
 
                    <div class="contact-detail">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <strong>Email</strong><br>
                            info@rehanschool.net
                        </div>
                    </div>
 
                    <div class="contact-detail">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <strong>Working Hours</strong><br>
                            Monday - Friday: 9:00 AM - 5:00 PM<br>
                            Saturday: 10:00 AM - 2:00 PM
                        </div>
                    </div>
                </div>
 
                <div class="contact-form">
                    <h3>Send us a Message</h3>
                    <form method="POST" action="">
                        <input type="hidden" name="contact_form" value="1">
 
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>
 
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required>
                        </div>
 
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" name="subject" required>
                        </div>
 
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" required></textarea>
                        </div>
 
                        <button type="submit" class="btn">Send Message</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </main>
 
    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Rehan School</h3>
                <p>An AI-enabled educational platform focused on innovative curriculum and entrepreneurial skills to prepare students for the future.</p>
            </div>
 
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="?page=home">Home</a></li>
                    <li><a href="?page=curriculum">Curriculum</a></li>
                    <li><a href="?page=facilitators">Facilitators</a></li>
                    <li><a href="?page=contact">Contact</a></li>
                </ul>
            </div>
 
            <div class="footer-section">
                <h3>Contact Info</h3>
                <ul class="footer-links">
                    <li><i class="fas fa-map-marker-alt"></i> 123 Innovation Avenue, Bangalore</li>
                    <li><i class="fas fa-phone"></i> +91 98765 43210</li>
                    <li><i class="fas fa-envelope"></i> info@rehanschool.net</li>
                </ul>
            </div>
        </div>
 
        <div class="copyright">
            &copy; <?php echo date('Y'); ?> Rehan School. All rights reserved.
        </div>
    </footer>
 
    <script>
        // Mobile menu toggle
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('navMenu').classList.toggle('show');
        });
 
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>
 
<?php
// Create contact_messages table if it doesn't exist
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        subject VARCHAR(200) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
} catch(PDOException $e) {
    // Table might already exist, which is fine
}
?>
