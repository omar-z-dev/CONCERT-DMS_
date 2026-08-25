<?php
include "libr/init.php";

// Récupération des paramètres
$idHim = $_GET["idHim"];
$idMe  = $_SESSION["id"];

//instancier un objet message
$msg = new message();
$msg->markAsRead($idMe, $idHim);
