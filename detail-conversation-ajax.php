<?php
/*controleur : afficher le detail d'une conversation entre l'utilisateur connecté et un destinataire
param : id du destinataire et id de l'utilisateur connecté */

// Initialisations
include "libr/init.php";

// recuperer les parametres

//get id vient de detail-conversation-ajax.php?id=" + id (fonction detailConversation() ) ; c"est l'id du destinataire de la conversation
$idDestinaire = $_GET["id"];

//id e l utilisateur connecté
$idexpediteur = $_SESSION["id"];

//instancier un message 
$message = new message();

//recuperer le tableau d objet de message echangé entre l utilisateur connecté et le destinataire
$result = $message->getDetailConversation($idexpediteur, $idDestinaire);


// Marquer les messages comme lus : au clic sur une conversation les messages sont marqués comme lus (maj de la table messages_lus)
$messageLu = new message_lu();
$messageLu->markAsRead($idexpediteur, $idDestinaire);


// Affichage
include "templates/fragments/detail-conversation.php";