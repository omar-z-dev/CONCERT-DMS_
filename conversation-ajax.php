<?php

/*controleur : afficher le formulaire message a saisir
param : id : id de l'artiste*/

// Initialisations
require_once "libr/init.php";

//recuperer l'id de l'artiste
$id = $_GET["id"] ?? "";

//charger l'artiste correspondant à l'id
$artiste = new artiste();
$artiste->load($id);

//recuperer le nom de scene de l'artiste
$nom = $artiste->get("nom_scene");


//afficher le template
require "templates/fragments/message-a-saisir.php";