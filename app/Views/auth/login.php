<h1>Connexion</h1>

<?php if ($error) : ?>
    <div class="alert alert-danger"><?= h($error) ?></div>
<?php endif; ?>

<form action="index.php?c=Auth&a=login" method="post">
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" id="email" required>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Mot de passe</label>
        <input type="password" class="form-control" name="password" id="password" required>
    </div>
    <button type="submit" class="btn btn-primary">Se connecter</button>
</form>