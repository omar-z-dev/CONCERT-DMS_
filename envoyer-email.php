<?php
/*controleur : envoyer un email à un artiste
param : id_artiste : id de l'artiste, objet : objet du message et message : contenu du message */

// Initialisations diverses
require_once "libr/init.php";

// récupération des parametres

$idArtiste = $_POST["id_artiste"];
$objet     = $_POST["objet"];
$message   = $_POST["message"];

// Vérification des paramètres si ils sont vides
if (empty($objet) || empty($message)) {

    $_SESSION["email-vide"] = "❌ Veuillez remplir l'objet et le message";
    
    header("Location: form-email.php?id=" . $idArtiste);
    exit;
}

 
    

//instancier un utilisateur
$utilisateur = new utilisateur($idArtiste);

//recuperer l email de l utilisateur
$emailArtiste = $utilisateur->get("email");

//utiliser la fonction d'envoi d'email cree dans libr/emailer.php
//test fait avec un email reel
envoyerEmail("zaoudio@yahoo.fr",$objet,$message);



if (envoyerEmail("zaoudio@yahoo.fr", $objet, $message)) {

    $_SESSION["success"] = "Votre message a été envoyé avec succès ✅";
} else {

    $_SESSION["error"] = "Erreur lors de l'envoi ❌";
}

header("Location: dashbord.php");
exit;