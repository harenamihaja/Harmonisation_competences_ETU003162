<?php /** @var array $equipements @var string $q */ ?>
<h2>Équipements</h2>
<form method="get" action="<?= e(url('/equipements')) ?>" class="row g-2 mb-3">
    <div class="col-auto flex-grow-1">
        <label for="q" class="visually-hidden">Rechercher une désignation</label>
        <input type="search" class="form-control" id="q" name="q" value="<?= e($q) ?>" placeholder="Rechercher une désignation">
    </div>
    <div class="col-auto"><button type="submit" class="btn btn-primary">Rechercher</button></div>
</form>
<div class="border rounded-3 overflow-auto">
    <table class="table table-striped mb-0">
        <thead>
            <tr>
                <th scope="col">Référence</th><th scope="col">Désignation</th><th scope="col">État</th><th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($equipements as $eq): ?>
            <tr>
                <td><?= e($eq['reference']) ?></td>
                <td><?= e($eq['designation']) ?></td>
                <td><span class="badge rounded-pill <?= e(classe_etat($eq['etat'])) ?>"><?= e($eq['etat']) ?></span></td>
                <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>">Voir</a></td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
