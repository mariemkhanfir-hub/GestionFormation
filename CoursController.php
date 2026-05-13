<?php
// controllers/CoursController.php

$formation = $_SESSION['formation_titre'] ?? '';
$prenom = $_SESSION['etudiant_prenom'] ?? '';

require 'views/cours.php';
?>