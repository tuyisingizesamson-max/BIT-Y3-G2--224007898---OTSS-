<?php
require_once __DIR__ . '/../app/Core/bootstrap.php';
require_once __DIR__ . '/../app/Models/tailor.php';
require_once __DIR__ . '/../app/Models/order.php';
Auth::requireRole('tailor');
$tailor = (new Tailor())->getByUserId(Auth::user());
if (!$tailor) {
    http_response_code(403);
    exit('Tailor profile is not available.');
}
$orderModel = new Order();
$orders = $orderModel->getForTailor($tailor['tailor_id']);
$countStatus = function ($status) use ($orderModel, $tailor) {
    return $orderModel->countByStatus($status, null, $tailor['tailor_id']);
};
$title = 'Tailor dashboard';
require __DIR__ . '/../app/Views/layouts/header.php';
?>
<main class="page-wrap">
    <section class="page-heading"><div><p class="eyebrow">Tailor workspace</p><h1>Hello, <?= e($tailor['full_name']) ?></h1><p class="muted">Review your assigned jobs and update their progress.</p></div></section>
    <section class="stats-grid">
        <article class="stat-card"><span>Assigned</span><strong><?= $countStatus('Assigned') ?></strong></article>
        <article class="stat-card"><span>In progress</span><strong><?= $countStatus('In Progress') ?></strong></article>
        <article class="stat-card"><span>Completed</span><strong><?= $countStatus('Completed') ?></strong></article>
    </section>
    <section class="content-card"><div class="section-title"><div><p class="eyebrow">Your work</p><h2>Assigned orders</h2></div><a href="<?= e(BASE_URL) ?>orders.php">View all</a></div>
        <?php if (!$orders): ?><p class="empty-state">No jobs assigned at the moment.</p>
        <?php else: ?><div class="table-wrap"><table><thead><tr><th>Order</th><th>Customer</th><th>Garment</th><th>Due date</th><th>Status</th></tr></thead><tbody>
        <?php foreach (array_slice($orders, 0, 10) as $order): ?><tr><td><a href="<?= e(BASE_URL) ?>orders.php?id=<?= (int) $order['order_id'] ?>">#<?= (int) $order['order_id'] ?></a></td><td><?= e($order['customer_name']) ?></td><td><?= e($order['garment_type']) ?></td><td><?= e($order['due_date']) ?></td><td><span class="badge"><?= e($order['status']) ?></span></td></tr><?php endforeach; ?>
        </tbody></table></div><?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../app/Views/layouts/footer.php'; ?>
