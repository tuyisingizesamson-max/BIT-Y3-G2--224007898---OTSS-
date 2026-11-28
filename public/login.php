<?php

require_once __DIR__ . '/../app/Core/bootstrap.php';
require_once __DIR__ . '/../app/controllers/authcontroller.php';

// Redirect authenticated users to their dashboards.
if (Auth::check()) {
    redirect(dashboard_url());
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Verify CSRF token.
    Csrf::requireValid($_POST['csrf_token'] ?? null);

    $controller = new AuthController();

    if (
        !is_string($_POST['login'] ?? null) ||
        !is_string($_POST['password'] ?? null)
    ) {

        $error = 'The username, email or password is incorrect.';

    } elseif (
        $controller->login(
            $_POST['login'],
            $_POST['password']
        )
    ) {

        redirect(dashboard_url());

    } else {

        $error = 'The username, email or password is incorrect.';

    }
}

$title = 'Sign in';

require __DIR__ . '/../app/views/layouts/header.php';

?>

<main class="auth-wrap">

    <section class="auth-card">

        <p class="eyebrow">We are delighted to welcome you once again!</p>

        <h1>Sign in to your account</h1>

        <p class="muted">
            Sign in with your account details.
            You will be sent to the correct workspace automatically.
        </p>

        <?php if ($error !== ''): ?>

            <p class="form-error" role="alert">
                <?= e($error) ?>
            </p>

        <?php endif; ?>

        <form method="post">

            <?= csrf_field() ?>

            <label for="login">
                Email or username
            </label>

            <input
                id="login"
                name="login"
                autocomplete="username"
                placeholder="Email or username"
                required
                value="<?= e($_POST['login'] ?? '') ?>"
            >

            <label for="password">
                Password
            </label>

            <input
                id="password"
                type="password"
                name="password"
                autocomplete="current-password"
                required
            >

            <button class="button full-width" type="submit">
                Sign in
            </button>

        </form>

        <p class="auth-foot">
            New here?
            <a href="<?= e(BASE_URL) ?>register.php">
                Create an account
            </a>
        </p>

        <p class="auth-foot">
            Public registration is for customers.
            Tailor and administrator accounts are created by an administrator.
        </p>

    </section>

</main>

<?php require __DIR__ . '/../app/views/layouts/footer.php'; ?>