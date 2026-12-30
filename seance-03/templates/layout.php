<?php
// Variables attendues : $titre (string) et $contenu (HTML déjà généré par le gabarit)
$chemin = chemin_courant();
$liens = [
    ['/equipements',    'Équipements',  str_starts_with($chemin, '/equipements')],
    ['/prets/nouveau',  'Nouveau prêt', $chemin === '/prets/nouveau'],
];
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(url('/css/style.css')) ?>" rel="stylesheet">
    <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
</head>

<body class="d-flex flex-column min-vh-100">
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="<?= e(url('/')) ?>">
                    <span class="h1"><?= e(NOM_APPLICATION) ?></span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                    <div class="navbar-nav">
                        <?php foreach ($liens as [$cible, $libelle, $actif]): ?>
                        <a class="nav-link<?= $actif ? ' active' : '' ?>"<?= $actif ? ' aria-current="page"' : '' ?>
                            href="<?= e(url($cible)) ?>"><?= e($libelle) ?></a>
                        <?php endforeach ?>
                        <button id="theme-toggle" class="btn btn-outline-secondary">changer thème</button>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="container-lg my-4">
        <?= $contenu ?>
    </main>

    <footer class="bg-body-tertiary text-center text-body-secondary py-3 mt-auto">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= e(url('/js/theme.js')) ?>"></script>
</body>

</html>
