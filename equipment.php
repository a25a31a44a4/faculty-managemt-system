<?php
require_once 'config.php';
include 'header.php';
?>

<section class="page-hero">
    <h1>Educational <span>Equipment</span></h1>
    <p>State-of-the-art resources and equipment for modern faculty and student success</p>
</section>

<?php if(isset($_SESSION['user_id'])): ?>
    <div class="welcome-message">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h2>
        <p>Browse our equipment catalog. You can request equipment or check availability.</p>
    </div>
<?php else: ?>
    <div class="login-prompt">
        <p>Please <a href="login.php">login</a> to request equipment and check real-time availability.</p>
    </div>
<?php endif; ?>

<section class="equipment-categories">
    <h2 class="section-title">Equipment Categories</h2>
    <div class="categories-grid">
        <div class="category-card">
            <span class="category-icon">💻</span>
            <h3>Computers & IT</h3>
            <p>Desktops, laptops, servers, and networking equipment</p>
        </div>
        <div class="category-card">
            <span class="category-icon">🔬</span>
            <h3>Laboratory Equipment</h3>
            <p>Scientific instruments, microscopes, lab supplies</p>
        </div>
        <div class="category-card">
            <span class="category-icon">📹</span>
            <h3>Audio Visual</h3>
            <p>Projectors, cameras, microphones, speakers</p>
        </div>
        <div class="category-card">
            <span class="category-icon">📚</span>
            <h3>Library Resources</h3>
            <p>Digital libraries, e-readers, reference materials</p>
        </div>
        <div class="category-card">
            <span class="category-icon">🎨</span>
            <h3>Art & Design</h3>
            <p>Drawing tablets, design software, art supplies</p>
        </div>
        <div class="category-card">
            <span class="category-icon">🏛️</span>
            <h3>Classroom Furniture</h3>
            <p>Ergonomic chairs, smart desks, whiteboards</p>
        </div>
    </div>
</section>

<section class="featured-equipment">
    <h2 class="section-title">Featured Equipment</h2>
    <div class="equipment-grid">
        <!-- Equipment Card 1 -->
        <div class="equipment-card">
            <div class="equipment-image">
                <div class="image-placeholder">💻</div>
            </div>
            <div class="equipment-details">
                <h3>High-Performance Workstation</h3>
                <p class="equipment-category">Computers & IT</p>
                <p class="equipment-description">Intel i9, 32GB RAM, 1TB SSD, NVIDIA RTX 3080</p>
                <div class="equipment-meta">
                    <span class="availability in-stock">✓ In Stock</span>
                    <span class="quantity">Qty: 15</span>
                </div>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <button class="request-btn">Request Equipment</button>
                <?php else: ?>
                    <a href="login.php" class="login-to-request">Login to Request</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Equipment Card 2 -->
        <div class="equipment-card">
            <div class="equipment-image">
                <div class="image-placeholder">🔬</div>
            </div>
            <div class="equipment-details">
                <h3>Digital Microscope</h3>
                <p class="equipment-category">Laboratory Equipment</p>
                <p class="equipment-description">4K resolution, 1000x magnification, USB 3.0</p>
                <div class="equipment-meta">
                    <span class="availability limited">⚠️ Limited Stock</span>
                    <span class="quantity">Qty: 3</span>
                </div>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <button class="request-btn">Request Equipment</button>
                <?php else: ?>
                    <a href="login.php" class="login-to-request">Login to Request</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Equipment Card 3 -->
        <div class="equipment-card">
            <div class="equipment-image">
                <div class="image-placeholder">📹</div>
            </div>
            <div class="equipment-details">
                <h3>4K Professional Camera</h3>
                <p class="equipment-category">Audio Visual</p>
                <p class="equipment-description">Sony Alpha A7III, 24-70mm lens, kit included</p>
                <div class="equipment-meta">
                    <span class="availability in-stock">✓ In Stock</span>
                    <span class="quantity">Qty: 8</span>
                </div>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <button class="request-btn">Request Equipment</button>
                <?php else: ?>
                    <a href="login.php" class="login-to-request">Login to Request</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Equipment Card 4 -->
        <div class="equipment-card">
            <div class="equipment-image">
                <div class="image-placeholder">📚</div>
            </div>
            <div class="equipment-details">
                <h3>E-Reader Devices</h3>
                <p class="equipment-category">Library Resources</p>
                <p class="equipment-description">Kindle Paperwhite, 10 devices with cases</p>
                <div class="equipment-meta">
                    <span class="availability in-stock">✓ In Stock</span>
                    <span class="quantity">Qty: 25</span>
                </div>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <button class="request-btn">Request Equipment</button>
                <?php else: ?>
                    <a href="login.php" class="login-to-request">Login to Request</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Equipment Card 5 -->
        <div class="equipment-card">
            <div class="equipment-image">
                <div class="image-placeholder">🎨</div>
            </div>
            <div class="equipment-details">
                <h3>Drawing Tablets</h3>
                <p class="equipment-category">Art & Design</p>
                <p class="equipment-description">Wacom Intuos Pro, pressure-sensitive, with stylus</p>
                <div class="equipment-meta">
                    <span class="availability out-of-stock">✗ Out of Stock</span>
                    <span class="quantity">Qty: 0</span>
                </div>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <button class="request-btn disabled" disabled>Unavailable</button>
                <?php else: ?>
                    <a href="login.php" class="login-to-request">Login to Request</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Equipment Card 6 -->
        <div class="equipment-card">
            <div class="equipment-image">
                <div class="image-placeholder">🏛️</div>
            </div>
            <div class="equipment-details">
                <h3>Smart Classroom Desks</h3>
                <p class="equipment-category">Classroom Furniture</p>
                <p class="equipment-description">Adjustable height, with charging ports, 20 units</p>
                <div class="equipment-meta">
                    <span class="availability in-stock">✓ In Stock</span>
                    <span class="quantity">Qty: 45</span>
                </div>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <button class="request-btn">Request Equipment</button>
                <?php else: ?>
                    <a href="login.php" class="login-to-request">Login to Request</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Equipment Request Form (Visible only to logged in users) -->
