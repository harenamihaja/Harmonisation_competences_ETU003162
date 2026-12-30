<?php

function erreur(int $code, string $message): void
{
    http_response_code($code);
    echo "Erreur $code : " . e($message);
}

function action_accueil(): void
{
    echo 'action_accueil';
}

function action_liste(): void
{
    echo 'action_liste';
}

function action_detail(int $id): void
{
    echo 'action_detail, id = ' . $id;
}

function action_formulaire(): void
{
    echo 'action_formulaire';
}

function action_enregistrer(): void
{
    echo 'action_enregistrer';
}

function action_retour(int $id): void
{
    echo 'action_retour, id = ' . $id;
}
