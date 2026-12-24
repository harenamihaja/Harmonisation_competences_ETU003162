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

<?php
$titre = 'Équipements';
$page  = 'liste';
require __DIR__ . '/inc/header.php';
?>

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

   <?php require __DIR__ . '/inc/footer.php'; ?>
