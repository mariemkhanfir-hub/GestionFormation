<?php
$pageTitle = 'Paiement';
require 'views/partials/header.php';
?>

<h2>Paiement</h2>

<div class="card">

    <p>
        Formation :
        <strong><?= htmlspecialchars($inscription['formation_titre']) ?></strong>
    </p>

    <p>
        Prix :
        <strong><?= $inscription['prix'] ?> DT</strong>
    </p>

    <?php if ($erreur_paiement): ?>
        <div class="alert alert-error">
            Paiement refusé.
        </div>
    <?php endif; ?>

    <form method="POST">

        <button type="submit" name="mode" value="ok">
            Simuler paiement réussi
        </button>

        <button type="submit" name="mode" value="ko">
            Simuler paiement refusé
        </button>

    </form>

</div>

<?php require 'views/partials/footer.php'; ?>