<?php if(isset($_SESSION['user_id'])): ?>
<section class="request-form-section">
    <h2 class="section-title">Request Equipment</h2>
    <div class="request-form-container">
        <form class="equipment-request-form" method="POST" action="#">
            <div class="form-row">
                <div class="form-group">
                    <label for="equipment">Select Equipment</label>
                    <select id="equipment" name="equipment_id" required>
                        <option value="">Choose equipment...</option>
                        <option value="1">High-Performance Workstation</option>
                        <option value="2">Digital Microscope</option>
                        <option value="3">4K Professional Camera</option>
                        <option value="4">E-Reader Devices</option>
                        <option value="5">Drawing Tablets</option>
                        <option value="6">Smart Classroom Desks</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="quantity">Quantity</label>
                    <input type="number" id="quantity" name="quantity" min="1" max="10" required>
                </div>
            </div>
            <div class="form-group">
                <label for="purpose">Purpose of Request</label>
                <textarea id="purpose" name="purpose" rows="3" placeholder="Please describe how you plan to use this equipment..." required></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="start_date">Start Date</label>
                    <input type="date" id="start_date" name="start_date" required>
                </div>
                <div class="form-group">
                    <label for="end_date">End Date</label>
                    <input type="date" id="end_date" name="end_date" required>
                </div>
            </div>
            <button type="submit" class="submit-request">Submit Request</button>
        </form>
    </div>
</section>
<?php endif; ?>

<!-- Equipment Policies -->
<section class="policies-section">
    <h2 class="section-title">Equipment Policies</h2>
    <div class="policies-grid">
        <div class="policy-card">
            <h3>📋 Borrowing Policy</h3>
            <ul>
                <li>Faculty members can borrow equipment for up to 30 days</li>
                <li>Students can borrow for up to 14 days</li>
                <li>Maximum 3 items per person at a time</li>
                <li>Renewals subject to availability</li>
            </ul>
        </div>
        <div class="policy-card">
            <h3>⚠️ Damage Policy</h3>
            <ul>
                <li>Report damages immediately upon receipt</li>
                <li>Normal wear and tear is acceptable</li>
                <li>Accidental damage must be reported within 24 hours</li>
                <li>Replacement costs for lost or damaged items apply</li>
            </ul>
        </div>
        <div class="policy-card">
            <h3>⏰ Late Returns</h3>
            <ul>
                <li>Late fees: $5 per day for equipment</li>
                <li>After 7 days late, borrowing privileges suspended</li>
                <li>After 30 days, item considered lost</li>
                <li>Contact us for extensions before due date</li>
            </ul>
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

