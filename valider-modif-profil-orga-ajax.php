<?php
/*controleur : valider la modification du profil de l'utilisateur connecté
param : nom, ville, description_lieu, notifications_mail */

// Initialisations
include "libr/init.php";

//instancier un objet organisateur
$organisateur = new organisateur($_SESSION["id"]);


$organisateur->set("nom", $_POST["nom"]);
$organisateur->set("ville", $_POST["ville"]);
$organisateur->set("description_lieu", $_POST["description_lieu"]);
$organisateur->set("notifications_mail",isset($_POST["notifications_mail"]) ? 1 : 0
);


//mise a jour dans la base de données
$result =  $organisateur->update();

// Paramétrage message succès / échec
if ($result) {

    echo json_encode([
        "success" => true,
        "message" => "✅ Votre modification a été prise en compte."
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "❌ Aucune modification effectuée."
    ]);
}