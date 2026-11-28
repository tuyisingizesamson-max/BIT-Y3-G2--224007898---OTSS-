<?php
require_once __DIR__ . '/../app/Core/bootstrap.php';
require_once __DIR__ . '/../app/Models/order.php';
require_once __DIR__ . '/../app/Models/customer.php';
require_once __DIR__ . '/../app/Models/tailor.php';

Auth::requireAnyRole(['admin', 'customer', 'tailor']);
$orderModel = new Order();
$customerModel = new Customer();
$tailorModel = new Tailor();
$role = Auth::role();
$customer = $role === 'customer' ? $customerModel->getByUserId(Auth::user()) : null;
$tailor = $role === 'tailor' ? $tailorModel->getByUserId(Auth::user()) : null;
if (($role === 'customer' && !$customer) || ($role === 'tailor' && !$tailor)) {
    http_response_code(403);
    exit('Your account profile is not available.');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$action = $_GET['action'] ?? '';
$errors = [];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::requireValid($_POST['csrf_token'] ?? null);
    $postedId = filter_var($_POST['order_id'] ?? null, FILTER_VALIDATE_INT);
    $postedAction = $_POST['action'] ?? '';
    $saved = false;

    if ($postedAction === 'create' && in_array($role, ['customer', 'admin'], true)) {
        $customerId = $role === 'customer'
            ? $customer['customer_id']
            : filter_var($_POST['customer_id'] ?? null, FILTER_VALIDATE_INT);
        $garment = trim(request_string($_POST, 'garment_type'));
        $dueDate = trim(request_string($_POST, 'due_date'));
        $date = DateTime::createFromFormat('!Y-m-d', $dueDate);
        if (!$customerId || ($role === 'admin' && !$customerModel->getById($customerId))) {
            $errors[] = 'Select a valid customer.';
        }
        if ($garment === '' || strlen($garment) > 100) {
            $errors[] = 'Garment type is required and must be 100 characters or fewer.';
        }
        if (!$date || $date->format('Y-m-d') !== $dueDate || $dueDate < date('Y-m-d')) {
            $errors[] = 'Choose a valid due date that is today or later.';
        }
        if (!$errors) {
            $orderModel->create($customerId, $garment, $dueDate);
            flash('Order created and awaiting review.');
            redirect(BASE_URL . 'orders.php');
        }
        $action = 'create';
    } elseif ($postedId && $postedAction === 'assign' && $role === 'admin') {
        $tailorId = filter_var($_POST['tailor_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$tailorId || !$orderModel->assign($postedId, $tailorId)) {
            $errors[] = 'This order could not be assigned. It may no longer be pending or the tailor profile may be unavailable.';
        } else {
            flash('Order assigned successfully.');
            redirect(BASE_URL . 'orders.php?id=' . $postedId);
        }
    } elseif ($postedId && $postedAction === 'update' && $role === 'admin') {
        $garment = trim(request_string($_POST, 'garment_type'));
        $amount = trim(request_string($_POST, 'amount'));
        $dueDate = trim(request_string($_POST, 'due_date'));
        $date = DateTime::createFromFormat('!Y-m-d', $dueDate);
        if ($garment === '' || strlen($garment) > 100) {
            $errors[] = 'Enter a garment type of 100 characters or fewer.';
        }
        if ($amount !== '' && (!is_numeric($amount) || (float) $amount < 0 || (float) $amount > 99999999.99)) {
            $errors[] = 'Amount must be zero or a positive amount up to 99,999,999.99.';
        }
        if (!$date || $date->format('Y-m-d') !== $dueDate || $dueDate < date('Y-m-d')) {
            $errors[] = 'Enter a valid due date that is today or later.';
        }
        if (!$errors && $orderModel->updateAdmin($postedId, $garment, $amount, $dueDate)) {
            flash('Order details saved.');
            redirect(BASE_URL . 'orders.php?id=' . $postedId);
        }
        if (!$errors) {
            $errors[] = 'This order can no longer be edited.';
        }
    } elseif ($postedId && $postedAction === 'status') {
        $newStatus = request_string($_POST, 'status');
        if ($orderModel->updateStatus($postedId, $newStatus, $role, Auth::user())) {
            flash('Order status updated.');
            redirect(BASE_URL . 'orders.php?id=' . $postedId);
        }
        $errors[] = $role === 'admin' && $newStatus === 'Assigned'
            ? 'Assign a tailor to this order before changing its status to Assigned.'
            : 'That status change is not available for this order or your role.';
    } else {
        http_response_code(403);
        exit('You are not authorized to perform this action.');
    }
}

if ($action === 'create') {
    Auth::requireAnyRole(['admin', 'customer']);
    $customers = $role === 'admin' ? $customerModel->getAll() : [];
    $title = 'Place an order';
    require __DIR__ . '/../app/Views/layouts/header.php';
    ?>
    <main class="page-wrap">
        <section class="page-heading"><div><p class="eyebrow">New request</p><h1>Place an order</h1><p class="muted">A team member will review your request and confirm the price.</p></div></section>
        <section class="content-card">
            <?php if ($errors): ?><div class="form-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
            <?php if ($role === 'customer' || $customers): ?>
            <form method="post">
                <?= csrf_field() ?><input type="hidden" name="action" value="create">
                <?php if ($role === 'admin'): ?><label for="customer_id">Customer</label><select id="customer_id" name="customer_id" required><option value="">Choose customer</option><?php foreach ($customers as $row): ?><option value="<?= (int) $row['customer_id'] ?>"><?= e($row['full_name']) ?> &bull; <?= e($row['phone']) ?></option><?php endforeach; ?></select><?php endif; ?>
                <div class="form-grid">
                    <div><label for="garment_type">Garment type</label><input id="garment_type" name="garment_type" maxlength="100" required placeholder="e.g. suit, dress, shirt"></div>
                    <div><label for="due_date">Requested due date</label><input id="due_date" type="date" name="due_date" min="<?= e(date('Y-m-d')) ?>" required></div>
                </div>
                <button class="button" type="submit">Submit request</button>
                <a class="button button-light" href="<?= e(dashboard_url()) ?>">Cancel</a>
            </form>
            <?php else: ?><p class="empty-state">Create a customer profile before creating an order.</p><?php endif; ?>
        </section>
    </main>
    <?php
    require __DIR__ . '/../app/Views/layouts/footer.php';
    exit;
}

if ($id) {
    $order = $orderModel->getById($id);
    if (!$order) {
        http_response_code(404);
        exit('Order not found.');
    }
    if (($role === 'customer' && (int) $order['customer_id'] !== (int) $customer['customer_id']) ||
        ($role === 'tailor' && (int) $order['tailor_id'] !== (int) $tailor['tailor_id'])) {
        http_response_code(403);
        exit('You are not authorized to view this order.');
    }
    $tailors = $role === 'admin' && $order['status'] === 'Pending' ? $tailorModel->getAssignable() : [];
    $steps = ['Pending', 'Assigned', 'In Progress', 'Completed', 'Delivered'];
    $currentStep = array_search($order['status'], $steps, true);
    $title = 'Order #' . $id;
    require __DIR__ . '/../app/Views/layouts/header.php';
    ?>
    <main class="page-wrap">
        <section class="page-heading"><div><p class="eyebrow">Order tracking</p><h1>Order #<?= (int) $order['order_id'] ?></h1><p class="muted"><?= e($order['garment_type']) ?></p></div><a class="button button-light" href="<?= e(BASE_URL) ?>orders.php">Back to orders</a></section>
        <?php if ($errors): ?><div class="form-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <section class="content-card">
            <div class="detail-grid">
                <div class="detail-item"><span>Status</span><strong><span class="badge"><?= e($order['status']) ?></span></strong></div>
                <div class="detail-item"><span>Due date</span><strong><?= e($order['due_date']) ?></strong></div>
                <div class="detail-item"><span>Customer</span><strong><?= e($order['customer_name']) ?></strong></div>
                <div class="detail-item"><span>Assigned tailor</span><strong><?= e($order['tailor_name'] ?: 'Not assigned yet') ?></strong></div>
                <div class="detail-item"><span>Confirmed amount</span><strong><?= $order['amount'] === null ? 'Awaiting confirmation' : e(number_format((float) $order['amount'], 2)) ?></strong></div>
            </div>
            <?php if ($order['status'] === 'Cancelled'): ?><p class="progress-track"><span class="progress-step done">Cancelled</span></p>
            <?php else: ?><div class="progress-track" aria-label="Order progress"><?php foreach ($steps as $index => $step): ?><span class="progress-step <?= $currentStep !== false && $index < $currentStep ? 'done' : ($index === $currentStep ? 'current' : '') ?>"<?= $index === $currentStep ? ' aria-current="step"' : '' ?>><?= e($step) ?></span><?php endforeach; ?></div><?php endif; ?>
            <p class="muted status-help">Progress stages are indicators, not buttons. Available status changes depend on your role and the current order status.</p>

            <?php if ($role === 'admin' && $tailors): ?>
                <h2>Assign tailor</h2>
                <form class="inline-form" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="assign"><input type="hidden" name="order_id" value="<?= (int) $id ?>"><div><label for="tailor_id">Available tailor</label><select id="tailor_id" name="tailor_id" required><option value="">Choose tailor</option><?php foreach ($tailors as $person): ?><option value="<?= (int) $person['tailor_id'] ?>"><?= e($person['full_name']) ?> &bull; <?= e($person['specialization']) ?></option><?php endforeach; ?></select></div><button class="button" type="submit">Assign order</button></form>
            <?php endif; ?>

            <?php if ($role === 'admin' && !in_array($order['status'], ['Delivered', 'Cancelled'], true)): ?>
                <h2 class="form-section-title">Edit order</h2>
                <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="update"><input type="hidden" name="order_id" value="<?= (int) $id ?>">
                    <div class="form-grid"><div><label for="edit_garment">Garment type</label><input id="edit_garment" name="garment_type" maxlength="100" required value="<?= e($order['garment_type']) ?>"></div><div><label for="edit_amount">Confirmed amount</label><input id="edit_amount" type="number" step="0.01" min="0" name="amount" value="<?= e($order['amount'] ?? '') ?>" placeholder="Set after review"></div><div><label for="edit_due_date">Due date</label><input id="edit_due_date" type="date" name="due_date" required value="<?= e($order['due_date']) ?>"></div></div><button class="button" type="submit">Save order</button>
                </form>
            <?php endif; ?>

            <?php
            $nextStatuses = [];
            if ($role === 'tailor' && $order['status'] === 'Assigned') $nextStatuses = ['In Progress'];
            if ($role === 'tailor' && $order['status'] === 'In Progress') $nextStatuses = ['Completed'];
            if ($role === 'admin') {
                $nextStatuses = array_values(array_diff(
                    ['Pending', 'Assigned', 'In Progress', 'Completed', 'Delivered', 'Cancelled'],
                    [$order['status']]
                ));
            }
            if ($role === 'customer' && in_array($order['status'], ['Pending', 'Assigned'], true)) $nextStatuses = ['Cancelled'];
            ?>
            <?php if ($nextStatuses): ?>
                <?php if ($role === 'admin'): ?><p class="muted status-help">You can set any status when needed. Assign a tailor before setting the status to Assigned. Setting the status to Pending clears the current tailor assignment.</p>
                <?php elseif ($role === 'tailor'): ?><p class="muted status-help">As the assigned tailor, choose the next work stage when you are ready.</p>
                <?php elseif ($role === 'customer'): ?><p class="muted status-help">You can cancel this order while it is Pending or Assigned.</p><?php endif; ?>
                <form class="inline-form status-form" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="status"><input type="hidden" name="order_id" value="<?= (int) $id ?>"><div><label for="status"><?= $role === 'admin' ? 'Set order status' : 'Available next status' ?></label><select id="status" name="status"><?php foreach ($nextStatuses as $status): ?><option value="<?= e($status) ?>"><?= e($status) ?></option><?php endforeach; ?></select></div><button class="button" type="submit">Update status</button></form>
            <?php endif; ?>

            <?php if (in_array($role, ['admin', 'tailor'], true)): ?>
                <h2 class="form-section-title">Customer contact and measurements</h2>
                <div class="detail-grid"><div class="detail-item"><span>Phone</span><strong><?= e($order['customer_phone']) ?></strong></div>
                    <div class="detail-item wide"><span>Measurements and fit notes</span><strong><?= $order['measurements'] ? nl2br(e($order['measurements'])) : 'Not provided' ?></strong></div>
                </div>
            <?php endif; ?>
        </section>
    </main>
    <?php
    require __DIR__ . '/../app/Views/layouts/footer.php';
    exit;
}

if ($role === 'admin') {
    $orders = $orderModel->getAll();
} elseif ($role === 'customer') {
    $orders = $orderModel->getForCustomer($customer['customer_id']);
} else {
    $orders = $orderModel->getForTailor($tailor['tailor_id']);
}
$orderStatuses = ['Pending', 'Assigned', 'In Progress', 'Completed', 'Delivered', 'Cancelled'];
$filterStatus = $role === 'admin' ? request_string($_GET, 'status') : '';
$filterIsValid = $filterStatus === '' || in_array($filterStatus, $orderStatuses, true);
if ($role === 'admin' && $filterIsValid && $filterStatus !== '') {
    $orders = array_values(array_filter($orders, static function ($order) use ($filterStatus) {
        return $order['status'] === $filterStatus;
    }));
}
$title = $role === 'customer' ? 'My orders' : ($role === 'tailor' ? 'Assigned orders' : 'Manage orders');
require __DIR__ . '/../app/Views/layouts/header.php';
?>
<main class="page-wrap">
    <section class="page-heading"><div><p class="eyebrow"><?= $role === 'admin' ? 'Administration' : 'Order tracking' ?></p><h1><?= e($title) ?></h1><p class="muted">Review order details and follow each job through its current stage.</p></div>
        <?php if (in_array($role, ['admin', 'customer'], true)): ?><a class="button" href="<?= e(BASE_URL) ?>orders.php?action=create">Place an order</a><?php endif; ?>
    </section>
    <section class="content-card">
        <?php if ($role === 'admin'): ?>
            <form class="inline-form order-filter" method="get">
                <div><label for="status-filter">Filter by status</label><select id="status-filter" name="status"><option value="">All statuses</option><?php foreach ($orderStatuses as $status): ?><option value="<?= e($status) ?>"<?= $filterStatus === $status ? ' selected' : '' ?>><?= e($status) ?></option><?php endforeach; ?></select></div>
                <button class="button" type="submit">Show orders</button>
            </form>
            <?php if (!$filterIsValid): ?><p class="form-error" role="alert">Choose a valid order status filter.</p><?php endif; ?>
        <?php endif; ?>
        <?php if (!$orders): ?><p class="empty-state">No orders to show yet.</p>
        <?php else: ?><div class="table-wrap"><table><thead><tr><th>Order</th><?php if ($role !== 'customer'): ?><th>Customer</th><?php endif; ?><?php if ($role !== 'tailor'): ?><th>Tailor</th><?php endif; ?><th>Garment</th><th>Amount</th><th>Due</th><th>Status</th><th></th></tr></thead><tbody>
        <?php foreach ($orders as $row): ?><tr><td>#<?= (int) $row['order_id'] ?></td><?php if ($role !== 'customer'): ?><td><?= e($row['customer_name']) ?></td><?php endif; ?><?php if ($role !== 'tailor'): ?><td><?= e($row['tailor_name'] ?: 'Unassigned') ?></td><?php endif; ?><td><?= e($row['garment_type']) ?></td><td><?= $row['amount'] === null ? 'Pending' : e(number_format((float) $row['amount'], 2)) ?></td><td><?= e($row['due_date']) ?></td><td><span class="badge"><?= e($row['status']) ?></span></td><td><a href="<?= e(BASE_URL) ?>orders.php?id=<?= (int) $row['order_id'] ?>">Details</a></td></tr><?php endforeach; ?>
        </tbody></table></div><?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../app/Views/layouts/footer.php'; ?>
