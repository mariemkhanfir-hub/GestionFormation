<?php
$pageTitle = 'Formations';
require 'views/partials/header.php';
?>

<h2>Liste des formations</h2>

<div class="formations">

<?php foreach ($formations as $f): ?>

    <div class="card">

        <h3><?= htmlspecialchars($f['titre']) ?></h3>

        <p><?= htmlspecialchars($f['description']) ?></p>

        <p>
            <strong>Prix :</strong>
            <?= $f['prix'] ?> DT
        </p>

        <a class="btn"
           href="index.php?page=inscription&formation_id=<?= $f['id'] ?>">
            S'inscrire
        </a>

    </div>

<?php endforeach; ?>

</div>

<?php require 'views/partials/footer.php'; ?>