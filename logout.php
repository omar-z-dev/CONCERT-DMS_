<?php
/*controleur : deconnecter l'utilisateur
param : neant */

// Initialisations diverses
require_once "libr/init.php";
// deconnecter l'utilisateur

deconnect();

//debug
/*echo "<pre>"; echo "session ds logout doit etre vide: ";
print_r($_SESSION);
echo "</pre>";*/


// Afficher le template  
header("Location: index.php");
exit;

