<?php
// Variables attendues, à définir avant l'inclusion :
//   $titre : titre de la page (balise <title>)
//   $page  : page courante ('liste', 'formulaire' ou autre) pour le lien actif
$titre = $titre ?? 'Prêt de matériel';
$page  = $page ?? '';

function lienNav(string $cible, string $libelle, string $page, string $href): string
{
    $actif = $cible === $page;
    return '<a class="nav-link' . ($actif ? ' active' : '') . '"'
        . ($actif ? ' aria-current="page"' : '')
        . ' href="' . $href . '">' . $libelle . '</a>';
}
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title><?= e($titre) ?> | Prêt de matériel</title>
</head>

<body class="d-flex flex-column min-vh-100">
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">
                    <h1>Prêt de matériel</h1>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                    <div class="navbar-nav">
                        <?= lienNav('liste', 'Équipements', $page, 'liste.php') ?>
                        <?= lienNav('formulaire', 'Nouveau prêt', $page, 'formulaire.php') ?>
                        <button id="theme-toggle" class="btn btn-outline-secondary">changer theme </button>
                    </div>
                </div>
            </div>
        </nav>
    </header>
