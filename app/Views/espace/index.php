<h1>Nos espaces</h1>

<div class="row mb-4">
    <div class="col-md-6">
        <label for="filtre-capacite" class="form-label">
            Capacité minimale : <strong><span id="val-capacite">1</span></strong> pers.
        </label>
        <input type="range" class="form-range" id="filtre-capacite" min="1" max="<?= h($maxCapacite) ?>" value="1">
    </div>
    <div class="col-md-6">
        <label for="filtre-budget" class="form-label">
            Budget max : <strong><span id="val-budget"><?= h($maxTarif) ?></span></strong> €/h
        </label>
        <input type="range" class="form-range" id="filtre-budget"
            min="1" max="<?= h($maxTarif) ?>" value="<?= h($maxTarif) ?>">
    </div>
</div>

<div class="row" id="liste-espaces">
    <?php foreach ($espaces as $espace) : ?>
        <div class="col-md-4 mb-3 espace-card"
            data-capacite="<?= h($espace['capacite']) ?>"
            data-tarif="<?= h($espace['tarif_horaire']) ?>">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="card-title h5"><?= h($espace['nom']) ?></h2>
                    <p class="card-text">
                        Capacité : <?= h($espace['capacite']) ?> pers.<br>
                        Tarif : <?= h($espace['tarif_horaire']) ?> € / h (HT)<br>
                        Équipements : <?= h($espace['equipements']) ?>
                    </p>
                    <a href="index.php?c=Reservation&a=nouvelle&espace_id=<?= h($espace['id']) ?>"
                        class="btn btn-primary">Réserver</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<p id="aucun-espace" class="text-muted d-none">Aucun espace ne correspond à vos critères, bien trop élevés.</p>