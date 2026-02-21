<?php
require_once 'config.php';
include 'header.php';
?>

<section class="page-hero">
    <h1>About <span>Us</span></h1>
    <p>Empowering educational institutions with innovative faculty management solutions</p>
</section>

<?php if(isset($_SESSION['user_id'])): ?>
    <div class="welcome-message">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h2>
        <p>Thank you for being a part of our community. Learn more about our mission and values.</p>
    </div>
<?php else: ?>
    <div class="login-prompt">
        <p>Please <a href="login.php">login</a> to connect with our community and access more features.</p>
    </div>
<?php endif; ?>

<!-- Mission & Vision Section -->
<section class="mission-vision">
    <div class="mission-container">
        <div class="mission-card">
            <div class="mission-icon">🎯</div>
            <h3>Our Mission</h3>
            <p>To revolutionize faculty management through innovative technology, making academic administration seamless, efficient, and effective for educational institutions worldwide.</p>
        </div>
        <div class="mission-card">
            <div class="mission-icon">👁️</div>
            <h3>Our Vision</h3>
            <p>To become the global standard for faculty management systems, fostering educational excellence through smart technology and intuitive solutions.</p>
        </div>
    </div>
</section>

<!-- Story Section -->
<section class="story-section">
    <div class="story-container">
        <h2 class="section-title">Our Story</h2>
        <div class="story-content">
            <div class="story-text">
                <p>Founded in 2020, Faculty Management System began with a simple observation: educational institutions were struggling with outdated, complex systems for managing their most valuable asset - their faculty.</p>
                <p>What started as a small project in a university computer science department has grown into a comprehensive solution used by over 500 institutions across 30 countries. Our team of educators, administrators, and technologists work together to create tools that truly understand the needs of modern education.</p>
                <p>Today, we continue to innovate, adding new features and improving our platform based on real feedback from faculty members and administrators like you.</p>
            </div>
            <div class="story-stats">
                <div class="story-stat-item">
                    <span class="stat-number">500+</span>
                    <span class="stat-label">Institutions</span>
                </div>
                <div class="story-stat-item">
                    <span class="stat-number">30+</span>
                    <span class="stat-label">Countries</span>
                </div>
                <div class="story-stat-item">
                    <span class="stat-number">50k+</span>
                    <span class="stat-label">Faculty Users</span>
                </div>
                <div class="story-stat-item">
                    <span class="stat-number">98%</span>
                    <span class="stat-label">Satisfaction</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values Section -->
<section class="values-section">
    <h2 class="section-title">Our Core Values</h2>
    <div class="values-grid">
        <div class="value-card">
            <div class="value-icon">💡</div>
            <h3>Innovation</h3>
            <p>Constantly pushing boundaries to create better solutions for educational challenges.</p>
        </div>
        <div class="value-card">
            <div class="value-icon">🤝</div>
            <h3>Collaboration</h3>
            <p>Working together with educators to build tools that truly meet their needs.</p>
        </div>
        <div class="value-card">
            <div class="value-icon">✨</div>
            <h3>Excellence</h3>
            <p>Striving for the highest quality in everything we do and deliver.</p>
        </div>
        <div class="value-card">
            <div class="value-icon">🔒</div>
            <h3>Trust</h3>
            <p>Maintaining the highest standards of security and data privacy.</p>
        </div>
        <div class="value-card">
            <div class="value-icon">🌍</div>
            <h3>Accessibility</h3>
            <p>Making faculty management accessible to institutions of all sizes.</p>
        </div>
        <div class="value-card">
            <div class="value-icon">📈</div>
            <h3>Growth</h3>
            <p>Continuously learning, adapting, and improving alongside our users.</p>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="team-section">
    <h2 class="section-title">Meet Our Leadership</h2>
    <div class="team-grid">
        <div class="team-card">
            <div class="team-image">
                <div class="image-placeholder">👩‍🏫</div>
            </div>
            <h3>Dr. Sarah Johnson</h3>
            <p class="team-position">CEO & Co-Founder</p>
            <p class="team-bio">Former professor with 15 years of experience in educational technology.</p>
        </div>
        <div class="team-card">
            <div class="team-image">
                <div class="image-placeholder">👨‍🏫</div>
            </div>
            <h3>Prof. Michael Chen</h3>
            <p class="team-position">CTO & Co-Founder</p>
            <p class="team-bio">Tech innovator specializing in educational software architecture.</p>
        </div>
        <div class="team-card">
            <div class="team-image">
                <div class="image-placeholder">👩‍🎓</div>
            </div>
            <h3>Dr. Emily Rodriguez</h3>
            <p class="team-position">Head of Academic Affairs</p>
            <p class="team-bio">Ensuring our solutions meet real academic needs and standards.</p>
        </div>
    </div>
</section>

