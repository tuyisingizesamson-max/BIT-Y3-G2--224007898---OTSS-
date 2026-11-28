<?php
require_once __DIR__ . '/../app/Core/bootstrap.php';
require_once __DIR__ . '/../app/Core/validator.php';
require_once __DIR__ . '/../app/Models/user.php';
Auth::requireRole('admin');
$model = new User();
$errors = [];
$selectedAction = 'create_customer';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::requireValid($_POST['csrf_token'] ?? null);
    $action = $_POST['action'] ?? '';
    if (in_array($action, ['create_admin', 'create_tailor', 'create_customer'], true)) {
        $selectedAction = $action;
        $name = trim(request_string($_POST, 'full_name'));
        $username = trim(request_string($_POST, 'username'));
        $email = trim(request_string($_POST, 'email'));
        $phone = trim(request_string($_POST, 'phone'));
        $specialization = $action === 'create_tailor' ? trim(request_string($_POST, 'specialization')) : '';
        $password = request_string($_POST, 'password');
        if ($action !== 'create_admin' &&
            ($name === '' || strlen($name) > 120 || $phone === '' || strlen($phone) > 30 ||
                ($action === 'create_tailor' && ($specialization === '' || strlen($specialization) > 120)))) {
            $errors[] = 'Complete all required profile fields within their allowed lengths.';
        }
        if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)) {
            $errors[] = 'Username must be 3-50 characters using letters, numbers, dots, underscores or hyphens.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
            $errors[] = 'Enter a valid email address.';
        }
        if ($action === 'create_admin') {
            $passwordValidator = new Validator();
            $passwordValidator->administratorPassword($password);
            $errors = array_merge($errors, $passwordValidator->getErrors());
        } elseif (strlen($password) < 10) {
            $errors[] = 'Password must be at least 10 characters.';
        }
        if (!$errors) {
            try {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                if ($action === 'create_tailor') {
                    $model->createTailor($username, $email, $passwordHash, $name, $phone, $specialization);
                    flash('Tailor account and profile created.');
                } elseif ($action === 'create_admin') {
                    $model->createAdmin($username, $email, $passwordHash);
                    flash('Administrator account created.');
                } else {
                    $model->createCustomer($username, $email, $passwordHash, $name, $phone);
                    flash('Customer account and profile created.');
                }
                redirect(BASE_URL . ($action === 'create_tailor' ? 'tailors.php' : 'users.php'));
            } catch (PDOException $error) {
                if ($error->getCode() === '23000') {
                    $errors[] = 'That username or email is already in use.';
                } else {
                    throw $error;
                }
            }
        }
    } else {
        http_response_code(403);
        exit('You are not authorized to perform this action.');
    }
}
$users = $model->getAll();
$title = 'Manage users';
require __DIR__ . '/../app/Views/layouts/header.php';
?>
<main class="page-wrap">
    <section class="page-heading"><div><p class="eyebrow">Administration</p><h1>Users</h1><p class="muted">Create and manage administrator, tailor, and customer accounts. All roles sign in from the same login page.</p></div></section>
    <?php if ($errors): ?><div class="form-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <section class="content-card">
        <label for="account-role">Choose the account role</label>
        <select id="account-role" data-account-role-selector>
            <option value="create_customer"<?= $selectedAction === 'create_customer' ? ' selected' : '' ?>>Customer</option>
            <option value="create_tailor"<?= $selectedAction === 'create_tailor' ? ' selected' : '' ?>>Tailor</option>
            <option value="create_admin"<?= $selectedAction === 'create_admin' ? ' selected' : '' ?>>Administrator</option>
        </select>
        <p class="muted">Each role has its own account details and permissions. Only administrators can create these accounts.</p>
    </section>
    <section class="content-card" id="create-admin" data-account-role-form="create_admin"><p class="eyebrow">Administration team</p><h2>Create an administrator account</h2>
        <form method="post"><input type="hidden" name="action" value="create_admin"><?= csrf_field() ?>
            <div class="form-grid">
                <div><label for="admin_username">Username</label><input id="admin_username" name="username" maxlength="50" required></div>
                <div><label for="admin_email">Email</label><input id="admin_email" type="email" name="email" maxlength="254" required></div>
                <div><label for="admin_password">Temporary password (12+ characters, upper/lowercase, number and symbol)</label><input id="admin_password" type="password" name="password" minlength="12" pattern="(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{12,}" title="Use at least 12 characters including uppercase and lowercase letters, a number, and a symbol." autocomplete="new-password" required></div>
            </div><button class="button" type="submit">Create administrator account</button>
        </form>
    </section>
    <section class="content-card" id="create-tailor" data-account-role-form="create_tailor"><p class="eyebrow">New team member</p><h2>Create a tailor account</h2>
        <form method="post"><input type="hidden" name="action" value="create_tailor"><?= csrf_field() ?>
            <div class="form-grid">
                <div><label for="full_name">Full name</label><input id="full_name" name="full_name" maxlength="120" required></div>
                <div><label for="specialization">Specialization</label><input id="specialization" name="specialization" maxlength="120" required></div>
                <div><label for="username">Username</label><input id="username" name="username" maxlength="50" required></div>
                <div><label for="email">Email</label><input id="email" type="email" name="email" maxlength="254" required></div>
                <div><label for="phone">Phone</label><input id="phone" name="phone" maxlength="30" required></div>
                <div><label for="password">Temporary password (10+ characters)</label><input id="password" type="password" name="password" minlength="10" autocomplete="new-password" required></div>
            </div><button class="button" type="submit">Create tailor account</button>
        </form>
    </section>
    <section class="content-card" style="margin-top:24px" data-account-role-form="create_customer"><p class="eyebrow">Customer account</p><h2>Create a customer account</h2>
        <form method="post"><input type="hidden" name="action" value="create_customer"><?= csrf_field() ?>
            <div class="form-grid">
                <div><label for="customer_full_name">Full name</label><input id="customer_full_name" name="full_name" maxlength="120" required></div>
                <div><label for="customer_phone">Phone</label><input id="customer_phone" name="phone" maxlength="30" required></div>
                <div><label for="customer_username">Username</label><input id="customer_username" name="username" maxlength="50" required></div>
                <div><label for="customer_email">Email</label><input id="customer_email" type="email" name="email" maxlength="254" required></div>
                <div><label for="customer_password">Temporary password (10+ characters)</label><input id="customer_password" type="password" name="password" minlength="10" autocomplete="new-password" required></div>
            </div><button class="button" type="submit">Create customer account</button>
        </form>
    </section>
    <section class="content-card" style="margin-top:24px"><div class="section-title"><h2>All accounts</h2><span><?= count($users) ?> total</span></div>
        <div class="table-wrap"><table><thead><tr><th>User</th><th>Email</th><th>Role</th><th>Created</th></tr></thead><tbody>
        <?php foreach ($users as $user): ?><tr><td><?= e($user['username']) ?></td><td><?= e($user['email']) ?></td><td><?= e(ucfirst($user['role'])) ?></td><td><?= e($user['created_at']) ?></td></tr><?php endforeach; ?>
        </tbody></table></div>
    </section>
</main>
<?php require __DIR__ . '/../app/Views/layouts/footer.php'; ?>
