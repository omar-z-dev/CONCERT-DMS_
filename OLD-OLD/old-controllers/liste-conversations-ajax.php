<?php // Initialisations
include "libr/init.php";

//recuperer l'utilisateur connecté
$user = userConnected();

//instancier un objet message
$message= new message();
//instancier un objet archive
$archive = new archive();

//recuperer le tableau d objets des conversations (tous les messages ou l'utilisateur connecté est impliqué) 
$resultMessage = $message->getConversation($user->id());

//recup ts les utilisateur 
$utilisateur = new utilisateur();
$allUsers = $utilisateur->listAll();
//debug
/*echo "<pre>";
print_r($resultMessage);
echo "</pre>";*/

//tableau des conversations
$conversations = [];

foreach($resultMessage as $message) {

    // si utilisateur connecté = expéditeur
    if ($message->value("expediteur") == $user->id()) {
        // alors l'autre utilisateur = destinataire
        $userId = $message->value("destinataire");

    } else {
        // sinon l'autre utilisateur = expéditeur
        $userId = $message->value("expediteur");
    }
     //SI CONVERSATION ARCHIVÉE → ON IGNORE
    if ($archive->estArchivee($user->id(), $userId)) {
        continue;
    }
    $conversations[] = $userId;
    // supprimer les doublons
    $conversations = array_unique($conversations);
}


require "templates/fragments/liste-conversations.php";
?>

