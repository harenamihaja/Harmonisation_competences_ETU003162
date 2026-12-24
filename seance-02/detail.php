<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$equipement = false;
if ($id !== false) {
    $stmt = $pdo->prepare('SELECT * from equipements WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $equipement = $stmt->fetch();
}
if (!$equipement) {
    http_response_code(404);
    ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Équipement introuvable</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container-lg my-5">
        <div class="alert alert-danger" role="alert">
            Erreur 404 : l'équipement demandé est invalide ou n'existe pas.
        </div>
        <a href="liste.php">&larr; Retour à la liste</a>
    </main>
</body>
</html>
<?php
    exit;
}

$stmt = $pdo->prepare('SELECT * from prets where equipement_id = :id');
$stmt->execute(['id' => $id]);
$historique_prets = $stmt->fetchAll();

// foreach ($historique_prets as $pret) {
    
// }

?>


<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>VP-001 · Vidéoprojecteur | Prêt de matériel</title>
</head>

<body class="d-flex flex-column min-vh-100">
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">
                    <h1>Prêt de matériel</h1>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                    <div class="navbar-nav">
                        <a class="nav-link" href="index.html">Accueil</a>
                        <a class="nav-link active" aria-current="page" href="liste.html">Équipements</a>
                        <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
                        <button id="theme-toggle" class="btn btn-outline-secondary">changer theme </button>

                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="container-lg my-4">
        <a href="liste.php" class="link-secondary link-underline-opacity-0 d-inline-block mb-3">
            &larr; Retour à la liste
        </a>

        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                    <h2 class="card-title h4 mb-1"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h2>
                    <span class="badge rounded-pill text-bg-success"><?= e($equipement['etat']) ?></span>
                </div>
                <p class="card-text text-body-secondary">Salle B12 · acheté en 2023</p>
                <?php if( $equipement['etat'] === 'Disponible' ) { ?>
                <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary">Emprunter</a>
                <?php } ?>
            </div>
        </div>

        <h3 class="h5">Historique des prêts</h3>
        <ul class="list-group">
            <?php foreach($historique_prets as $historique) : ?>
                <li class="list-group-item d-flex flex-wrap justify-content-between gap-2">
                    <span> <?= e($historique['emprunteur']) ?></span>
                    <span class="text-body-secondary"><?= e($historique['date_sortie']) ?> &rarr; 
                    <?php if($historique['date_retour_effective']) { ?>
                    <?= e($historique['date_retour_effective']) ?></span>
                    <?php } else { ?>
                    non retourné
                    <?php } ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </main>

    <footer class="bg-body-tertiary text-center text-body-secondary py-3 mt-auto">
        <p class="mb-0">
            © 2026 ITUniversity
        </p>
    </footer>
        <script src="js/theme.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
