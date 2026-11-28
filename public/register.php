<?php
require_once __DIR__ . '/../app/Core/bootstrap.php';
require_once __DIR__ . '/../app/controllers/Authcontroller.php';

if (Auth::check()) {
    redirect(dashboard_url());
}
$registrationRole = is_string($_GET['role'] ?? null) &&
    in_array($_GET['role'], ['customer', 'tailor', 'admin'], true)
    ? $_GET['role']
    : 'customer';
$errors = [];
$values = ['full_name' => '', 'username' => '', 'email' => '', 'phone' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::requireValid($_POST['csrf_token'] ?? null);
    foreach ($values as $key => $unused) {
        $values[$key] = trim(request_string($_POST, $key));
    }
    $controller = new AuthController();
    $result = $controller->register($_POST);
    if ($result === true) {
        flash('Your account is ready. Sign in to continue.');
        redirect(BASE_URL . 'login.php');
    }
    $errors = $result;
}
$title = 'Create an account';
require __DIR__ . '/../app/Views/layouts/header.php';
?>
<main class="auth-wrap">
    <section class="auth-card">
        <p class="eyebrow">Choose account type</p>
        <h1>Create an account</h1>
        <div class="actions" role="group" aria-label="Choose an account type">
            <a class="button<?= $registrationRole === 'customer' ? '' : ' button-light' ?>" href="<?= e(BASE_URL) ?>register.php?role=customer">Customer</a>
            <a class="button<?= $registrationRole === 'tailor' ? '' : ' button-light' ?>" href="<?= e(BASE_URL) ?>register.php?role=tailor">Tailor</a>
            <a class="button<?= $registrationRole === 'admin' ? '' : ' button-light' ?>" href="<?= e(BASE_URL) ?>register.php?role=admin">Administrator</a>
        </div>
        <?php if ($errors): ?>
            <div class="form-error" role="alert">
                <ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>
        <?php if ($registrationRole === 'customer'): ?>
            <p class="muted">Create a customer account to manage your profile, measurements, and orders.</p>
            <form method="post" novalidate>
                <?= csrf_field() ?>
                <p class="js-validation-error" role="alert" hidden></p>
                <label for="full_name">Full name</label>
                <input id="full_name" name="full_name" maxlength="120" autocomplete="name" required value="<?= e($values['full_name']) ?>">
                <label for="username">Username</label>
                <input id="username" name="username" maxlength="50" autocomplete="username" required value="<?= e($values['username']) ?>">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" maxlength="254" autocomplete="email" required value="<?= e($values['email']) ?>">
                <label for="phone">Phone</label>
                <input id="phone" type="tel" name="phone" maxlength="30" autocomplete="tel" required value="<?= e($values['phone']) ?>">
                <label for="password">Password (at least 10 characters)</label>
                <input id="password" type="password" name="password" minlength="10" autocomplete="new-password" required>
                <label for="confirm_password">Confirm password</label>
                <input id="confirm_password" type="password" name="confirm_password" minlength="10" autocomplete="new-password" required>
                <button class="button full-width" type="submit">Create customer account</button>
            </form>
            <p class="auth-foot">Already registered? <a href="<?= e(BASE_URL) ?>login.php?role=customer">Sign in as a customer</a></p>
        <?php elseif ($registrationRole === 'tailor'): ?>
            <p class="muted">Tailor accounts and profiles are created by an administrator. Ask your administrator to create your account, then sign in with the credentials they provide.</p>
            <a class="button full-width" href="<?= e(BASE_URL) ?>login.php?role=tailor">Sign in as a tailor</a>
        <?php else: ?>
            <p class="muted">Administrator accounts are created by an existing administrator. The first administrator must be created by the system owner using the protected setup command.</p>
            <a class="button full-width" href="<?= e(BASE_URL) ?>login.php?role=admin">Sign in as an administrator</a>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../app/Views/layouts/footer.php'; ?>
