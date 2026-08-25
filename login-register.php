<?php
/*controleur : gérer l'authentification et l'inscription des utilisateurs
param : action : login ou register */

// Initialisations
require_once "libr/init.php";

// Récupération des paramètres pour differencier entre login ou register
$action = $_GET["action"] ?? "";

// Gestion des actions des deux cas : 
switch ($action){

    // !cas authentification de l'utilisateur
    case "login":

        //instancier un utilisateur
        $user = new utilisateur();
        //assigner les parametre de l'utilisateur
        $email    = $_POST["email"] ?? "";
        $password = $_POST["password"] ?? "";
      
        //verifier si l'utilisateur existe ds la BDD
        $verifuser = $user->login($email, $password);

        if ($verifuser){
            
            //creer la session pour stocker les info de l'utilisateur dans $_SESSION
            //var_dump($user);  exit;
            connection($user);

            //rediriger vers dashboard
            header("Location: dashbord.php"); 
            exit;
        }
            //message d'erreur a afficher sur la page d'accueil stocké dans $_SESSION
            $_SESSION["error_login"] = "😱 Email ou mot de passe incorrect";
            header("Location: index.php");
            exit;

    // !  **********  Cas creation du compte  ***********************

    case "register":

        //instancier un objet utilisateur
        $user = new utilisateur();

        //recuperer les parametres 
        $email    = trim($_POST["email"] ?? "");
        $password = trim($_POST["password"] ?? "");
        $role     = trim($_POST["role"] ?? "");
    
        // verifier si tous les champs sont remplis
        if (empty($email) || empty($password)) {
            //message d'erreur a afficher sur la page d'accueil stocké dans $_SESSION
            $_SESSION["error_register"] = "Tous les champs sont obligatoires ❌";
            header("Location: index.php");
            exit;
        }
         // Vérifier le rôle
        if (!in_array($role, ["artiste", "organisateur"], true)) {
            $_SESSION["error_register"] = "Rôle invalide ❌";
            header("Location: index.php");
            exit;
        }

        //verifier si email valide 

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION["error_register"] = "Email invalide ❌";
            header("Location: index.php");
            exit;
        }

        //verifier si email est unique

        if ($user->findBy("email", $email)) {
            $_SESSION["error_register"] = "Cet email existe déjà ❌";
            header("Location: index.php");
            exit;
        }

        //assigner les parametre de l'utilisateur
        $user->set("email", $email);
        $user->set("mdp", $password);
        $user->set("role", $role);
        $user->set("date_inscription", date("Y-m-d H:i:s"));

        // ajouter l'utilisateur dans la BDD 
        $userRegister = $user->register();

        //si l'utilisateur vient d etre inscrit dans la BDD, on enregistre les info de l'utilisateur dans la table artiste ou organisateur selon le role choisi
        if ($userRegister){

            $utilisateurId = $user->id();
            if ($role === "artiste") {
                $artiste = new artiste();

                $artiste->set("id", $utilisateurId);
                $artiste->set("nom_scene", $_POST["nom_scene"]);
                $artiste->set("presentation", $_POST["presentation"]);
                $artiste->set("description_musique", $_POST["description_musique"]);
                $artiste->set("type_musique", $_POST["type_musique"]);
                $artiste->set("prix", $_POST["prix"]);
                $artiste->set("offre", $_POST["offre"]);
                $artiste->set("region", $_POST["region"]);
                $artiste->set("notifications_mail", isset($_POST["notifications_mail"]) ? 1 : 0);
                
                //inserer l'artiste dans la BDD
                $artiste->insert();
            } else {
                $organisateur = new organisateur();

                $organisateur->set("id", $utilisateurId);
                $organisateur->set("nom", $_POST["nom"]);
                $organisateur->set("ville", $_POST["ville"]);
                $organisateur->set("description_lieu", $_POST["description_lieu"]);
                $organisateur->set("notifications_mail", isset($_POST["notifications_mail"]) ? 1 : 0);

                //inserer l'organisateur dans la BDD
                $organisateur->insert();
            }

            //message de confirmation de creation de compte
            $_SESSION["success_register"] = "✅ Compte créé avec succes";
            header("Location: index.php");
            exit;

        } else {
            
            //message d'erreur création compte
            $_SESSION["error_register"] = "😱 Erreur création compte";
            require "index.php";
            break;
        }
    //  Cas par défaut (si aucun cas n'est trouvé): redirection vers la page d'accueil 
    default:
    require "index.php";
}
