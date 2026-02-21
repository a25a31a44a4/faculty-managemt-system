<?php
require_once 'config.php';
include 'header.php';
?>

<section class="hero">
    <h1>Welcome to <span>Faculty Management System</span></h1>
    <p>Streamline your academic management with our comprehensive faculty management solution. Manage courses, profiles, leaves, and more efficiently.</p>
    <a href="services.php" class="cta-button">Explore Our Services</a>
</section>

<section class="features">
    <h2 class="section-title">Why Choose Us?</h2>
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">📚</div>
            <h3>Course Management</h3>
            <p>Easily manage and track all faculty courses, syllabi, and schedules in one place.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">👥</div>
            <h3>Faculty Profiles</h3>
            <p>Complete faculty information, qualifications, and expertise at your fingertips.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📅</div>
            <h3>Leave Management</h3>
            <p>Streamlined leave application and approval process with real-time tracking.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">⭐</div>
            <h3>Student Feedback</h3>
            <p>Collect and analyze student feedback to improve teaching quality.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📊</div>
            <h3>Performance Analytics</h3>
            <p>Comprehensive analytics and reports on faculty performance and course effectiveness.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📞</div>
            <h3>24/7 Support</h3>
            <p>Round-the-clock technical support for all your faculty management needs.</p>
        </div>
    </div>
</section>

<section class="stats">
    <div class="stats-container">
        <div class="stat-item">
            <div class="stat-number">500+</div>
            <div class="stat-label">Faculty Members</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">1000+</div>
            <div class="stat-label">Courses</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">50+</div>
            <div class="stat-label">Departments</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">95%</div>
            <div class="stat-label">Satisfaction Rate</div>
        </div>
    </div>
</section>

<section class="quick-links">
    <h2 class="section-title">Quick Access</h2>
    <div class="links-grid">
        <a href="services.php#courses" class="quick-link-card">
            <span>📚</span>
            <h3>Courses</h3>
            <p>Browse all courses</p>
        </a>
        <a href="services.php#faculty" class="quick-link-card">
            <span>👥</span>
            <h3>Faculty</h3>
            <p>View faculty profiles</p>
        </a>
        <a href="services.php#leaves" class="quick-link-card">
            <span>📅</span>
            <h3>Leaves</h3>
            <p>Manage leave requests</p>
        </a>
        <a href="services.php#feedback" class="quick-link-card">
            <span>⭐</span>
            <h3>Feedback</h3>
            <p>Submit feedback</p>
        </a>
    </div>
</section>

<style>
/* Hero Section */
.hero {
    background: linear-gradient(135deg, var(--black) 0%, #2a2a2a 100%);
    color: var(--light-yellow);
    padding: 5rem 5%;
    text-align: center;
}

.hero h1 {
    font-size: 3rem;
    margin-bottom: 1rem;
    animation: fadeInUp 1s ease;
}

.hero h1 span {
    color: var(--brownish-yellow);
}

.hero p {
    font-size: 1.2rem;
    max-width: 800px;
    margin: 0 auto 2rem;
    opacity: 0.9;
    animation: fadeInUp 1s ease 0.2s both;
}

.cta-button {
    background-color: var(--brownish-yellow);
    color: var(--black);
    border: none;
    padding: 1rem 2rem;
    font-size: 1.1rem;
    font-weight: bold;
    border-radius: 5px;
    cursor: pointer;
    transition: transform 0.3s, box-shadow 0.3s;
    animation: fadeInUp 1s ease 0.4s both;
    text-decoration: none;
    display: inline-block;
}

.cta-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(212, 163, 115, 0.3);
}

/* Features Section */
.features {
    padding: 4rem 5%;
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

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.feature-card {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    transition: transform 0.3s;
    border: 1px solid rgba(212, 163, 115, 0.2);
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(212, 163, 115, 0.3);
}

.feature-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.feature-card h3 {
    color: var(--black);
    margin-bottom: 1rem;
}

.feature-card p {
    color: #666;
    line-height: 1.6;
}

/* Stats Section */
.stats {
    background-color: var(--black);
    color: var(--light-yellow);
    padding: 4rem 5%;
}

.stats-container {
    max-width: 1400px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
    text-align: center;
}

.stat-item {
    padding: 1rem;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: bold;
    color: var(--brownish-yellow);
    margin-bottom: 0.5rem;
}

.stat-label {
    font-size: 1.1rem;
    opacity: 0.9;
}

/* Quick Links */
.quick-links {
    padding: 4rem 5%;
    max-width: 1400px;
    margin: 0 auto;
}

.links-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}

.quick-link-card {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    text-decoration: none;
    color: var(--black);
    text-align: center;
    border: 2px solid transparent;
    transition: all 0.3s;
}

.quick-link-card:hover {
    border-color: var(--brownish-yellow);
    transform: scale(1.05);
}

.quick-link-card span {
    font-size: 2.5rem;
    display: block;
    margin-bottom: 1rem;
}

/* Responsive */
@media (max-width: 768px) {
    .hero h1 {
        font-size: 2rem;
    }
}
</style>

<?php include 'footer.php'; ?>