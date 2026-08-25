<?php
/*Controleur : afficher le dashbord de l'application pour l'utilisateur connecté
param : neant */

// Initialisations diverses
require_once "libr/init.php";

//charger l'utilisateur connecté
$userConnected = userConnected();


//affichage de la page d'accueil en fonction du role:

if ($userConnected->get("role") == "artiste") {

// besoin pour recuperer le nom de scene de l'artiste connecté
    $profil = new artiste();
    $profil->load($userConnected->id());

    // nombre total de messages non lus
    $messageLu = new message_lu();
    $totalUnread = $messageLu->countAllUnread($userConnected->id());

    // !afficher la page d'accueil de l'artiste
    require_once "views/artiste.php";

} elseif ($userConnected->get("role") == "organisateur") {

// besoin pour recuperer le nom de l'organisateur connecté
    $profil = new organisateur();
    $profil->load($userConnected->id());


    // nombre total de messages non lus
    $messageLu = new message_lu();
    $totalUnread = $messageLu->countAllUnread($userConnected->id());

    // !afficher la page d'accueil de l'organisateur
    require_once "views/organisateur.php";
}


