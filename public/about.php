<?php
require_once __DIR__ . '/../app/Core/bootstrap.php';
$title = 'About';
require __DIR__ . '/../app/Views/layouts/header.php';
?>
<main class="page-wrap">
    <section class="page-heading"><div><p class="eyebrow">About</p><h1>Personal fit, clearer progress</h1><p class="muted"><?= e(BUSINESS_NAME) ?> helps customers submit garment requests, keep measurements together and follow tailoring progress from review to delivery.</p></div></section>
    <section class="content-card"><h2>How we work</h2><p>Customers create a private account and submit a garment request. An administrator reviews the request, confirms its amount and assigns a tailor. Tailors can see measurements only for jobs assigned to them, and customers can follow their own order status.</p><p>The confirmed order amount is a price quote; payment collection and payment status tracking are not part of this version.</p></section>
</main>
<?php require __DIR__ . '/../app/Views/layouts/footer.php'; ?>
