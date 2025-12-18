<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="#home"> My Portfolio</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#skills">Skills</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#projects">Projects</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Landing / Home Section -->
    <section id="home" class="hero-section">
        <div class="hero-content">
            <div class="hero-text fade-in-up">
                <h1 class="hero-name">Hello, I'm <span class="highlight">Mikaela P. Ramos</span></h1>
                <h2 class="hero-role">Web Developer Intern Student</h2>
                <p class="hero-tagline">Passionate about creating innovative solutions and eager to contribute to real-world projects</p>
                <div class="hero-buttons">
                    <a href="#projects" class="btn btn-primary btn-lg">View My Work</a>
                    <a href="#contact" class="btn btn-outline-primary btn-lg">Get In Touch</a>
                </div>
            </div>
            <div class="hero-image fade-in-right">
                <div class="floating-shape shape-1"></div>
                <div class="floating-shape shape-2"></div>
                <div class="floating-shape shape-3"></div>
            </div>
        </div>
        <div class="scroll-indicator">
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    <!-- About Me Section -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">About Me</h2>
                <div class="title-underline"></div>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-content fade-in-left">
                        <h3>Welcome to My Portfolio</h3>
                        <p>I'm a dedicated IT student with a passion for web development. Currently pursuing my degree in Information Technology, I'm actively seeking internship opportunities to apply my knowledge and gain real-world experience.</p>
                        <p>My journey in technology began with curiosity and has evolved into a commitment to building efficient, user-friendly applications. I believe in continuous learning and staying updated with the latest industry trends.</p>
                        <div class="about-details">
                            <div class="detail-item">
                                <i class="fas fa-graduation-cap"></i>
                                <div>
                                    <h4>Education</h4>
                                    <p>Bachelor of Science in Information Technology<br>Expected Graduation: 2026</p>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-bullseye"></i>
                                <div>
                                    <h4>Career Goals</h4>
                                    <p>Seeking an internship to enhance my technical skills, work on meaningful projects, and contribute to innovative solutions in a professional environment.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-image fade-in-right">
                        <div class="image-placeholder">
                            <i class="fas fa-user-circle"></i>
                            <p>Your Photo Here</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="skills-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Technical Skills</h2>
                <div class="title-underline"></div>
            </div>
            <div class="row">
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="skill-card fade-in-up">
                        <div class="skill-icon">
                            <i class="fab fa-html5"></i>
                        </div>
                        <h4>HTML5</h4>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 90%"></div>
                        </div>
                        <span class="skill-percentage">90%</span>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="skill-card fade-in-up">
                        <div class="skill-icon">
                            <i class="fab fa-css3-alt"></i>
                        </div>
                        <h4>CSS3</h4>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 85%"></div>
                        </div>
                        <span class="skill-percentage">85%</span>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="skill-card fade-in-up">
                        <div class="skill-icon">
                            <i class="fab fa-js"></i>
                        </div>
                        <h4>JavaScript</h4>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 80%"></div>
                        </div>
                        <span class="skill-percentage">80%</span>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="skill-card fade-in-up">
                        <div class="skill-icon">
                            <i class="fab fa-php"></i>
                        </div>
                        <h4>PHP</h4>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 85%"></div>
                        </div>
                        <span class="skill-percentage">85%</span>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="skill-card fade-in-up">
                        <div class="skill-icon">
                            <i class="fas fa-database"></i>
                        </div>
                        <h4>MySQL</h4>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 80%"></div>
                        </div>
                        <span class="skill-percentage">80%</span>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="skill-card fade-in-up">
                        <div class="skill-icon">
                            <i class="fab fa-bootstrap"></i>
                        </div>
                        <h4>Bootstrap</h4>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 85%"></div>
                        </div>
                        <span class="skill-percentage">75%</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="projects-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">My Projects</h2>
                <div class="title-underline"></div>
            </div>
            <div class="row">
                <!-- Capstone Project - Featured -->
                <div class="col-lg-12 mb-5">
                    <div class="project-card featured-project fade-in-up">
                        <div class="project-badge">Capstone Project</div>
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <div class="project-image">
                                    <div class="image-placeholder">
                                        <i class="fas fa-project-diagram"></i>
                                        <p>Project Screenshot</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="project-content">
                                    <h3>Development of a Patient Record Management System</h3>
                                    <p class="project-description">A comprehensive web application developed as part of my capstone project. This project demonstrates my ability to integrate frontend and backend technologies to create a fully functional solution.</p>
                                    <div class="project-features">
                                        <h4>Key Features:</h4>
                                        <ul>
                                            <li>User authentication and authorization</li>
                                            <li>Database integration and management</li>
                                            <li>Responsive design for all devices</li>
                                            <li>RESTful API implementation</li>
                                        </ul>
                                    </div>
                                    <div class="project-tech">
                                        <h4>Technologies Used:</h4>
                                        <div class="tech-tags">
                                            <span class="tech-tag">PHP</span>
                                            <span class="tech-tag">MySQL</span>
                                            <span class="tech-tag">HTML5</span>
                                            <span class="tech-tag">CSS3</span>
                                            <span class="tech-tag">JavaScript</span>
                                            <span class="tech-tag">Bootstrap</span>
                                        </div>
                                    </div>
                                    <div class="project-role">
                                        <h4>My Role:</h4>
                                        <p>Full-stack developer responsible for database design, backend API development, frontend implementation, and project deployment.</p>
                                    </div>
                                    <div class="project-links">
                                        <a href="#" class="btn btn-primary"><i class="fab fa-github"></i> View Code</a>
                                        <a href="#" class="btn btn-outline-primary"><i class="fas fa-external-link-alt"></i> Live Demo</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- School Projects -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="project-card fade-in-up">
                        <div class="project-image">
                            <div class="image-placeholder">
                                <i class="fas fa-laptop-code"></i>
                                <p>Project Screenshot</p>
                            </div>
                        </div>
                        <div class="project-content">
                            <h4>School Project 1</h4>
                            <p>Description of your first school project. Highlight the main features and technologies used.</p>
                            <div class="tech-tags">
                                <span class="tech-tag">HTML</span>
                                <span class="tech-tag">CSS</span>
                                <span class="tech-tag">JavaScript</span>
                            </div>
                            <div class="project-links">
                                <a href="#" class="btn btn-sm btn-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="project-card fade-in-up">
                        <div class="project-image">
                            <div class="image-placeholder">
                                <i class="fas fa-laptop-code"></i>
                                <p>Project Screenshot</p>
                            </div>
                        </div>
                        <div class="project-content">
                            <h4>School Project 2</h4>
                            <p>Description of your second school project. Showcase your problem-solving skills and technical abilities.</p>
                            <div class="tech-tags">
                                <span class="tech-tag">PHP</span>
                                <span class="tech-tag">MySQL</span>
                                <span class="tech-tag">Bootstrap</span>
                            </div>
                            <div class="project-links">
                                <a href="#" class="btn btn-sm btn-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="project-card fade-in-up">
                        <div class="project-image">
                            <div class="image-placeholder">
                                <i class="fas fa-laptop-code"></i>
                                <p>Project Screenshot</p>
                            </div>
                        </div>
                        <div class="project-content">
                            <h4>School Project 3</h4>
                            <p>Description of your third school project. Demonstrate your versatility and learning progression.</p>
                            <div class="tech-tags">
                                <span class="tech-tag">JavaScript</span>
                                <span class="tech-tag">HTML</span>
                                <span class="tech-tag">CSS</span>
                            </div>
                            <div class="project-links">
                                <a href="#" class="btn btn-sm btn-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Get In Touch</h2>
                <div class="title-underline"></div>
            </div>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="contact-content fade-in-up">
                        <p class="contact-intro">I'm always open to discussing new opportunities, projects, or just having a conversation about technology. Feel free to reach out!</p>
                        
                        <form id="contactForm" class="contact-form" method="POST" action="php/contact.php">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label for="name">Name <span class="required">*</span></label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label for="email">Email <span class="required">*</span></label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="form-group">
                                    <label for="subject">Subject <span class="required">*</span></label>
                                    <input type="text" class="form-control" id="subject" name="subject" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="form-group">
                                    <label for="message">Message <span class="required">*</span></label>
                                    <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                                </div>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane"></i> Send Message
                                </button>
                            </div>
                            <div id="formMessage" class="mt-3"></div>
                        </form>

                        <div class="social-links">
                            <h4>Connect With Me</h4>
                            <div class="social-icons">
                                <a href="#" class="social-icon" target="_blank" title="GitHub">
                                    <i class="fab fa-github"></i>
                                </a>
                                <a href="#" class="social-icon" target="_blank" title="LinkedIn">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                                <a href="mailto:your.email@example.com" class="social-icon" title="Email">
                                    <i class="fas fa-envelope"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p>&copy; 2024 Your Name. All rights reserved.</p>
                    <p class="footer-note">Built with passion for learning and growth</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- AI Chatbot Widget -->
    <div class="chatbot-container" id="chatbotContainer">
        <div class="chatbot-window" id="chatbotWindow">
            <div class="chatbot-header">
                <div class="chatbot-header-content">
                    <div class="chatbot-avatar">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="chatbot-info">
                        <h5>Ask About Mikaela</h5>
                        <span class="chatbot-status">Online</span>
                    </div>
                </div>
                <button class="chatbot-close" id="chatbotClose">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="chatbot-messages" id="chatbotMessages">
                <div class="chatbot-message bot-message">
                    <div class="message-avatar">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="message-content">
                        <p>Hello! 👋 I'm here to answer questions about Mikaela P. Ramos. Feel free to ask me about her background, interests, skills, or anything else you'd like to know!</p>
                    </div>
                </div>
            </div>
            <div class="chatbot-input-container">
                <input type="text" id="chatbotInput" class="chatbot-input" placeholder="Type your message here..." autocomplete="off">
                <button id="chatbotSend" class="chatbot-send-btn">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
        <button class="chatbot-toggle" id="chatbotToggle">
            <i class="fas fa-comments"></i>
            <span class="chatbot-badge">1</span>
        </button>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
    <!-- Chatbot JS -->
    <script src="assets/js/chatbot.js"></script>
</body>
</html>

