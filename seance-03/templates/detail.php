<?php /** @var array $equipement @var array $prets */ ?>
<a href="<?= e(url('/equipements')) ?>" class="link-secondary link-underline-opacity-0 d-inline-block mb-3">
    &larr; Retour à la liste
</a>

<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
            <h2 class="card-title h4 mb-1"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h2>
            <span class="badge rounded-pill <?= e(classe_etat($equipement['etat'])) ?>"><?= e($equipement['etat']) ?></span>
        </div>
        <p class="card-text text-body-secondary">Salle B12 · acheté en 2023</p>
        <?php if ($equipement['etat'] === 'Disponible'): ?>
        <a href="<?= e(url('/prets/nouveau', ['equipement' => (int) $equipement['id']])) ?>" class="btn btn-primary">Emprunter</a>
        <?php endif ?>
    </div>
</div>

<h3 class="h5">Historique des prêts</h3>
<ul class="list-group">
    <?php foreach ($prets as $pret): ?>
    <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span><?= e($pret['emprunteur']) ?></span>
        <span class="text-body-secondary">
            <?= e($pret['date_sortie']) ?> &rarr;
            <?php if ($pret['date_retour_effective']): ?>
                <?= e($pret['date_retour_effective']) ?>
            <?php else: ?>
                non retourné
            <?php endif ?>
        </span>
        <?php if (!$pret['date_retour_effective']): ?>
        <form method="post" action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>" class="m-0">
            <button type="submit" class="btn btn-sm btn-outline-success">Marquer comme retourné</button>
        </form>
        <?php endif ?>
    </li>
    <?php endforeach ?>
</ul>
