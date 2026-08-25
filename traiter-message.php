<?php
/*controleur : traiter l'envoi d'un message entre deux utilisateurs
param : id : id du destinataire, message : contenu du message et expediteur : id de l'utilisateur connecté */

// Initialisations
include "libr/init.php";

// recuperer les parametres

$destinataireId = $_POST   ["id"] ?? "";
$message        = $_POST   ["message"] ?? "";
$expediteur     = $_SESSION["id"] ?? "";

// charger utilisateur destinataire
$destinataire = new utilisateur();
$destinataire->load($destinataireId);


//chercher si une conversation existe entre l'utilisateur connecté et le destinataire
$participantConv = new participant_conversation();

//ca renvois un tableau avec l'id de la conversation si elle existe sinon ca renvois un tableau vide
$conversation = $participantConv->getConversation($destinataireId, $expediteur); 


//creer une conversation si elle n'existe pas entre les deux utilisateurs et ajouter dzs la table participant_conversation les deux utilisateurs

if (empty($conversation)) {

    //creer une conversation si elle n'existe pas
    $NewConversation = new conversation();
    $NewConversation->set("date_creation", date("Y-m-d H:i:s"));
    $NewConversation->insert();

    //recuperer l'id de la conversation qui sera utilisé pour inserer les deux utilisateurs dans la table participant_conversation
    $conversationId = $NewConversation->id();

    //inserer les deux utilisateurs dans la table participant_conversation
    $participantConv->addParticipants($conversationId, [$expediteur, $destinataireId
    ]);

    } else {

        // reactiver ( apres avoir été archivé) la conversation si elle existe déjà
        $conversationId = $conversation[0]->get("conversation_id");
        $participantConv->reactivateConversation($conversationId);
}

//instancier un message
$messageInsert = new message();   

//Assigner les paramètre 
$messageInsert->set("contenu", $message);
$messageInsert->set("expediteur", $expediteur);
$messageInsert->set("destinataire", $destinataireId);
$messageInsert->set("date_msg", date("Y-m-d H:i:s"));

//inserer le message dans la BDD
$messageInsert->insert();