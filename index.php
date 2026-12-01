<?php
require_once __DIR__ . '/config.php';
$page_title = 'Welcome';
$doctor_count = (int)$conn->query('SELECT COUNT(*) AS total FROM doctors')->fetch_assoc()['total'];
$dept_count = (int)$conn->query('SELECT COUNT(*) AS total FROM departments')->fetch_assoc()['total'];
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy"><span class="eyebrow">YOUR HEALTH, OUR PRIORITY</span>
            <h1>Care is good thing for <em>you</em> first.</h1>
            <p>Expert doctors, thoughtful care, and modern facilities—here for every step of your health journey.</p>
            <div class="hero-actions"><a class="btn btn-primary" href="appointment.php">Book an Appointment
                    <span>→</span></a><a class="btn btn-light" href="doctors.php">Meet Our Doctors</a></div>
            <div class="hero-stats">
                <div><strong><?= $doctor_count ?>+</strong><small>Specialist doctors</small></div>
                <div><strong><?= $dept_count ?></strong><small>Care departments</small></div>
                <div><strong>24/7</strong><small>Emergency care</small></div>
            </div>
        </div>
        <div class="hero-visual">
            <div class="visual-orb"></div>
            <div class="medical-card">
                <div class="doctor-emoji">👩‍⚕️</div>
                <div class="card-tag">CARE YOU CAN TRUST</div>
                <h3>Better health starts here.</h3>
                <p>Personalized care from people who care.</p>
                <div class="appointment-chip"><span class="pulse"></span> Appointments available</div>
            </div>
            <div class="floating-plus">+</div>
            <div class="floating-heart">♡</div>
        </div>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="section-heading">
            <div><span class="eyebrow">OUR SERVICES</span>
                <h2>Care for every need</h2>
            </div>
            <p>Our team is here to help you feel better, stay healthy, and live well.</p>
        </div>
        <div class="service-grid">
            <?php $services = [['♡', 'Cardiology', 'Heart health and cardiovascular care.'], ['✚', 'Primary Care', 'Everyday care and wellness checkups.'], ['☼', 'Pediatrics', 'Gentle, expert care for children.'], ['✦', 'Diagnostics', 'Modern diagnostic and lab services.']];
            foreach ($services as $s): ?>
                <div class="service-card">
                    <div class="service-icon"><?= $s[0] ?></div>
                    <h3><?= htmlspecialchars($s[1]) ?></h3>
                    <p><?= htmlspecialchars($s[2]) ?></p><a href="departments.php">Learn more →</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="section section-soft">
    <div class="container callout">
        <div><span class="eyebrow">READY TO SEE A DOCTOR?</span>
            <h2>Your next step toward feeling better.</h2>
            <p>Request an appointment with our friendly care team.</p>
        </div><a class="btn btn-primary" href="appointment.php">Request Appointment →</a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>