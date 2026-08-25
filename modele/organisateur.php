<?php
/*
Classe organisateur : gestion des objets organisateur du MCD
*/

require_once __DIR__ . "/../core/model.php";

// Configuration de la classe enfant
class organisateur extends _model {

    protected $table  = "organisateurs";
    protected $fields = [
    "id",
    "nom" ,
    "ville", 
    "description_lieu",
    "notifications_mail"
    ];
    protected $links  = [];

    /*=====================================================
      1.     authentifier un organisateur
    =======================================================*/
    function login($email, $password) {
        // Rôle de la méthode: authentifier un organisateur (verifier si l organisateur existe ds la BDD)
        // Paramètres : $email, $password
        // Retour : true ou false  

        // Création de la requête
        $sql = "SELECT * FROM `$this->table` where `email` = :email";
        // Valoriser l'identifiant, ds ce cas l'email
        $param = [
            ":email" => $email,
        ]; 

        global $bdd;
        $req = $bdd->prepare($sql);
        // On vérifie que $req n'est pas false (si c'st false on arrête)
        if (!$req) {    // équivalent à if ($req != true)    cad if ($req == false)
            // Eventuellement message d'erreur (en debug seulement)
            return false;
        }
        if (!$req->execute($param)) {
            // Eventuellement message d'erreur (en debug seulement)
            echo $sql;
            return false;
        }
        //recuperer l'utilisateur en objet sans passer par tableau
        $user = $req->fetch(PDO::FETCH_ASSOC);
        
        //si l'organisateur n'existe pas return false , stop la fonction
        if (!$user) {
            return false;
        }
        //verifier le mot de passe si ca match avec celui de la BDD

        if (!password_verify($password,  $user["mdp"])) {
            return false;
        }
        //remplir l'objet $user :
        $this->loadFromtab($user);
        return true;
    }

    /*=====================================================
      2.     register un utilisateur
    =======================================================*/
    function register(){
        // Rôle de la méthode: register un utilisateur
        // Paramètres : neant
        // Retour : true ou false

        // 1.hash du mot de passe avant insertion

        // 2.la methode value($nom) (utilisée ci dessous) decrite ds la classe _model permet de recuperer la valeur physique, le tableau values [] est rempli auparavant par le  : $this->set("mdp", email) du controleur login-register;

        $this->set("mdp", password_hash($this->value("mdp"), PASSWORD_DEFAULT));

        // OBJET ACTUEL : insertion en base avec la methode insert() decrite ds la classe _model

        //Info : la methode ParamsForSql() recupere [
            //":email" => "a@mail.com",
            //":mdp" => "$2y$10$...",

        return $this->insert();
    }

    /*=====================================================
      3.     recup l'objet utilsateur par son nom
    =======================================================*/
    function findBy($field, $value) {
        //role de la fonction : trouver un objet par un champ donné et charger ses données dans l'objet courant
        //parametres : $field : le nom du champ à rechercher, $value : la valeur à rechercher
        //retour : true si trouvé, false sinon

        $sql = "SELECT * FROM `$this->table`
                WHERE $field = :value";

        $req = $this->execute($sql, [
            ":value" => $value
        ]);
        
        $lignes = $req->fetchAll(PDO::FETCH_ASSOC);
        if (empty($lignes)) return false;

        // Transférer le résultat (tableau) dans les attribut $this->values et $this->id
        $this->loadFromtab($lignes[0]);

        return $this->is();
    }
}

























// Utilisation
/*$user = new utilisateur();

$user->set('nom', 'Jean Dupont');
$user->set('email', 'jean@example.com');
$user->set('age', 32);
$user->set('ville', 'Paris');
$user->set('pays', 'France');

// À la fin, $values contient :
print_r($user->values);

// Résultat :
Array
(
    [nom] => Jean Dupont
    [email] => jean@example.com
    [age] => 32
    [ville] => Paris
)*/