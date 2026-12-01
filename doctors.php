<?php
require_once __DIR__ . '/config.php'; $page_title='Our Doctors';
$doctors=$conn->query('SELECT d.*, dep.name AS department FROM doctors d LEFT JOIN departments dep ON d.department_id=dep.id ORDER BY d.name');
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner"><div class="container"><span class="eyebrow">MEET OUR TEAM</span><h1>Doctors who care.</h1><p>Experienced professionals committed to your wellbeing.</p></div></section>
<section class="section"><div class="container doctor-grid">
<?php while($d=$doctors->fetch_assoc()): ?><article class="doctor-card"><div class="doctor-avatar"><?= htmlspecialchars($d['avatar_emoji']) ?></div><div class="doctor-info"><span class="doctor-specialty"><?= htmlspecialchars($d['department'] ?? 'General Medicine') ?></span><h3><?= htmlspecialchars($d['name']) ?></h3><p><?= htmlspecialchars($d['bio']) ?></p><a href="appointment.php?doctor=<?= (int)$d['id'] ?>" class="text-link">Book with doctor →</a></div></article><?php endwhile; ?>
</div></section><?php require __DIR__ . '/includes/footer.php'; ?>
