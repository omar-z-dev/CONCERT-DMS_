<?php
/*controleur : archiver une conversation pour un utilisateur connecté
param : idConversation : id de la conversation et idMe : id de l'utilisateur connecté 
*/


// Initialisations
include "libr/init.php";


//recuperer les parametres
$idMe  = $_SESSION["id"];
$idConversation = $_GET["id"];

var_dump($_GET);
var_dump($_SESSION["id"]);

//instancier un objet participant_conversation pour archiver la conversation pour l'utilisateur connecté
$msgToArchive = new participant_conversation();

//archiver la conversation

//!archiveConversation update archive = 1 dans la table participant_conversation pour l'utilisateur connecté
$msgToArchive->archiveConversation($idConversation, $idMe);