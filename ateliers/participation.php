<?php

require_once __DIR__ . '/../config.php';

require PROJECT_ROOT . '/donnees.php';

require PROJECT_ROOT . '/fonctions.php';

require PROJECT_ROOT . '/fragments/header.php';

$methode = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$idRecu = $methode === 'POST' ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');

$atelier = is_string($idRecu) && $idRecu !== '' ? rechercherAtelier($ateliers, $idRecu) : null;

$erreurs = [];

$succes = false;

$prenom = '';

$quantiteBrute = '';

$quantiteValidee = 0;

if ($atelier === null) {

    $erreurs[] = "Atelier introuvable ou identifiant manquant.";

} else {

    $placesRestantes = placesRestantes($atelier['capacite'], $atelier['inscrits']);

    if ($placesRestantes <= 0) {

        $erreurs[] = "Cet atelier est complet, aucune place restante n'est disponible.";

    }

    if ($methode === 'POST' && $placesRestantes > 0) {

        $prenom = trim((string) ($_POST['prenom'] ?? ''));

        $quantiteBrute = trim((string) ($_POST['places'] ?? ''));

        if ($prenom === '') {

            $erreurs[] = "Veuillez saisir un prénom non vide.";

        }

        $quantiteFiltree = filter_var($quantiteBrute, FILTER_VALIDATE_INT);

        if ($quantiteFiltree === false || $quantiteFiltree < 1 || $quantiteFiltree > 3) {

            $erreurs[] = "Le nombre de places doit être un entier compris entre 1 et 3.";

        } elseif ($quantiteFiltree > $placesRestantes) {

            $erreurs[] = "Il reste seulement " . $placesRestantes . " place(s) disponible(s) pour cet atelier.";

        } else {

            $quantiteValidee = $quantiteFiltree;

        }

        if (count($erreurs) === 0) {

            $succes = true;

        }

    }

}

?>
<?php if ($atelier === null): ?>
<h1>Demande de participation</h1>
<p><?= htmlspecialchars($erreurs[0]) ?></p>
<?php else: ?>
<h1>Demande de participation — <?= htmlspecialchars($atelier['titre']) ?></h1>
<?php if ($succes): ?>
<h2>Récapitulatif de votre demande</h2>
<p>Prénom : <?= htmlspecialchars($prenom) ?></p>
<p>Atelier : <?= htmlspecialchars($atelier['titre']) ?></p>
<p>Nombre de places demandées : <?= (int) $quantiteValidee ?></p>
<?php else: ?>
<?php if (count($erreurs) > 0): ?>
<ul>
<?php foreach ($erreurs as $erreur): ?>
<li><?= htmlspecialchars($erreur) ?></li>
<?php endforeach; ?>
</ul>
<?php endif; ?>
  <?php if (placesRestantes($atelier['capacite'], $atelier['inscrits']) > 0): ?>
    <form method="post" action="<?= htmlspecialchars(BASE_URL) ?>/ateliers/participation.php?id=<?= urlencode($atelier['id']) ?>">
    <input type="hidden" name="id" value="<?= htmlspecialchars($atelier['id']) ?>">
<p>
    <label for="prenom">Prénom :</label>
    <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom) ?>">
</p>
<p>
    <label for="places">Nombre de places (1 à 3) :</label>
     <input type="text" id="places" name="places" value="<?= htmlspecialchars($quantiteBrute) ?>">
</p>
      <button type="submit">Envoyer la demande</button>
    </form>
      <?php endif; ?>
   <?php endif; ?>
<?php endif; ?>

<?php
include PROJECT_ROOT . '/fragments/footer.php';
 