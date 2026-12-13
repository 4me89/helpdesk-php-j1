<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Helpdesk - Gestion des tickets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Helpdesk</a>
        <?php if (isset($_SESSION['user'])): ?>
            <span class="navbar-text text-light me-3">
                <?= htmlspecialchars($_SESSION['user']['firstname'], ENT_QUOTES, 'UTF-8') ?>
                (<?= htmlspecialchars($_SESSION['user']['role'], ENT_QUOTES, 'UTF-8') ?>)
            </span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Deconnexion</a>
        <?php endif; ?>
    </div>
</nav>
<div class="container">
