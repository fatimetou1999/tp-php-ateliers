<?php

require_once __DIR__ . '/config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';
require PROJECT_ROOT . '/fragments/header.php';

$jourParam = $_GET['jour'] ?? null;
$ateliersFiltres = [];
$messageFiltre = null;

if ($jourParam === null) {
    $ateliersFiltres = $ateliers;
} elseif ($jourParam === '1' || $jourParam === '2') {
    foreach ($ateliers as $atelier) {
       if ($atelier['jour'] === $jourParam) {

            $ateliersFiltres[] = $atelier;
        }
    }
} else {
    $messageFiltre = "Filtre jour invalide : choisissez Tous les jours, Jour 1 ou Jour 2.";
}

$totalPlacesRestantes = 0;
foreach ($ateliersFiltres as $atelier) {
    $totalPlacesRestantes += placesRestantes($atelier['capacite'], $atelier['inscrits']);
}

$indexAtelier = 0;
$atelierDecouvrir = null;
$nbFiltres = count($ateliersFiltres);

while ($indexAtelier < $nbFiltres) {

    $courant = $ateliersFiltres[$indexAtelier];

    if (placesRestantes($courant['capacite'], $courant['inscrits']) > 0) {

        $atelierDecouvrir = $courant;

        break;

    }

    $indexAtelier++;

}

?>
<h1>Programme des ateliers</h1>
<p>
<a href="<?= htmlspecialchars(BASE_URL) ?>/index.php">Tous les jours</a>
<?php for ($j = 1; $j <= 2; $j++): ?>

        | <a href="<?= htmlspecialchars(BASE_URL) ?>/index.php?jour=<?= $j ?>">Jour <?= $j ?></a>
<?php endfor; ?>
</p>
<?php if ($messageFiltre !== null): ?>
<p><?= htmlspecialchars($messageFiltre) ?></p>
<?php else: ?>
<p><?= count($ateliersFiltres) . ' ateliers affichés — ' . $totalPlacesRestantes . ' places restantes au total.' ?></p>
<h2>Atelier à découvrir</h2>
<?php if ($atelierDecouvrir !== null): ?>
<p>
<?= htmlspecialchars($atelierDecouvrir['titre']) ?>

            (Jour <?= htmlspecialchars($atelierDecouvrir['jour']) ?>,
<?= placesRestantes($atelierDecouvrir['capacite'], $atelierDecouvrir['inscrits']) ?> places restantes)
</p>
<?php else: ?>
<p>Aucun atelier disponible dans cette sélection.</p>
<?php endif; ?>
<ul>
 <?php foreach ($ateliersFiltres as $atelier): ?>
     <?php $places = placesRestantes($atelier['capacite'], $atelier['inscrits']); ?>
           <li>
                <strong><?= htmlspecialchars($atelier['titre']) ?></strong>
                — Jour <?= htmlspecialchars($atelier['jour']) ?>
                — <?= $places ?> place(s) restante(s) (<?= htmlspecialchars(statutPlaces($places)) ?>)
                — <a href="<?= htmlspecialchars(BASE_URL) ?>/ateliers/detail.php?id=<?= urlencode($atelier['id']) ?>">Voir la fiche</a>
           </li>
      <?php endforeach; ?>
   </ul>
<?php endif; ?>

<?php

include PROJECT_ROOT . '/fragments/footer.php';
 