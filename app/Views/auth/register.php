<h1>Inscription</h1>

<?php foreach ($errors as $erreur) : ?>
    <div class="alert alert-danger"><?= h($erreur) ?></div>
<?php endforeach; ?>

<form action="index.php?c=Auth&a=register" method="post">
    <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" class="form-control" name="nom" id="nom" value="<?= h($old['nom']) ?>" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" id="email" value="<?= h($old['email']) ?>" required>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Mot de passe (6 caractères min.)</label>
        <input type="password" class="form-control" name="password" id="password" required>
    </div>
    <button type="submit" class="btn btn-primary">S'inscrire</button>
</form>