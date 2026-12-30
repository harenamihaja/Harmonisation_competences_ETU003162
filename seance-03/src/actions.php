<?php

function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $q = trim((string) ($_GET['q'] ?? ''));

    $stmt = connecter()->prepare('SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference');
    $stmt->execute(['q' => '%' . $q . '%']);

    vue('liste', ['equipements' => $stmt->fetchAll(), 'q' => $q], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $equipement = $stmt->fetch();
    if (!$equipement) {
        erreur(404, "L'équipement demandé n'existe pas.");
        return;
    }

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = :id');
    $stmt->execute(['id' => $id]);

    vue(
        'detail',
        ['equipement' => $equipement, 'prets' => $stmt->fetchAll()],
        $equipement['reference'] . ' · ' . $equipement['designation']
    );
}

// Équipements empruntables, pour la liste déroulante du formulaire
function equipements_disponibles(): array
{
    $stmt = connecter()->prepare('SELECT * FROM equipements WHERE etat = :etat ORDER BY reference');
    $stmt->execute(['etat' => 'Disponible']);
    return $stmt->fetchAll();
}

function action_formulaire(): void
{
    $saisie = [
        'emprunteur'  => '',
        'email'       => '',
        'equipement'  => (int) ($_GET['equipement'] ?? 0),
        'date_sortie' => '',
        'date_retour' => '',
        'souvenir'    => false,
    ];
    vue(
        'formulaire',
        ['saisie' => $saisie, 'erreurs' => [], 'equipements' => equipements_disponibles()],
        'Nouveau prêt'
    );
}

function action_enregistrer(): void
{
    $pdo = connecter();

    $saisie = [
        'emprunteur'  => trim($_POST['emprunteur'] ?? ''),
        'email'       => trim($_POST['email'] ?? ''),
        'equipement'  => (int) ($_POST['equipement'] ?? 0),
        'date_sortie' => $_POST['date_sortie'] ?? '',
        'date_retour' => $_POST['date_retour'] ?? '',
        'souvenir'    => isset($_POST['souvenir']),
    ];
    $erreurs = [];

    if ($saisie['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'e-mail est invalide.";
    }
    if ($saisie['date_sortie'] === '' || $saisie['date_retour'] === '') {
        $erreurs[] = 'Les dates sont obligatoires.';
    } elseif ($saisie['date_retour'] < $saisie['date_sortie']) {
        $erreurs[] = 'La date de retour doit être postérieure à la date de sortie.';
    }

    $stmt = $pdo->prepare('SELECT id FROM equipements WHERE id = :id AND etat = :etat');
    $stmt->execute(['id' => $saisie['equipement'], 'etat' => 'Disponible']);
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
                'emprunteur' => $saisie['emprunteur'],
                'email'      => $saisie['email'],
                'sortie'     => $saisie['date_sortie'],
                'retour'     => $saisie['date_retour'],
            ]);
            $pdo->prepare('UPDATE equipements SET etat = :etat WHERE id = :id')
                ->execute(['etat' => 'Prêté', 'id' => $equipement['id']]);
            $pdo->commit();
        } catch (PDOException $ex) {
            $pdo->rollBack();
            $erreurs[] = "Erreur lors de l'enregistrement du prêt.";
        }

        if (!$erreurs) {
            rediriger(url('/equipements/' . (int) $equipement['id']));
        }
    }

    vue(
        'formulaire',
        ['saisie' => $saisie, 'erreurs' => $erreurs, 'equipements' => equipements_disponibles()],
        'Nouveau prêt'
    );
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $pret = $stmt->fetch();
    if (!$pret) {
        erreur(404, "Le prêt demandé n'existe pas.");
        return;
    }

    try {
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE prets SET date_retour_effective = :date WHERE id = :id')
            ->execute(['date' => date('Y-m-d'), 'id' => $id]);
        $pdo->prepare('UPDATE equipements SET etat = :etat WHERE id = :id')
            ->execute(['etat' => 'Disponible', 'id' => $pret['equipement_id']]);
        $pdo->commit();
    } catch (PDOException $ex) {
        $pdo->rollBack();
        erreur(500, "Erreur lors de l'enregistrement du retour.");
        return;
    }

    rediriger(url('/equipements/' . (int) $pret['equipement_id']));
}
