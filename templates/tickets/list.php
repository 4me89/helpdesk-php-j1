<?php include __DIR__ . '/../header.php'; ?>

<h2>Mes tickets</h2>

<?php if (!empty($_GET['created'])): ?>
    <div class="alert alert-success">Ticket cree avec succes.</div>
<?php endif; ?>

<a href="create.php" class="btn btn-primary mb-3">Nouveau ticket</a>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Statut</th>
            <th>Priorite</th>
            <th>Date</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($tickets as $t): ?>
        <tr>
            <td><?= (int) $t['id'] ?></td>
            <td><?= htmlspecialchars($t['title'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($t['status'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($t['priority'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($t['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>
                <a href="ticket.php?id=<?= (int) $t['id'] ?>"
                   class="btn btn-sm btn-outline-primary">Voir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../footer.php'; ?>
