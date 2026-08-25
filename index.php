<?php
/*Controleur : afficher la page d'accueil de l'application et tous les artistes et organisateurs inscrits
param : */

// Initialisations diverses
require_once "libr/init.php";

//instancier un objet organisateur pour recuperer la liste des organisateurs
$listeOrganisateurs = new organisateur();
$listeOrganisateurs = $listeOrganisateurs->listAll();

//instancier un objet artiste pour recuperer la liste des artistes
$listeArtistes = new artiste();
$listeArtistes = $listeArtistes->listAll();

//message de deconnexion
$messageTimeout = "";

if (isset($_GET["timeout"]) && $_GET["timeout"] == 1) {
    $messageTimeout = "Votre session a expiré après une période d'inactivité.";
}

// Afficher le template  
require "templates/pages/afficher-accueil-inscription.php";

