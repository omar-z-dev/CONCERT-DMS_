<?php
/*controleur : afficher le formulaire de modification du profil de l'utilisateur connecté
param : neant */

//initilaser
require_once "libr/init.php";

$user = userConnected();

//afficher le template en fonction du role de l'utilisateur
if ($user->get("role") == "artiste") {
    $artiste = new artiste();
    $artiste->load($user->id());

    //afficher le fragment de role artiste
    require "templates/fragments/modifier-profil-artiste.php";
}
else {
    $organisateur = new organisateur();
    $organisateur->load($user->id());

    //Afficher le fragment de role organisateur
    require "templates/fragments/modifier-profil-organisateur.php";
}