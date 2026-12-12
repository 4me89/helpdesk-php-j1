<?php
include __DIR__ . '/../header.php';

$statusBadge = [
    'open'        => 'primary',
    'in_progress' => 'warning',
    'waiting'     => 'secondary',
    'closed'      => 'success',
];
$priorityBadge = [
    'low'    => 'secondary',
    'normal' => 'info',
    'high'   => 'warning',
    'urgent' => 'danger',
];
?>

<h2>Ticket #<?= (int) $ticket['id'] ?></h2>

<?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['flash'], ENT_QUOTES, 'UTF-8') ?></div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<div class="card mb-3">
    <div class="card-body">
        <h5 class="card-title">
            <?= htmlspecialchars($ticket['title'], ENT_QUOTES, 'UTF-8') ?>
        </h5>
        <p class="card-text">
            <?= nl2br(htmlspecialchars($ticket['description'], ENT_QUOTES, 'UTF-8')) ?>
        </p>
        <p>
            <strong>Statut :</strong>
            <span class="badge text-bg-<?= $statusBadge[$ticket['status']] ?? 'secondary' ?>">
                <?= htmlspecialchars($labels['statuses'][$ticket['status']] ?? $ticket['status'], ENT_QUOTES, 'UTF-8') ?>
            </span>
        </p>
        <p>
            <strong>Priorite :</strong>
            <span class="badge text-bg-<?= $priorityBadge[$ticket['priority']] ?? 'secondary' ?>">
                <?= htmlspecialchars($labels['priorities'][$ticket['priority']] ?? $ticket['priority'], ENT_QUOTES, 'UTF-8') ?>
            </span>
        </p>
        <p>
            <strong>Cree le :</strong>
            <?= htmlspecialchars($ticket['created_at'], ENT_QUOTES, 'UTF-8') ?>
        </p>
    </div>
</div>

<?php if ($_SESSION['user']['role'] !== 'user'): ?>
<div class="card mb-3">
    <div class="card-body">
        <h6>Changer le statut</h6>
        <form method="POST" action="status.php?id=<?= (int) $ticket['id'] ?>"
              class="d-flex gap-2">
            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
            <select name="status" class="form-select" style="width: auto;">
                <?php foreach ($labels['statuses'] as $key => $label): ?>
                    <option value="<?= $key ?>"
                        <?= $ticket['status'] === $key ? 'selected' : '' ?>>
                        <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-warning btn-sm">Modifier</button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php if ($_SESSION['user']['role'] === 'admin'): ?>
<form method="POST" action="delete.php?id=<?= (int) $ticket['id'] ?>"
      onsubmit="return confirm('Supprimer ce ticket ?');">
    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <button class="btn btn-danger btn-sm">Supprimer</button>
</form>
<?php endif; ?>

<a href="index.php" class="btn btn-secondary mt-2">Retour</a>

<?php include __DIR__ . '/../footer.php'; ?>
