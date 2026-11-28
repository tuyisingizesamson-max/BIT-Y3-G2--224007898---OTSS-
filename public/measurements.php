<?php
require_once __DIR__ . '/../app/Core/bootstrap.php';
require_once __DIR__ . '/../app/Models/customer.php';
Auth::requireRole('customer');
$customerModel = new Customer();
$customer = $customerModel->getByUserId(Auth::user());
if (!$customer) {
    http_response_code(403);
    exit('Customer profile is not available.');
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::requireValid($_POST['csrf_token'] ?? null);
    $name = trim(request_string($_POST, 'full_name'));
    $phone = trim(request_string($_POST, 'phone'));
    $measurements = trim(request_string($_POST, 'measurements'));
    if ($name === '' || strlen($name) > 120) {
        $errors[] = 'Enter a name of 1 to 120 characters.';
    }
    if ($phone === '' || strlen($phone) > 30) {
        $errors[] = 'Enter a phone number of 1 to 30 characters.';
    }
    if (strlen($measurements) > 10000) {
        $errors[] = 'Measurement notes must be 10,000 characters or fewer.';
    }
    if (!$errors) {
        $customerModel->updateProfile($customer['customer_id'], $name, $phone);
        $customerModel->updateMeasurements($customer['customer_id'], $measurements);
        flash('Your profile and measurements have been saved.');
        redirect(BASE_URL . 'measurements.php');
    }
    $customer['full_name'] = $name;
    $customer['phone'] = $phone;
    $customer['measurements'] = $measurements;
}
$title = 'My measurements';
require __DIR__ . '/../app/Views/layouts/header.php';
?>
<main class="page-wrap">
    <section class="page-heading"><div><p class="eyebrow">Your fit profile</p><h1>Measurements</h1><p class="muted">Record your measurements and any fit notes in centimetres.</p></div></section>
    <section class="content-card">
        <p>For the best fit, use a soft tape measure and keep it comfortably snug, not tight. Ask someone to help where needed.</p>
        <?php if ($errors): ?><div class="form-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <form method="post">
            <?= csrf_field() ?>
            <div class="form-grid">
                <div><label for="full_name">Full name</label><input id="full_name" name="full_name" maxlength="120" required value="<?= e($customer['full_name']) ?>"></div>
                <div><label for="phone">Phone</label><input id="phone" name="phone" maxlength="30" required value="<?= e($customer['phone']) ?>"></div>
                <div class="wide"><label for="measurements">Measurements and fit notes</label><textarea id="measurements" name="measurements" maxlength="10000" rows="8"><?= e($customer['measurements'] ?? '') ?></textarea></div>
            </div>
            <button class="button" type="submit">Save measurements</button>
        </form>
    </section>
</main>
<?php require __DIR__ . '/../app/Views/layouts/footer.php'; ?>
