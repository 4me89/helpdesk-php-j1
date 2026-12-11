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
            <td><?= htmlspecialchars($t['title']) ?></td>
            <td><?= htmlspecialchars($t['status']) ?></td>
            <td><?= htmlspecialchars($t['priority']) ?></td>
            <td><?= htmlspecialchars($t['created_at']) ?></td>
            <td>
                <a href="ticket.php?id=<?= (int) $t['id'] ?>"
                   class="btn btn-sm btn-outline-primary">Voir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../footer.php'; ?>
