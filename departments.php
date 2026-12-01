<?php
require_once __DIR__ . '/config.php'; $page_title='Departments'; $departments=$conn->query('SELECT * FROM departments ORDER BY name'); require __DIR__ . '/includes/header.php';
?>
<section class="page-banner"><div class="container"><span class="eyebrow">SPECIALIZED CARE</span><h1>Explore our departments.</h1><p>Coordinated care and expertise, all under one roof.</p></div></section>
<section class="section"><div class="container department-grid">
<?php while($dep=$departments->fetch_assoc()): ?><article class="department-card"><div class="service-icon"><?= htmlspecialchars($dep['icon']) ?></div><h3><?= htmlspecialchars($dep['name']) ?></h3><p><?= htmlspecialchars($dep['description']) ?></p><a href="appointment.php" class="text-link">Request a visit →</a></article><?php endwhile; ?>
</div></section><?php require __DIR__ . '/includes/footer.php'; ?>
