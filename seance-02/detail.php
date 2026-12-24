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


<?php
$titre = $equipement['reference'] . ' · ' . $equipement['designation'];
$page  = 'detail';
require __DIR__ . '/inc/header.php';
?>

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

    <?php require __DIR__ . '/inc/footer.php'; ?>
