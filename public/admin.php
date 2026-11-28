<?php
require_once __DIR__ . '/../app/Core/bootstrap.php';
require_once __DIR__ . '/../app/Models/user.php';
require_once __DIR__ . '/../app/Models/customer.php';
require_once __DIR__ . '/../app/Models/tailor.php';
require_once __DIR__ . '/../app/Models/order.php';
Auth::requireRole('admin');
$users = new User();
$customers = new Customer();
$tailors = new Tailor();
$orders = new Order();
$recentOrders = array_slice($orders->getAll(), 0, 8);
$orderStatuses = ['Pending', 'Assigned', 'In Progress', 'Completed', 'Delivered', 'Cancelled'];
$statusCounts = [];
foreach ($orderStatuses as $status) {
    $statusCounts[$status] = $orders->countByStatus($status);
}
$title = 'Admin dashboard';
require __DIR__ . '/../app/Views/layouts/header.php';
?>
<main class="page-wrap">
    <section class="page-heading"><div><p class="eyebrow">Administration</p><h1>System overview</h1><p class="muted">Manage people, assignments and order progress.</p></div><a class="button" href="<?= e(BASE_URL) ?>orders.php?action=create">Create order</a></section>
    <section class="stats-grid">
        <a class="stat-card stat-link" href="<?= e(BASE_URL) ?>users.php"><span>Users</span><strong><?= $users->countAll() ?></strong></a>
        <a class="stat-card stat-link" href="<?= e(BASE_URL) ?>customers.php"><span>Customers</span><strong><?= $customers->countAll() ?></strong></a>
        <a class="stat-card stat-link" href="<?= e(BASE_URL) ?>tailors.php"><span>Tailors</span><strong><?= $tailors->countAll() ?></strong></a>
        <a class="stat-card stat-link" href="<?= e(BASE_URL) ?>orders.php"><span>Active orders</span><strong><?= $orders->countAll() - $orders->countByStatus('Delivered') - $orders->countByStatus('Cancelled') ?></strong></a>
        <a class="stat-card"><span>Overdue</span><strong><?= $orders->countOverdue() ?></strong></a>
        <a class="stat-card"><span>Due in 3 days</span><strong><?= $orders->countDueSoon() ?></strong></a>
    </section>
    <section class="content-card status-summary">
        <div class="section-title"><div><p class="eyebrow">Order overview</p><h2>Orders by status</h2></div></div>
        <div class="stats-grid">
            <?php foreach ($statusCounts as $status => $count): ?>
                <a class="stat-card stat-link" href="<?= e(BASE_URL) ?>orders.php?status=<?= rawurlencode($status) ?>"><span><?= e($status) ?></span><strong><?= $count ?></strong></a>
            <?php endforeach; ?>
        </div>
    </section>
    <section class="content-card"><div class="section-title"><div><p class="eyebrow">Latest activity</p><h2>Recent orders</h2></div><a href="<?= e(BASE_URL) ?>orders.php">Manage orders</a></div>
        <?php if (!$recentOrders): ?><p class="empty-state">No orders have been placed yet.</p>
        <?php else: ?><div class="table-wrap"><table><thead><tr><th>Order</th><th>Customer</th><th>Tailor</th><th>Due date</th><th>Status</th></tr></thead><tbody>
        <?php foreach ($recentOrders as $order): ?><tr><td><a href="<?= e(BASE_URL) ?>orders.php?id=<?= (int) $order['order_id'] ?>">#<?= (int) $order['order_id'] ?></a></td><td><?= e($order['customer_name']) ?></td><td><?= e($order['tailor_name'] ?: 'Unassigned') ?></td><td><?= e($order['due_date']) ?></td><td><span class="badge"><?= e($order['status']) ?></span></td></tr><?php endforeach; ?>
        </tbody></table></div><?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../app/Views/layouts/footer.php'; ?>
