<?php
/*controleur : rechercher un artiste par type et region
param : type : type de l'artiste et region : region de l'artiste */

// Initialisations diverses
require_once "libr/init.php";


// Recuperer les parametres de recherche
$type   = $_GET["type"] ?? "";
$region = $_GET["region"] ?? "";

//instancier un artiste
$listeArtistes = new artiste();
$listeArtistes = $listeArtistes->getArtisteByTypeRegion($type, $region);

// Afficher le template  
require "templates/fragments/recherche-artiste.php";