/* Equipment Categories */
.equipment-categories {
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

.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}

.category-card {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    transition: transform 0.3s;
    border: 1px solid rgba(212, 163, 115, 0.2);
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(212, 163, 115, 0.3);
}

.category-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    display: block;
}

.category-card h3 {
    color: var(--black);
    margin-bottom: 0.5rem;
}

.category-card p {
    color: #666;
    line-height: 1.6;
}

/* Featured Equipment */
.featured-equipment {
    padding: 4rem 5%;
    background-color: #f8f9fa;
}

.equipment-grid {
    max-width: 1400px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2rem;
}

.equipment-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    transition: transform 0.3s;
    display: flex;
    flex-direction: column;
}

.equipment-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(212, 163, 115, 0.3);
}

.equipment-image {
    background: linear-gradient(135deg, var(--brownish-yellow) 0%, #c39363 100%);
    height: 150px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.image-placeholder {
    font-size: 4rem;
    color: white;
}

.equipment-details {
    padding: 1.5rem;
    flex: 1;
}

.equipment-details h3 {
    color: var(--black);
    margin-bottom: 0.5rem;
}

.equipment-category {
    color: var(--brownish-yellow);
    font-size: 0.9rem;
    font-weight: bold;
    margin-bottom: 0.5rem;
}

.equipment-description {
    color: #666;
    font-size: 0.95rem;
    margin-bottom: 1rem;
    line-height: 1.5;
}

.equipment-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    padding: 0.5rem 0;
    border-top: 1px solid #eee;
    border-bottom: 1px solid #eee;
}

.availability {
    font-weight: bold;
    padding: 0.3rem 0.8rem;
    border-radius: 3px;
    font-size: 0.9rem;
}

.availability.in-stock {
    background-color: #d4edda;
    color: #155724;
}

.availability.limited {
    background-color: #fff3cd;
    color: #856404;
}

.availability.out-of-stock {
    background-color: #f8d7da;
    color: #721c24;
}

.quantity {
    color: #666;
}

.request-btn, .login-to-request {
    width: 100%;
    padding: 0.8rem;
    border: none;
    border-radius: 5px;
    font-size: 1rem;
    cursor: pointer;
    transition: background 0.3s;
    text-align: center;
    display: inline-block;
    text-decoration: none;
}

.request-btn {
    background-color: var(--brownish-yellow);
    color: var(--black);
    font-weight: bold;
}

.request-btn:hover {
    background-color: #c39363;
}

.request-btn.disabled {
    background-color: #ccc;
    cursor: not-allowed;
}

.login-to-request {
    background-color: #666;
    color: white;
}

.login-to-request:hover {
    background-color: #555;
}

/* Request Form */
.request-form-section {
    padding: 4rem 5%;
    max-width: 1400px;
    margin: 0 auto;
}

.request-form-container {
    background: white;
    padding: 3rem;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-bottom: 2rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    color: #555;
    font-weight: bold;
}

.form-group select,
.form-group input,
.form-group textarea {
    width: 100%;
    padding: 0.8rem;
    border: 2px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
    transition: border-color 0.3s;
}

.form-group select:focus,
.form-group input:focus,
.form-group textarea:focus {
    border-color: var(--brownish-yellow);
    outline: none;
}

.submit-request {
    width: 100%;
    padding: 1rem;
    background-color: var(--brownish-yellow);
    color: var(--black);
    border: none;
    border-radius: 5px;
    font-size: 1.1rem;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s;
}

.submit-request:hover {
    background-color: #c39363;
}

/* Policies Section */
.policies-section {
    padding: 4rem 5%;
    background-color: #f8f9fa;
}

.policies-grid {
    max-width: 1400px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.policy-card {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    border: 1px solid rgba(212, 163, 115, 0.2);
}

.policy-card h3 {
    color: var(--black);
    margin-bottom: 1rem;
    font-size: 1.3rem;
}

.policy-card ul {
    list-style: none;
}

.policy-card ul li {
    color: #666;
    padding: 0.5rem 0;
    padding-left: 1.5rem;
    position: relative;
    line-height: 1.5;
}

.policy-card ul li:before {
    content: "•";
    color: var(--brownish-yellow);
    position: absolute;
    left: 0;
    font-weight: bold;
    font-size: 1.2rem;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }
    
    .equipment-grid {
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