<?php
/*controleur : afficher le formulaire d'envoi d'email à un artiste
param : id : id de l'artiste */

//initialisation
require_once "libr/init.php";

//recuperation des parametres
$id = $_GET["id"] ?? 0;

//recuperation de l'artiste
$artiste = new artiste($id);

//afficher le template
require "templates/pages/afficher-form-email.php";



