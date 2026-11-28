<?php
require_once __DIR__ . '/../app/Core/bootstrap.php';
$title = 'Services';
require __DIR__ . '/../app/Views/layouts/header.php';
$query = strtolower(trim(request_string($_GET, 'q')));
$services = [
    ['Suits & formalwear', 'Request a made-to-measure suit or formal garment and follow its progress online.', 'Suits & formalwear'],
    ['Everyday garments', 'Submit requests for shirts, trousers, dresses, uniforms and other garments.', 'Everyday garments shirts trousers dresses uniforms'],
    ['Alterations', 'Describe the changes you need and include any relevant fit instructions.', 'Alterations changes fit instructions'],
];
if ($query !== '') {
    $services = array_values(array_filter($services, function ($service) use ($query) {
        return stripos($service[0] . ' ' . $service[2] . ' ' . $service[1], $query) !== false;
    }));
}
?>
<main class="page-wrap">
    <section class="page-heading"><div><p class="eyebrow">Tailoring services</p><h1>Made around your request</h1><p class="muted">Choose a garment or alteration, then include your style notes in the order request.</p></div></section>
    <section class="card-grid">
        <?php if (!$services): ?>
            <div class="empty-state wide">No services match "<strong><?= e($query) ?></strong>".</div>
        <?php else: ?>
            <?php foreach ($services as $index => $service): ?>
                <article class="card"><span class="step"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span><h2><?= e($service[0]) ?></h2><p><?= e($service[1]) ?></p></article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../app/Views/layouts/footer.php'; ?>
