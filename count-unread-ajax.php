<?php
/*controleur : compter le nombre de messages non lus pour l'utilisateur connecté
param : neant */

// Initialisations
include "libr/init.php";

//instancier un objet message_lu
$messageLu = new message_lu();

//compter le nombre de messages non lus pour l'utilisateur connecté 
echo $messageLu->countAllUnread($_SESSION["id"]);