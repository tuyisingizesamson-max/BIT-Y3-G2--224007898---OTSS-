<?php
require_once __DIR__ . '/../app/Core/bootstrap.php';
$title = 'Contact';
require __DIR__ . '/../app/Views/layouts/header.php';
?>
<main class="page-wrap">
    <section class="page-heading"><div><p class="eyebrow">Contact</p><h1>Talk to the tailoring team</h1><p class="muted">For order questions, sign in and open your order details so the team can identify your request.</p></div></section>
    <section class="content-card">
        <div class="detail-grid">
            <div class="detail-item"><span>Phone Number</span><strong><a href="tel:<?= e(BUSINESS_PHONE) ?>"><?= e(BUSINESS_PHONE) ?></a></strong></div>
            <div class="detail-item"><span>Email Address</span><strong><a href="mailto:<?= e(BUSINESS_EMAIL) ?>"><?= e(BUSINESS_EMAIL) ?></a></strong></div>
            <div class="detail-item"><span>Business Location</span><strong><?= e(BUSINESS_ADDRESS) ?></strong></div>
            <div class="detail-item"><span>Working Hours</span><strong><?= e(BUSINESS_WORKING_HOURS) ?></strong></div>
            <div class="detail-item"><span>WhatsApp Link</span><strong><a href="<?= e(BUSINESS_WHATSAPP_URL) ?>" target="_blank" rel="noopener noreferrer">Chat with us on WhatsApp</a></strong></div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/../app/Views/layouts/footer.php'; ?>
