<?php /** @var array $saisie @var array $erreurs @var array $equipements */ ?>
<form class="d-flex flex-column gap-3 mx-auto" style="max-width: 600px;" method="post" action="<?= e(url('/prets/nouveau')) ?>">

    <h2>Nouveau prêt</h2>

    <?php if ($erreurs): ?>
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            <?php foreach ($erreurs as $message): ?>
            <li><?= e($message) ?></li>
            <?php endforeach ?>
        </ul>
    </div>
    <?php endif ?>

    <div class="col-auto">
        <label class="visually-hidden" for="emprunteur">Nom de l'emprunteur</label>
        <input type="text" class="form-control" id="emprunteur" placeholder="emprunteur" name="emprunteur" value="<?= e($saisie['emprunteur']) ?>">
    </div>
    <div class="col-auto">
        <label class="visually-hidden" for="email">E-mail</label>
        <div class="input-group">
            <div class="input-group-text">@</div>
            <input type="email" class="form-control" id="email" placeholder="email" name="email" value="<?= e($saisie['email']) ?>">
        </div>
    </div>

    <div class="col-auto">
        <div class="input-group">
            <label class="input-group-text" for="equipement">Équipement</label>
            <select class="form-select" id="equipement" name="equipement">
                <?php foreach ($equipements as $eq): ?>
                <option value="<?= (int) $eq['id'] ?>"<?= (int) $eq['id'] === $saisie['equipement'] ? ' selected' : '' ?>><?= e($eq['designation']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
    </div>
    <div class="row g-3">
        <div class="col">
            <label class="visually-hidden" for="date_sortie">Date de sortie</label>
            <div class="input-group">
                <div class="input-group-text">Date de sortie</div>
                <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($saisie['date_sortie']) ?>">
            </div>
        </div>
        <div class="col">
            <label class="visually-hidden" for="date_retour">Date de retour</label>
            <div class="input-group">
                <div class="input-group-text">Date de retour</div>
                <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($saisie['date_retour']) ?>">
            </div>
        </div>
    </div>

    <div class="col-auto">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="souvenir" name="souvenir"<?= $saisie['souvenir'] ? ' checked' : '' ?>>
            <label class="form-check-label" for="souvenir">se souvenir de moi</label>
        </div>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </div>
</form>
