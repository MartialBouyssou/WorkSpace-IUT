<h1>Réserver un espace</h1>

<?php foreach ($errors as $erreur) : ?>
    <div class="alert alert-danger"><?= h($erreur) ?></div>
<?php endforeach; ?>

<div id="erreurs-js" class="alert alert-danger d-none"></div>
<form action="index.php?c=Reservation&a=enregistrer" method="post" id="form-reservation">
    <div class="mb-3">
        <label for="espace_id" class="form-label">Espace</label>
        <select class="form-select" name="espace_id" id="espace_id" required>
            <option value="" data-tarif="0">-- Choisir un espace --</option>
            <?php foreach ($espaces as $espace) : ?>
                <option value="<?= h($espace['id']) ?>"
                    data-tarif="<?= h($espace['tarif_horaire']) ?>"
                    <?= (int) $old['espace_id'] === (int) $espace['id'] ? 'selected' : '' ?>>
                    <?= h($espace['nom']) ?> (<?= h($espace['tarif_horaire']) ?> €/h)
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="date_reservation" class="form-label">Date</label>
        <input type="date" class="form-control" name="date_reservation" id="date_reservation"
            value="<?= h($old['date']) ?>" required>
        <div id="disponibilite" class="form-text"></div>
    </div>
    <div class="mb-3">
        <label for="duree" class="form-label">Durée</label>
        <select class="form-select" name="duree" id="duree">
            <?php for ($i = 1; $i <= 8; $i++) : ?>
                <option value="<?= $i ?>" <?= (int) $old['duree'] === $i ? 'selected' : '' ?>><?= $i ?> h</option>
            <?php endfor; ?>
        </select>
    </div>
    <div class="mb-3">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="options[]" value="ecran" id="opt-ecran"
                <?= in_array('ecran', $old['options'], true) ? 'checked' : '' ?>>
            <label class="form-check-label" for="opt-ecran">Écran (+5 €)</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="options[]" value="cafe" id="opt-cafe"
                <?= in_array('cafe', $old['options'], true) ? 'checked' : '' ?>>
            <label class="form-check-label" for="opt-cafe">Café (+3 €/h)</label>
        </div>
    </div>

    <p class="fs-5">Total estimé : <strong id="prix-total">0,00 € TTC</strong></p>
    <button type="submit" class="btn btn-primary">Confirmer la réservation</button>
</form>