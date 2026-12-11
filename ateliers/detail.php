<?php

require_once __DIR__ . '/../config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$id = $_GET['id'] ?? '';
$atelier = is_string($id) && $id !== '' ? rechercherAtelier($ateliers, $id) : null;

if ($atelier === null) {
    http_response_code(404);

}

require PROJECT_ROOT . '/fragments/header.php';

?>
<?php if ($atelier === null): ?>
<h1>Atelier introuvable</h1>
<p>Aucun atelier ne correspond à cet identifiant.</p>
<?php else: ?>
<?php $places = placesRestantes($atelier['capacite'], $atelier['inscrits']); ?>
<h1><?= htmlspecialchars($atelier['titre']) ?></h1>
<p>Identifiant : <?= htmlspecialchars($atelier['id']) ?></p>
<p>Jour : <?= htmlspecialchars($atelier['jour']) ?></p>
<p>Capacité : <?= (int) $atelier['capacite'] ?></p>
<p>Inscrits : <?= (int) $atelier['inscrits'] ?></p>
<p>Places restantes : <?= $places ?></p>
<p>Statut : <?= htmlspecialchars(statutPlaces($places)) ?></p>

<?php if ($places > 0): ?>
   <p>
        <a href="<?= htmlspecialchars(BASE_URL) ?>/ateliers/participation.php?id=<?= urlencode($atelier['id']) ?>">

                Demander à participer
        </a>
   </p>
   <?php endif; ?>
<?php endif; ?>

<?php
include PROJECT_ROOT . '/fragments/footer.php';