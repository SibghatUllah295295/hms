<?php
$page_title = $page_title ?? 'CarePlus Hospital';
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($page_title) ?> | CarePlus Hospital</title>
  <meta name="description" content="CarePlus Hospital demo website with doctors, departments and appointment booking.">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="index.php"><span class="brand-mark">+</span> Care<span>Plus</span></a>
    <nav aria-label="Main navigation">
      <a class="<?= $current === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
      <a class="<?= $current === 'doctors.php' ? 'active' : '' ?>" href="doctors.php">Doctors</a>
      <a class="<?= $current === 'departments.php' ? 'active' : '' ?>" href="departments.php">Departments</a>
      <a class="<?= $current === 'appointment.php' ? 'active' : '' ?>" href="appointment.php">Appointment</a>
      <a href="contact.php">Contact</a>
    </nav>
    <a class="nav-cta" href="appointment.php">Book a Visit</a>
  </div>
</header>
<main>
