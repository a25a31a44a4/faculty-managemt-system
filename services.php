<?php
require_once 'config.php';
include 'header.php';
?>

<section class="page-hero">
    <h1>Our <span>Services</span></h1>
    <p>Comprehensive faculty management solutions for modern educational institutions</p>
</section>

<?php if(isset($_SESSION['user_id'])): ?>
    <div class="welcome-message">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h2>
        <p>You have access to all faculty management features. Browse our services below.</p>
    </div>
<?php else: ?>
    <div class="login-prompt">
        <p>Please <a href="login.php">login</a> to access all features and manage your faculty account.</p>
    </div>
<?php endif; ?>

<section class="services-grid-section">
    <div class="services-container">
        <div id="courses" class="service-block">
            <h2>📚 Course Management</h2>
            <div class="service-content">
                <p>Efficiently manage all academic courses with our comprehensive course management system. Create, update, and organize courses with ease.</p>
                <ul>
                    <li>Course creation and scheduling</li>
                    <li>Syllabus management</li>
                    <li>Course material uploads</li>
                    <li>Student enrollment tracking</li>
                </ul>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="#" class="service-btn">Access Course Management</a>
                <?php else: ?>
                    <a href="login.php" class="service-btn login-required">Login to Access</a>
                <?php endif; ?>
            </div>
        </div>

        <div id="faculty" class="service-block">
            <h2>👥 Faculty Profiles</h2>
            <div class="service-content">
                <p>Maintain comprehensive faculty profiles with qualifications, expertise, and achievements. Easy to update and share.</p>
                <ul>
                    <li>Profile management</li>
                    <li>Publication tracking</li>
                    <li>Expertise areas</li>
                    <li>Achievements and awards</li>
                </ul>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="#" class="service-btn">View Faculty Profiles</a>
                <?php else: ?>
                    <a href="login.php" class="service-btn login-required">Login to Access</a>
                <?php endif; ?>
            </div>
        </div>

        <div id="leaves" class="service-block">
            <h2>📅 Leave Management</h2>
            <div class="service-content">
                <p>Streamlined leave application and approval process with real-time tracking and automated notifications.</p>
                <ul>
                    <li>Leave application</li>
                    <li>Approval workflow</li>
                    <li>Leave balance tracking</li>
                    <li>Calendar integration</li>
                </ul>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="#" class="service-btn">Manage Leaves</a>
                <?php else: ?>
                    <a href="login.php" class="service-btn login-required">Login to Access</a>
                <?php endif; ?>
            </div>
        </div>

        <div id="feedback" class="service-block">
            <h2>⭐ Student Feedback</h2>
            <div class="service-content">
                <p>Collect and analyze student feedback to improve teaching quality and course effectiveness.</p>
                <ul>
                    <li>Anonymous feedback</li>
                    <li>Analytics and reports</li>
                    <li>Trend analysis</li>
                    <li>Action planning</li>
                </ul>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="#" class="service-btn">View Feedback</a>
                <?php else: ?>
                    <a href="login.php" class="service-btn login-required">Login to Access</a>
                <?php endif; ?>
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

.services-grid-section {
    padding: 2rem 5% 4rem;
    max-width: 1400px;
    margin: 0 auto;
}

.service-block {
    background: white;
    border-radius: 10px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    border: 1px solid rgba(212, 163, 115, 0.2);
    transition: transform 0.3s;
}

.service-block:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(212, 163, 115, 0.3);
}

.service-block h2 {
    color: var(--black);
    margin-bottom: 1rem;
    font-size: 1.8rem;
    border-bottom: 2px solid var(--brownish-yellow);
    padding-bottom: 0.5rem;
}

.service-content p {
    color: #666;
    line-height: 1.8;
    margin-bottom: 1rem;
}

.service-content ul {
    list-style: none;
    margin-bottom: 1.5rem;
}

.service-content ul li {
    color: #666;
    padding: 0.3rem 0;
    padding-left: 1.5rem;
    position: relative;
}

.service-content ul li:before {
    content: "✓";
    color: var(--brownish-yellow);
    position: absolute;
    left: 0;
    font-weight: bold;
}

.service-btn {
    display: inline-block;
    background-color: var(--brownish-yellow);
    color: var(--black);
    text-decoration: none;
    padding: 0.8rem 1.5rem;
    border-radius: 5px;
    font-weight: bold;
    transition: background 0.3s, transform 0.3s;
}

.service-btn:hover {
    background-color: #c39363;
    transform: translateY(-2px);
}

.login-required {
    background-color: #666;
}

.login-required:hover {
    background-color: #555;
}

@media (max-width: 768px) {
    .page-hero h1 {
        font-size: 2rem;
    }
    
    .service-block h2 {
        font-size: 1.5rem;
    }
}
</style>

<?php include 'footer.php'; ?>