<?php
$title = $title ?? BUSINESS_NAME;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | <?= e(BUSINESS_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>assets/css/style.css?v=20261127a">
    <script src="<?= e(BASE_URL) ?>assets/js/app.js?v=20261125a" defer></script>
    <script src="<?= e(BASE_URL) ?>assets/js/validation.js?v=20261123e" defer></script>
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= e(BASE_URL) ?>" aria-label="<?= e(BUSINESS_NAME) ?>">
        <img class="brand-logo" src="<?= e(BASE_URL) ?>assets/images/logo.png" alt="<?= e(BUSINESS_NAME) ?> logo">
    </a>
    <nav aria-label="Main navigation">
        <form class="header-search" role="search" method="get" action="<?= e(BASE_URL) ?>services.php">
            <label class="sr-only" for="header-search">Search services</label>
            <input id="header-search" type="search" name="q" placeholder="Search services" value="<?= e(trim(request_string($_GET, 'q'))) ?>">
            <button type="submit" aria-label="Search">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.3"></circle>
                    <path d="m15.5 15.5 5 5"></path>
                </svg>
            </button>
        </form>
        <?php if (!Auth::check()): ?>
            <a href="<?= e(BASE_URL) ?>">Home</a>
            <a href="<?= e(BASE_URL) ?>services.php">Services</a>
            <a href="<?= e(BASE_URL) ?>#how-it-works">How it works</a>
            <a href="<?= e(BASE_URL) ?>about.php">About</a>
            <a href="<?= e(BASE_URL) ?>contact.php">Contact</a>
            <a href="<?= e(BASE_URL) ?>login.php">Login</a>
            <a class="nav-cta" href="<?= e(BASE_URL) ?>register.php">Register</a>
        <?php else: ?>
            <a href="<?= e(dashboard_url()) ?>">Dashboard</a>
            <a href="<?= e(BASE_URL) ?>profile.php">My profile</a>
            <?php if (Auth::role() === 'admin'): ?>
                <a href="<?= e(BASE_URL) ?>orders.php">Orders</a>
                <a href="<?= e(BASE_URL) ?>customers.php">Customers</a>
                <a href="<?= e(BASE_URL) ?>tailors.php">Tailors</a>
                <a href="<?= e(BASE_URL) ?>users.php">Users</a>
            <?php elseif (Auth::role() === 'customer'): ?>
                <a href="<?= e(BASE_URL) ?>orders.php">My orders</a>
                <a href="<?= e(BASE_URL) ?>measurements.php">Measurements</a>
            <?php else: ?>
                <a href="<?= e(BASE_URL) ?>orders.php">Assigned orders</a>
            <?php endif; ?>
            <form class="nav-form" method="post" action="<?= e(BASE_URL) ?>logout.php">
                <?= csrf_field() ?>
                <button class="nav-link" type="submit">Logout</button>
            </form>
        <?php endif; ?>
    </nav>
</header>
<?php if ($notice = flash()): ?>
    <div class="notice" role="status"><?= e($notice) ?></div>
<?php endif; ?>
