<?php

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Classe Bootstrap du badge selon l'état d'un équipement
function classe_etat(string $etat): string
{
    return match (mb_strtolower(trim($etat))) {
        'disponible' => 'text-bg-success',
        'en panne'   => 'text-bg-warning',
        'prêté'      => 'text-bg-danger',
        default      => 'text-bg-secondary',
    };
}

// Construit une adresse interne (toujours sans .php)
function url(string $chemin = '/', array $params = []): string
{
    $chemin = '/' . ltrim($chemin, '/');
    return $params ? $chemin . '?' . http_build_query($params) : $chemin;
}

// Chemin demandé, sans paramètres ni barre finale
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

// Exécute un gabarit, capture son affichage et l'insère dans la mise en page
function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    extract($donnees, EXTR_SKIP);

    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();

    $titre = $titre !== '' ? $titre : NOM_APPLICATION;
    require RACINE . '/templates/layout.php';
}

// Redirection (303 : le navigateur rechargera la cible en GET)
function rediriger(string $chemin): void
{
    header('Location: ' . $chemin, true, 303);
    exit;
}

// Envoie le code HTTP et affiche la page d'erreur dans la mise en page
function erreur(int $code, string $message): void
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
}