<!-- Contact Info Section -->
<section class="contact-info-section">
    <div class="contact-info-container">
        <h2 class="section-title">Get in Touch</h2>
        <div class="contact-details">
            <div class="contact-item">
                <span class="contact-icon">📍</span>
                <div>
                    <h4>Visit Us</h4>
                    <p>123 Education Lane<br>Innovation Valley, CA 94025<br>United States</p>
                </div>
            </div>
            <div class="contact-item">
                <span class="contact-icon">📞</span>
                <div>
                    <h4>Call Us</h4>
                    <p>+1 (555) 123-4567<br>Mon-Fri, 9:00 AM - 6:00 PM PST</p>
                </div>
            </div>
            <div class="contact-item">
                <span class="contact-icon">✉️</span>
                <div>
                    <h4>Email Us</h4>
                    <p>info@facultymanagement.com<br>support@facultymanagement.com</p>
                </div>
            </div>
            <div class="contact-item">
                <span class="contact-icon">🌐</span>
                <div>
                    <h4>Follow Us</h4>
                    <p>LinkedIn: /company/faculty-ms<br>Twitter: @FacultyMS</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.page-hero {
    background: linear-gradient(135deg, var(--black) 0%, #2a2a2a 100%);
    color: var(--light-yellow);
    padding: 4rem 5%;
    text-align: center;
}

.page-hero h1 {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.page-hero h1 span {
    color: var(--brownish-yellow);
}

.page-hero p {
    font-size: 1.2rem;
    opacity: 0.9;
}

.welcome-message {
    background: white;
    padding: 2rem;
    margin: 2rem 5%;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    border-left: 5px solid var(--brownish-yellow);
}

.welcome-message h2 {
    color: var(--black);
    margin-bottom: 0.5rem;
}

.login-prompt {
    background: #f8f9fa;
    padding: 1rem;
    margin: 2rem 5%;
    border-radius: 5px;
    text-align: center;
}

.login-prompt a {
    color: var(--brownish-yellow);
    text-decoration: none;
    font-weight: bold;
}

.login-prompt a:hover {
    text-decoration: underline;
}

/* Mission & Vision */
.mission-vision {
    padding: 4rem 5%;
    max-width: 1400px;
    margin: 0 auto;
}

.mission-container {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 2rem;
}

.mission-card {
    background: white;
    padding: 3rem 2rem;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    transition: transform 0.3s;
    border: 1px solid rgba(212, 163, 115, 0.2);
}

.mission-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(212, 163, 115, 0.3);
}

.mission-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.mission-card h3 {
    color: var(--black);
    margin-bottom: 1rem;
    font-size: 1.8rem;
}

.mission-card p {
    color: #666;
    line-height: 1.8;
}

/* Story Section */
.story-section {
    padding: 4rem 5%;
    background-color: #f8f9fa;
}

.story-container {
    max-width: 1400px;
    margin: 0 auto;
}

.section-title {
    text-align: center;
    font-size: 2.5rem;
    margin-bottom: 3rem;
    color: var(--black);
    position: relative;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 3px;
    background-color: var(--brownish-yellow);
}

.story-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    align-items: center;
}

.story-text p {
    color: #666;
    line-height: 1.8;
    margin-bottom: 1.5rem;
}

.story-stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 2rem;
}

.story-stat-item {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.story-stat-item .stat-number {
    font-size: 2.5rem;
    font-weight: bold;
    color: var(--brownish-yellow);
    display: block;
    margin-bottom: 0.5rem;
}

.story-stat-item .stat-label {
    color: #666;
    font-size: 1rem;
}

/* Values Section */
.values-section {
    padding: 4rem 5%;
    max-width: 1400px;
    margin: 0 auto;
}

.values-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.value-card {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    transition: transform 0.3s;
    border: 1px solid rgba(212, 163, 115, 0.2);
}

.value-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(212, 163, 115, 0.3);
}

.value-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.value-card h3 {
    color: var(--black);
    margin-bottom: 1rem;
}

.value-card p {
    color: #666;
    line-height: 1.6;
}

/* Team Section */
.team-section {
    padding: 4rem 5%;
    background-color: #f8f9fa;
}

.team-grid {
    max-width: 1400px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.team-card {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    transition: transform 0.3s;
}

.team-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(212, 163, 115, 0.3);
}

.team-image {
    margin-bottom: 1rem;
}

.image-placeholder {
    font-size: 4rem;
    width: 120px;
    height: 120px;
    background: linear-gradient(135deg, var(--brownish-yellow) 0%, #c39363 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    color: white;
}

.team-card h3 {
    color: var(--black);
    margin-bottom: 0.5rem;
}

.team-position {
    color: var(--brownish-yellow);
    font-weight: bold;
    margin-bottom: 1rem;
}

.team-bio {
    color: #666;
    line-height: 1.6;
}

/* Contact Info Section */
.contact-info-section {
    padding: 4rem 5%;
    max-width: 1400px;
    margin: 0 auto;
}

.contact-details {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 2rem;
    background: white;
    padding: 3rem;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.contact-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.contact-icon {
    font-size: 2rem;
    color: var(--brownish-yellow);
}

.contact-item h4 {
    color: var(--black);
    margin-bottom: 0.5rem;
}

.contact-item p {
    color: #666;
    line-height: 1.6;
}

/* Responsive */
@media (max-width: 768px) {
    .mission-container {
        grid-template-columns: 1fr;
    }
    
    .story-content {
        grid-template-columns: 1fr;
    }
    
    .contact-details {
        grid-template-columns: 1fr;
        padding: 2rem;
    }
    
    .team-grid {
        grid-template-columns: 1fr;
    }
    
    .page-hero h1 {
        font-size: 2rem;
    }
    
    .section-title {
        font-size: 2rem;
    }
}
</style>

<?php include 'footer.php'; ?>