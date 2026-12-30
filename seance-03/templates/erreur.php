<?php /** @var int $code @var string $message */ ?>
<div class="alert alert-danger" role="alert">
    Erreur <?= (int) $code ?> : <?= e($message) ?>
</div>
<a href="<?= e(url('/equipements')) ?>">&larr; Retour à la liste</a>
