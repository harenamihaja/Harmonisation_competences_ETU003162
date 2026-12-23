<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();

$emprunteur  = '';
$email       = '';
$date_sortie = '';
$date_retour = '';
$souvenir    = false;
$erreurs     = [];
// Présélection via formulaire.php?equipement=3
$equipement_id = (int) ($_GET['equipement'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emprunteur    = trim($_POST['emprunteur'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $equipement_id = (int) ($_POST['equipement'] ?? 0);
    $date_sortie   = $_POST['date_sortie'] ?? '';
    $date_retour   = $_POST['date_retour'] ?? '';
    $souvenir      = isset($_POST['souvenir']);

    if ($emprunteur === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'e-mail est invalide.";
    }
    if ($date_sortie === '' || $date_retour === '') {
        $erreurs[] = 'Les dates sont obligatoires.';
    } elseif ($date_retour < $date_sortie) {
        $erreurs[] = 'La date de retour doit être postérieure à la date de sortie.';
    }

    $stmt = $pdo->prepare('SELECT id FROM equipements WHERE id = :id AND etat = :etat');
    $stmt->execute(['id' => $equipement_id, 'etat' => 'Disponible']);
    $equipement = $stmt->fetch();
    if (!$equipement) {
        $erreurs[] = "L'équipement choisi n'est pas disponible.";
    }

    if (!$erreurs) {
        try {
            $pdo->beginTransaction();
            $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue)
                 VALUES (:eq, :emprunteur, :email, :sortie, :retour)'
            )->execute([
                'eq'         => $equipement['id'],
                'emprunteur' => $emprunteur,
                'email'      => $email,
                'sortie'     => $date_sortie,
                'retour'     => $date_retour,
            ]);
            $pdo->prepare('UPDATE equipements SET etat = :etat WHERE id = :id')
                ->execute(['etat' => 'Prêté', 'id' => $equipement['id']]);
            $pdo->commit();

            header('Location: liste.php');
            exit;
        } catch (PDOException $ex) {
            $pdo->rollBack();
            $erreurs[] = "Erreur lors de l'enregistrement du prêt.";
        }
    }
}

$stmt = $pdo->prepare('SELECT * FROM equipements WHERE etat = :etat ORDER BY reference');
$stmt->execute(['etat' => 'Disponible']);
$equipement_dispo = $stmt->fetchAll();
?>


<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Équipements | Prêt de matériel</title>
</head>

<body class="d-flex flex-column min-vh-100">
    <header>

        <!-- <nav>
            <a href="index.php">Accueil</a>
            <a href="liste.php">Équipements</a>
            <a href="formulaire.php">Nouveau prêt</a>
        </nav> -->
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
                        <a class="nav-link" href="liste.html">Équipements</a>
                        <a class="nav-link active" aria-current="page" href="formulaire.html">Nouveau prêt</a>
                        <button id="theme-toggle" class="btn btn-outline-secondary">changer theme </button>
                    </div>
                </div>
            </div>
        </nav>



    </header>

    <main class="container-lg my-4">
        <form class="d-flex flex-column gap-3 mx-auto" style="max-width: 600px;" method="post">

            <h2>Nouveau prêt</h2>

            <?php if ($erreurs): ?>
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    <?php foreach ($erreurs as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
            <?php endif ?>

            <div class="col-auto">
                <label class="visually-hidden" for="emprunteur">Nom de l'emprunteur</label>
                <input type="text" class="form-control" id="emprunteur" placeholder="emprunteur" name="emprunteur" value="<?= e($emprunteur) ?>">
            </div>
            <div class="col-auto">
                <label class="visually-hidden" for="email">E-mail</label>
                <div class="input-group">
                    <div class="input-group-text">@</div>
                    <input type="email" class="form-control" id="email" placeholder="email" name="email" value="<?= e($email) ?>">
                </div>
            </div>

            <div class="col-auto">
                <div class="input-group">
                    <label class="input-group-text" for="equipement">Equipement</label>
                    <select class="form-select" id="equipement" name="equipement">
                        <?php foreach($equipement_dispo as $eq): ?>
                        <option value="<?= (int) $eq["id"] ?>" <?= (int) $eq["id"] === $equipement_id ? "selected" : "" ?>><?= e($eq["designation"]) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>
            <div class="row g-3">
                <div class="col">
                    <label class="visually-hidden" for="date_sortie">date de sortie</label>
                    <div class="input-group">
                        <div class="input-group-text">Date de sortie</div>
                        <input type="date" class="form-control" id="date_sortie" placeholder="date de sortie"
                            name="date_sortie" value="<?= e($date_sortie) ?>">
                    </div>
                </div>
                <div class="col">
                    <label class="visually-hidden" for="date_retour">date de retour</label>
                    <div class="input-group">
                        <div class="input-group-text">Date de retour</div>
                        <input type="date" class="form-control" id="date_retour" placeholder="date de retour"
                            name="date_retour" value="<?= e($date_retour) ?>">
                    </div>
                </div>
            </div>

            <div class="col-auto">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="souvenir" name="souvenir" <?= $souvenir ? "checked" : "" ?>>
                    <label class="form-check-label" for="souvenir">
                        se souvenir de moi
                    </label>
                </div>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
            </div>
        </form>
    </main>


    <footer class="bg-body-tertiary text-center text-body-secondary py-3 mt-auto">
        <p class="mb-0">
            © 2026 ITUniversity
        </p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/theme.js"></script>
</body>
</html>