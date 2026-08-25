<?php
/*controleur : traiter la modification du profil de l'utilisateur connecté
param : nom_scene, presentation, description_musique, type_musique, offre, region, prix, notifications_mail */

//initilaser
include "libr/init.php";


//instancier un artiste 'on a __construct , donc mettre le id de l'utilisateur connecté en parametre'
$artiste = new artiste($_SESSION["id"]);


$artiste->set("nom_scene",    $_POST["nom_scene"]);
$artiste->set("presentation", $_POST["presentation"]);
$artiste->set("description_musique", $_POST["description_musique"]);
$artiste->set("type_musique",        $_POST["type_musique"]);
$artiste->set("offre",  $_POST["offre"]);
$artiste->set("region", $_POST["region"]);
$artiste->set("prix",   $_POST["prix"]);
$artiste->set("notifications_mail", isset($_POST["notifications_mail"]) ? 1 : 0);

//mettre à jour l'artiste dans la base de données
$result =  $artiste->update();


//parametrage message succes echec
if ($result) {

    echo json_encode([
        "success" => true,
        "message" => "✅ Votre modification a été prise en compte."
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => " ❌ Aucune modification effectuée."
    ]);
}


/*reponse json attendu : exemple :



{
  "success": true,
  "message": "✅ Votre modification a été prise en compte."
}
  


*/