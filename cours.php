<?php
$pageTitle = 'Cours';
require 'views/partials/header.php';
?>

<h2>Espace Cours</h2>

<p>
    Bonjour <?= htmlspecialchars($prenom) ?> 👋
</p>

<p>
    Vous avez accès à la formation :
    <strong><?= htmlspecialchars($formation) ?></strong>
</p>

<div class="card">

    <h3>Contenu du cours</h3>

    <ul>
        <li>Chapitre 1</li>
        <li>Chapitre 2</li>
        <li>Chapitre 3</li>
    </ul>

</div>

<?php require 'views/partials/footer.php'; ?>