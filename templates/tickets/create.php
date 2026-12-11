<?php include __DIR__ . '/../header.php'; ?>

<h2>Nouveau ticket</h2>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<form method="POST" action="create.php">
    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

    <div class="mb-3">
        <label class="form-label">Titre</label>
        <input type="text" name="title" class="form-control" required maxlength="180">
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" required rows="4"></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Priorite</label>
        <select name="priority" class="form-select">
            <option value="low">Basse</option>
            <option value="normal" selected>Normale</option>
            <option value="high">Haute</option>
            <option value="urgent">Urgente</option>
        </select>
    </div>
    <button class="btn btn-primary">Creer le ticket</button>
    <a href="index.php" class="btn btn-secondary">Annuler</a>
</form>

<?php include __DIR__ . '/../footer.php'; ?>
