<h1>Mes réservations</h1>
<table class="table" id="table-reservations">
    <thead>
        <tr>
            <th>Espace</th>
            <th>Date</th>
            <th>Durée</th>
            <th>Options</th>
            <th>Prix TTC</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($reservations as $r) : ?>
            <tr>
                <td><?= h($r['espace_nom']) ?></td>
                <td><?= h($r['date_reservation']) ?></td>
                <td><?= h($r['duree']) ?> h</td>
                <td><?= h($r['options'] ?: '-') ?></td>
                <td><?= h(number_format((float) $r['prix_total'], 2, ',', ' ')) ?> €</td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm btn-annuler"
                        data-id="<?= h($r['id']) ?>">Annuler</button>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<p id="aucune-reservation" class="text-muted <?= $reservations ? 'd-none' : '' ?>">Aucune réservation à votre nom.</p>