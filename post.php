<?php
require_once('library/functions.inc.php');

// Ici on est dans le contrôleur de la page post.php

// On va chercher le modèle des données que l'on veut afficher
require('src/model.php');

if(!empty($_POST)){
    insertPost($_POST);
    header('Location:/blog/');
}


// Puis on envoie les informations du modèle vers la Vue correspondante
require('templates/formulairePost.php');
