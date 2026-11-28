<?php
require_once __DIR__ . '/../app/Core/bootstrap.php';
require_once __DIR__ . '/../app/Models/customer.php';
Auth::requireRole('admin');
$model = new Customer();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::requireValid($_POST['csrf_token'] ?? null);
    $id = filter_var($_POST['customer_id'] ?? null, FILTER_VALIDATE_INT);
    $customer = $id ? $model->getById($id) : false;
    if (!$customer) {
        http_response_code(404);
        exit('Customer not found.');
    }

    $name = trim(request_string($_POST, 'full_name'));
    $phone = trim(request_string($_POST, 'phone'));
    $measurements = trim(request_string($_POST, 'measurements'));
    if ($name === '' || strlen($name) > 120 || $phone === '' || strlen($phone) > 30) {
        $errors[] = 'Enter a valid name and phone number.';
    }
    if (strlen($measurements) > 10000) {
        $errors[] = 'Measurement notes must be 10,000 characters or fewer.';
    }
    if (!$errors) {
        $model->updateProfile($id, $name, $phone);
        $model->updateMeasurements($id, $measurements);
        flash('Customer profile updated.');
        redirect(BASE_URL . 'customers.php?id=' . $id);
    }
    $customer['full_name'] = $name;
    $customer['phone'] = $phone;
    $customer['measurements'] = $measurements;
} elseif ($id) {
    $customer = $model->getById($id);
    if (!$customer) {
        http_response_code(404);
        exit('Customer not found.');
    }
}

$title = $id ? 'Customer profile' : 'Manage customers';
require __DIR__ . '/../app/Views/layouts/header.php';
?>
<main class="page-wrap">
    <section class="page-heading"><div><p class="eyebrow">Administration</p><h1><?= $id ? 'Customer profile' : 'Customers' ?></h1><p class="muted"><?= $id ? 'Review and update profile details and measurement notes.' : 'Search registered customers and manage their measurements.' ?></p></div><?php if ($id): ?><a class="button button-light" href="<?= e(BASE_URL) ?>customers.php">All customers</a><?php endif; ?></section>
    <?php if ($errors): ?><div class="form-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <?php if ($id): ?>
        <section class="content-card">
            <form method="post"><?= csrf_field() ?><input type="hidden" name="customer_id" value="<?= (int) $customer['customer_id'] ?>">
                <div class="form-grid">
                    <div><label for="full_name">Full name</label><input id="full_name" name="full_name" maxlength="120" required value="<?= e($customer['full_name']) ?>"></div>
                    <div><label for="phone">Phone</label><input id="phone" name="phone" maxlength="30" required value="<?= e($customer['phone']) ?>"></div>
                    <div class="wide"><label for="measurements">Measurements and fit notes</label><textarea id="measurements" name="measurements" maxlength="10000" rows="8"><?= e($customer['measurements'] ?? '') ?></textarea></div>
                </div>
                <button class="button" type="submit">Save customer profile</button>
            </form>
        </section>
    <?php else: ?>
        <section class="content-card">
            <label for="customer-search">Search by name or phone</label>
            <input id="customer-search" type="search" data-search-url="<?= e(BASE_URL) ?>api/customers/search.php" placeholder="Type at least 2 characters">
            <p id="search-message" class="muted" aria-live="polite"></p>
            <div class="table-wrap"><table><thead><tr><th>Name</th><th>Phone</th><th></th></tr></thead><tbody id="customer-results">
            <?php foreach ($model->getAll() as $row): ?><tr><td><?= e($row['full_name']) ?></td><td><?= e($row['phone']) ?></td><td><a href="<?= e(BASE_URL) ?>customers.php?id=<?= (int) $row['customer_id'] ?>">View / edit</a></td></tr><?php endforeach; ?>
            </tbody></table></div>
        </section>
        <script src="<?= e(BASE_URL) ?>assets/js/search.js" defer></script>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../app/Views/layouts/footer.php'; ?>
