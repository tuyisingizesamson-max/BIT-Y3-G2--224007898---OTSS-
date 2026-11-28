<?php
require_once __DIR__ . '/../app/Core/bootstrap.php';
require_once __DIR__ . '/../app/Models/tailor.php';
Auth::requireRole('admin');
$model = new Tailor();
$errors = [];
$editing = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::requireValid($_POST['csrf_token'] ?? null);
    $id = filter_var($_POST['tailor_id'] ?? null, FILTER_VALIDATE_INT);
    $tailor = $id ? $model->getById($id) : false;
    if (!$tailor) {
        http_response_code(404);
        exit('Tailor not found.');
    }

    $name = trim(request_string($_POST, 'full_name'));
    $phone = trim(request_string($_POST, 'phone'));
    $specialization = trim(request_string($_POST, 'specialization'));
    if ($name === '' || strlen($name) > 120 || $phone === '' || strlen($phone) > 30 ||
        $specialization === '' || strlen($specialization) > 120) {
        $errors[] = 'Complete all fields within their allowed lengths.';
    }
    if (!$errors) {
        $model->update($id, $name, $phone, $specialization);
        flash('Tailor profile updated.');
        redirect(BASE_URL . 'tailors.php');
    }
    $tailor['full_name'] = $name;
    $tailor['phone'] = $phone;
    $tailor['specialization'] = $specialization;
    $editing = $id;
}

$tailors = $model->getAll();
$selected = $editing ? $model->getById($editing) : null;
$title = 'Manage tailors';
require __DIR__ . '/../app/Views/layouts/header.php';
?>
<main class="page-wrap">
    <section class="page-heading"><div><p class="eyebrow">Administration</p><h1>Tailors</h1><p class="muted">Manage specialist profiles and review active workloads.</p></div><a class="button" href="<?= e(BASE_URL) ?>users.php#create-tailor">Add tailor</a></section>
    <?php if ($errors): ?><div class="form-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <?php if ($selected): ?><section class="content-card"><h2>Edit tailor profile</h2><form method="post"><?= csrf_field() ?><input type="hidden" name="tailor_id" value="<?= (int) $selected['tailor_id'] ?>"><div class="form-grid"><div><label for="full_name">Full name</label><input id="full_name" name="full_name" maxlength="120" required value="<?= e($selected['full_name']) ?>"></div><div><label for="phone">Phone</label><input id="phone" name="phone" maxlength="30" required value="<?= e($selected['phone']) ?>"></div><div class="wide"><label for="specialization">Specialization</label><input id="specialization" name="specialization" maxlength="120" required value="<?= e($selected['specialization']) ?>"></div></div><button class="button" type="submit">Save changes</button> <a href="<?= e(BASE_URL) ?>tailors.php">Cancel</a></form></section><?php endif; ?>
    <section class="content-card" style="margin-top:24px"><div class="table-wrap"><table><thead><tr><th>Name</th><th>Specialization</th><th>Phone</th><th>Active jobs</th><th></th></tr></thead><tbody>
    <?php foreach ($tailors as $row): ?><tr><td><?= e($row['full_name']) ?></td><td><?= e($row['specialization']) ?></td><td><?= e($row['phone']) ?></td><td><?= (int) $row['active_orders'] ?></td><td><a href="<?= e(BASE_URL) ?>tailors.php?edit=<?= (int) $row['tailor_id'] ?>">Edit</a></td></tr><?php endforeach; ?>
    </tbody></table></div><?php if (!$tailors): ?><p class="empty-state">No tailor profiles yet.</p><?php endif; ?></section>
</main>
<?php require __DIR__ . '/../app/Views/layouts/footer.php'; ?>
