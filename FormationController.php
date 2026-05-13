<?php
// controllers/FormationController.php

require_once 'models/Formation.php';

// Récupérer toutes les formations
$formations = Formation::getAll();

// Charger la vue
require 'views/formations.php';
?>