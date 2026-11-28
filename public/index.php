<?php
require_once __DIR__ . '/../app/Core/bootstrap.php';
if (Auth::check() && Auth::role() !== 'admin') {
    redirect(dashboard_url());
}
$galleryImages = [
    ['path' => 'assets/images/nitwe tubambika.png', 'alt' => 'Examples of formal tailoring and bridalwear'],
    ['path' => 'assets/images/turabinoza .jpg', 'alt' => 'A tailor reviewing a fitted suit'],
    ['path' => 'assets/images/urabona ko kameze neza.png', 'alt' => 'A tailor helping a customer select fabric'],
];
$uploadedGalleryDirectory = __DIR__ . '/assets/images/gallery';
if (is_dir($uploadedGalleryDirectory)) {
    $uploadedGalleryImages = glob($uploadedGalleryDirectory . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE);
    if ($uploadedGalleryImages === false) {
        throw new RuntimeException('Unable to read the homepage gallery.');
    }
    sort($uploadedGalleryImages, SORT_STRING);
    foreach ($uploadedGalleryImages as $uploadedGalleryImage) {
        $galleryImages[] = [
            'path' => 'assets/images/gallery/' . basename($uploadedGalleryImage),
            'alt' => 'Tailoring work photo',
        ];
    }
}
$isGalleryAdmin = Auth::check() && Auth::role() === 'admin';
$title = 'Made for you';
require __DIR__ . '/../app/Views/layouts/header.php';
?>
<main>
    <section class="hero">
        <p class="eyebrow"><?= e(BUSINESS_NAME) ?></p>
        <h1>Professional tailoring,<br><span>made to fit you.</span></h1>
        <p>Share your style, save your measurements, and follow every garment from request to delivery.</p>
        <div class="actions">
            <a class="button" href="<?= e(BASE_URL) ?>register.php">Get started</a>
            <a class="button button-light" href="<?= e(BASE_URL) ?>login.php">Sign in</a>
        </div>
        <div class="home-gallery<?= $isGalleryAdmin ? ' home-gallery--admin' : '' ?>" id="home-gallery" role="group" aria-label="Examples of our tailoring work">
            <div class="home-gallery-grid" aria-label="Examples of our tailoring work">
                <?php foreach ($galleryImages as $galleryImage): ?>
                    <?php
                    $galleryPath = strpos($galleryImage['path'], 'assets/images/gallery/') === 0
                        ? 'assets/images/gallery/' . rawurlencode(basename($galleryImage['path']))
                        : 'assets/images/' . rawurlencode(basename($galleryImage['path']));
                    ?>
                    <figure class="home-gallery-item">
                        <img src="<?= e(BASE_URL . $galleryPath) ?>" alt="<?= e($galleryImage['alt']) ?>">
                    </figure>
                <?php endforeach; ?>
            </div>
            <?php if ($isGalleryAdmin): ?>
                <aside class="gallery-upload-card">
                    <p class="eyebrow">Admin tools</p>
                    <h2>Add a photo</h2>
                    <p class="gallery-upload-help">Add a tailoring photo to the homepage gallery.</p>
                    <form class="gallery-upload-form" action="<?= e(BASE_URL) ?>gallery-upload.php" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <label for="gallery-photo">Choose an image</label>
                        <input id="gallery-photo" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp" required>
                        <p class="gallery-upload-help">JPG, PNG or WebP; maximum 5 MB.</p>
                        <button class="button" type="submit">Upload photo</button>
                    </form>
                </aside>
            <?php endif; ?>
        </div>
    </section>
    <section class="section" aria-labelledby="role-login-heading">
        <p class="eyebrow">Choose your workspace</p>
        <h2 id="role-login-heading">Sign in by role</h2>
        <div class="card-grid">
            <article class="card">
                <h3>Customer</h3>
                <p>Manage your profile, place orders, and follow order progress.</p>
                <a class="button" href="<?= e(BASE_URL) ?>login.php?role=customer">Customer sign in</a>
            </article>
            <article class="card">
                <h3>Tailor</h3>
                <p>View your assigned orders and update their work status.</p>
                <a class="button" href="<?= e(BASE_URL) ?>login.php?role=tailor">Tailor sign in</a>
            </article>
            <article class="card">
                <h3>Administrator</h3>
                <p>Manage customers, tailors, orders, and assignments.</p>
                <a class="button" href="<?= e(BASE_URL) ?>login.php?role=admin">Administrator sign in</a>
            </article>
        </div>
    </section>
    <section class="section" id="how-it-works">
        <p class="eyebrow">Simple from start to finish</p>
        <h2>How it works</h2>
        <div class="card-grid">
            <article class="card"><span class="step">01</span><h3>Create your account</h3><p>Keep your profile and measurements in one place.</p></article>
            <article class="card"><span class="step">02</span><h3>Request a garment</h3><p>Tell us what you want and when you need it.</p></article>
            <article class="card"><span class="step">03</span><h3>Track the progress</h3><p>See assignment, tailoring, completion and delivery updates.</p></article>
        </div>
    </section>
    <section class="section service-section" id="services">
        <p class="eyebrow">Made around your needs</p>
        <h2>From everyday alterations to special occasions</h2>
        <p>Shirts, trousers, dresses, suits, uniforms and thoughtful alterations. Place a request online and our team will follow up with the right fit.</p>
    </section>
</main>
<?php require __DIR__ . '/../app/Views/layouts/footer.php'; ?>
