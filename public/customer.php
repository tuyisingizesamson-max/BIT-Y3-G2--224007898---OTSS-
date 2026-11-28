<?php
require_once __DIR__ . '/../app/Core/bootstrap.php';
require_once __DIR__ . '/../app/Models/customer.php';
require_once __DIR__ . '/../app/Models/order.php';
Auth::requireRole('customer');
$customer = (new Customer())->getByUserId(Auth::user());
if (!$customer) {
    http_response_code(403);
    exit('Customer profile is not available.');
}
$orders = (new Order())->getForCustomer($customer['customer_id']);
$countStatus = function ($status) use ($customer) {
    return (new Order())->countByStatus($status, $customer['customer_id']);
};
$title = 'Customer dashboard';
require __DIR__ . '/../app/Views/layouts/header.php';
?>
<main class="page-wrap">
    <section class="page-heading">
        <div><p class="eyebrow">Your workspace</p><h1>Welcome, <?= e($customer['full_name']) ?></h1>
            <p class="muted">Your tailoring requests and fit details, all in one place.</p></div>
        <a class="button" href="<?= e(BASE_URL) ?>orders.php?action=create">Place a new order</a>
    </section>
    <section class="stats-grid">
        <article class="stat-card"><span>Total orders</span><strong><?= count($orders) ?></strong></article>
        <article class="stat-card"><span>Pending</span><strong><?= $countStatus('Pending') ?></strong></article>
        <article class="stat-card"><span>In progress</span><strong><?= $countStatus('In Progress') ?></strong></article>
        <article class="stat-card"><span>Ready / delivered</span><strong><?= $countStatus('Completed') + $countStatus('Delivered') ?></strong></article>
    </section>
    <section class="content-card">
        <div class="section-title"><div><p class="eyebrow">Latest updates</p><h2>Recent orders</h2></div><a href="<?= e(BASE_URL) ?>orders.php">View all</a></div>
        <?php if (!$orders): ?><p class="empty-state">No orders yet. When you place your first request, it will appear here.</p>
        <?php else: ?>
            <div class="table-wrap"><table><thead><tr><th>Order</th><th>Garment</th><th>Due date</th><th>Status</th></tr></thead><tbody>
            <?php foreach (array_slice($orders, 0, 5) as $order): ?>
                <tr><td><a href="<?= e(BASE_URL) ?>orders.php?id=<?= (int) $order['order_id'] ?>">#<?= (int) $order['order_id'] ?></a></td><td><?= e($order['garment_type']) ?></td><td><?= e($order['due_date']) ?></td><td><span class="badge"><?= e($order['status']) ?></span></td></tr>
            <?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../app/Views/layouts/footer.php'; ?>
