<?php
require_once __DIR__ . '/../app/Core/bootstrap.php';
require_once __DIR__ . '/../app/Core/validator.php';
require_once __DIR__ . '/../app/Models/user.php';
require_once __DIR__ . '/../app/Models/customer.php';
require_once __DIR__ . '/../app/Models/tailor.php';
Auth::requireLogin();
$userModel = new User();
$user = $userModel->getById(Auth::user());
if (!$user) {
    Session::destroy();
    redirect(BASE_URL . 'login.php');
}
$role = Auth::role();
$profileModel = null;
$profile = null;
if ($role === 'customer') {
    $profileModel = new Customer();
    $profile = $profileModel->getByUserId(Auth::user());
} elseif ($role === 'tailor') {
    $profileModel = new Tailor();
    $profile = $profileModel->getByUserId(Auth::user());
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::requireValid($_POST['csrf_token'] ?? null);
    $username = trim(request_string($_POST, 'username'));
    $email = trim(request_string($_POST, 'email'));
    $newPassword = request_string($_POST, 'new_password');
    $confirmPassword = request_string($_POST, 'confirm_password');
    $currentPassword = request_string($_POST, 'current_password');
    if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)) {
        $errors[] = 'Username must be 3-50 characters using letters, numbers, dots, underscores or hyphens.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        $errors[] = 'Enter a valid email address.';
    }
    $fullName = trim(request_string($_POST, 'full_name'));
    $phone = trim(request_string($_POST, 'phone'));
    if ($profile && ($fullName === '' || strlen($fullName) > 120 || $phone === '' || strlen($phone) > 30)) {
        $errors[] = 'Enter a valid name and phone number.';
    }
    if ($newPassword !== '') {
        if (!password_verify($currentPassword, $user['password_hash'])) {
            $errors[] = 'Current password is incorrect.';
        }
        if ($role === 'admin') {
            $passwordValidator = new Validator();
            $passwordValidator->administratorPassword($newPassword);
            $errors = array_merge($errors, $passwordValidator->getErrors());
        } elseif (strlen($newPassword) < 10) {
            $errors[] = 'New password must be at least 10 characters.';
        }
        if (!hash_equals($newPassword, $confirmPassword)) {
            $errors[] = 'New passwords do not match.';
        }
    }
    if (!$errors) {
        try {
            $userModel->updateCredentials(Auth::user(), $username, $email);
            if ($profile) {
                $profileModel->updateProfile($profile[$role === 'customer' ? 'customer_id' : 'tailor_id'], $fullName, $phone);
            }
            if ($newPassword !== '') {
                $userModel->updatePassword(Auth::user(), password_hash($newPassword, PASSWORD_DEFAULT));
                session_regenerate_id(true);
            }
            $_SESSION['username'] = $username;
            flash('Profile updated.');
            redirect(BASE_URL . 'profile.php');
        } catch (PDOException $error) {
            if ($error->getCode() === '23000') {
                $errors[] = 'That username or email is already in use.';
            } else {
                throw $error;
            }
        }
    }
    $user['username'] = $username;
    $user['email'] = $email;
    if ($profile) {
        $profile['full_name'] = $fullName;
        $profile['phone'] = $phone;
    }
}
$title = 'My profile';
require __DIR__ . '/../app/Views/layouts/header.php';
?>
<main class="page-wrap">
    <section class="page-heading"><div><p class="eyebrow">Account settings</p><h1>My profile</h1><p class="muted">Update your account details and password.</p></div></section>
    <?php if ($errors): ?><div class="form-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <section class="content-card">
        <form method="post"><?= csrf_field() ?>
            <div class="form-grid">
                <?php if ($profile): ?><div><label for="full_name">Full name</label><input id="full_name" name="full_name" maxlength="120" required value="<?= e($profile['full_name']) ?>"></div><div><label for="phone">Phone</label><input id="phone" name="phone" maxlength="30" required value="<?= e($profile['phone']) ?>"></div><?php endif; ?>
                <div><label for="username">Username</label><input id="username" name="username" maxlength="50" required value="<?= e($user['username']) ?>"></div>
                <div><label for="email">Email</label><input id="email" type="email" name="email" maxlength="254" required value="<?= e($user['email']) ?>"></div>
            </div>
            <h2 class="form-section-title">Change password (optional)</h2>
            <div class="form-grid">
                <div><label for="current_password">Current password</label><input id="current_password" type="password" name="current_password" autocomplete="current-password"></div>
                <div><label for="new_password">New password (<?= $role === 'admin' ? '12+ characters, upper/lowercase, number and symbol' : '10+ characters' ?>)</label><input id="new_password" type="password" name="new_password" minlength="<?= $role === 'admin' ? 12 : 10 ?>"<?= $role === 'admin' ? ' pattern="(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{12,}" title="Use at least 12 characters including uppercase and lowercase letters, a number, and a symbol."' : '' ?> autocomplete="new-password"></div>
                <div><label for="confirm_password">Confirm new password</label><input id="confirm_password" type="password" name="confirm_password" minlength="<?= $role === 'admin' ? 12 : 10 ?>" autocomplete="new-password"></div>
            </div>
            <button class="button" type="submit">Save profile</button>
        </form>
    </section>
</main>
<?php require __DIR__ . '/../app/Views/layouts/footer.php'; ?>
