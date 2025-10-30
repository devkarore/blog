<?php
require_once('library/functions.inc.php');

// Ici on est dans le contrôleur

// On va chercher le modèle des données que l'on veut afficher
require('src/model.php');

if(!empty($_POST)){
    insertComment($_POST);
}

// Puis on envoie les informations du modèle vers la Vue correspondante
require('templates/homepage.php');
