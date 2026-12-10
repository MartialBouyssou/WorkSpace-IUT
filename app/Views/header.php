<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WorkSpace IUT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        const themeSauvegarde = localStorage.getItem('theme');
        if (themeSauvegarde) document.documentElement.setAttribute('data-bs-theme', themeSauvegarde);
    </script>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary px-3 mb-3">
        <a class="navbar-brand" href="index.php">WorkSpace IUT</a>
        <ul class="navbar-nav me-auto flex-row gap-3">
            <li class="nav-item"><a class="nav-link" href="index.php?c=Espace&a=index">Espaces</a></li>
            <?php if (isset($_SESSION['user_id'])) : ?>
                <li class="nav-item"><a class="nav-link" href="index.php?c=Reservation&a=nouvelle">Réserver</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?c=Reservation&a=mes">Mes réservations</a></li>
            <?php endif; ?>
        </ul>
        <button id="theme-toggle" class="btn btn-outline-secondary btn-sm me-2" type="button">Thème</button>
        <?php if (isset($_SESSION['user_id'])) : ?>
            <span class="me-2">Bonjour <?= h($_SESSION['user_nom']) ?></span>
            <a class="btn btn-outline-dark btn-sm" href="index.php?c=Auth&a=logout">Déconnexion</a>
        <?php else : ?>
            <a class="btn btn-outline-dark btn-sm me-1" href="index.php?c=Auth&a=register">Inscription</a>
            <a class="btn btn-outline-dark btn-sm" href="index.php?c=Auth&a=login">Connexion</a>
        <?php endif; ?>
    </nav>
    <div class="container">
        <?php if (isset($_SESSION['message'])) : ?>
            <?php foreach ($_SESSION['message'] as $type => $message) : ?>
                <div class="alert alert-<?= h($type) ?>"><?= h($message) ?></div>
            <?php endforeach; ?>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>