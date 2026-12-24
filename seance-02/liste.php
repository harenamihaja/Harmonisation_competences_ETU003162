<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();


function badgeEtatClass(string $etat): string
{
    return match (mb_strtolower(trim($etat))) {
      'disponible' => 'text-bg-success',
       'en panne' => 'text-bg-warning',
       'prêté'     => 'text-bg-danger',
        default   => 'text-bg-secondary',
    };
}

?>

<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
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
                        <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
                        <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                        <button id="theme-toggle" class="btn btn-outline-secondary">changer theme </button>
                    </div>
                </div>
            </div>
        </nav>
</header>

  <main class="container-lg my-4">
    <h2>Équipements</h2>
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
          <td><span class="badge rounded-pill <?= badgeEtatClass(e($eq['etat'])) ?>"><?= e($eq['etat']) ?></span></td>
          <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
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