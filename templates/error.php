<?php include __DIR__ . '/header.php'; ?>

<div class="alert alert-danger">
    <?= htmlspecialchars($error ?? 'Une erreur est survenue.') ?>
</div>

<a href="index.php" class="btn btn-secondary">Retour</a>

<?php include __DIR__ . '/footer.php'; ?>
