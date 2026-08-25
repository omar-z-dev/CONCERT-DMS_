<?php
/*controleur : afficher la liste des conversations de l'utilisateur connecté
param : neant */

// Initialisations diverses
require_once "libr/init.php";

// message de deconnection de l'utilisateur

//recuperer l'utilisateur connecté
$user = userConnected();

//debug
/*echo "<pre>";
print_r($user);
echo "</pre>";*/

//trouver les conversations de l'utilisateur connecté

//!getMesConversations selectionne archive = 0 pour ne pas recuperer les conversations archivées

$convHim = new participant_conversation();
$convHim = $convHim->getMesConversations($user->id());

//liste des destinataires de l'utilisateur connecté
$listeConversations = [];


//parcourir le tableau des objet qui contient les id des destinataires de l'utilisateur connecté
foreach ($convHim as $conv) {

    $utilisateurConv = new utilisateur();

    //charger l'utilisateur correspondant à l'id de la conversation
    $utilisateurConv->load($conv->value("utilisateur_id"));

    if ($utilisateurConv->value("role") == "artiste") {

        //instancier un objet artiste
        $artiste = new artiste();

        //charger un artiste pour recuperer son nom de scene car il sera affiché dans la liste des conversations de l'utilisateur connecté

        $artiste->load($conv->value("utilisateur_id"));
        $nom = $artiste->value("nom_scene");

    } elseif ($utilisateurConv->value("role") == "organisateur") {

        //instancier un objet organisateur dans le cas ou le destinataire est un organisateur 
        $organisateur = new organisateur();

        //charger un organisateur pour recuperer son nom car il sera affiché dans la liste des conversations de l'utilisateur connecté
        $organisateur->load($conv->value("utilisateur_id"));

        $nom = $organisateur->value("nom");
    }

    //instancier un objet message
    $messageObj = new message();

    //recuperer le dernier message de la conversation

    $dernierMessage = $messageObj->getDernierMessage( 
        $_SESSION["id"],$conv->value("utilisateur_id"));

    $listeConversations[] = [
        "id"              => $conv->value("utilisateur_id"),
        "nom"             => $nom,
        "dernier_message" => $dernierMessage->value("contenu") ?? "",
        "date"            => $dernierMessage->value("date_msg") ?? "",
        "expediteur"      => $dernierMessage->value("expediteur"),
        "conversation_id" => $conv->value("conversation_id"),
    ];

}

/*echo "<pre>";
print_r($listeConversations);
echo "</pre>";*/

//template d'affichage de la liste des conversations de l'utilisateur connecté
require "templates/fragments/liste-conversations.php";