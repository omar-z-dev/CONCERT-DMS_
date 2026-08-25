<?php
/*
Classe artiste : gestion des objets artiste du MCD
*/

require_once __DIR__ . "/../core/model.php";

// Configuration de la classe enfant
class artiste extends _model {

    protected $table  = "artistes";
    protected $fields = [
    "id",
    "nom_scene" ,
    "presentation", 
    "description_musique",
    "type_musique",
    "offre",
    "region",
    "prix",
    "notifications_mail"
    ];
    protected $links  = [];




/*=======================================================================
      1.    recup récupérer les artistes par type de musique et région
===========================================================================*/
    function getArtisteByTypeRegion($type, $region) {
        // Rôle de la méthode: récupérer les artistes par type de musique et région
        // Paramètres : $type, $region
        // Retour : tableau d'objets artiste ou false en cas d'erreur

        $sql = "SELECT * FROM `$this->table` WHERE 1";

        $params = [];

        if (!empty($type)) {
            $sql .= " AND type_musique LIKE :type";
            $params[":type"] = "%$type%";
        }

        if (!empty($region)) {
            $sql .= " AND region LIKE :region";
            $params[":region"] = "%$region%";
        }

        $req = $this->execute($sql, $params);
        if ($req === false) {
            return [];
        }

        $lignes = $req->fetchAll(PDO::FETCH_ASSOC);
        $objets  = [];
        $className = get_class($this);

        foreach ($lignes as $ligne) {
            $objet = new $className();
            $objet->loadFromtab($ligne);
            $objets[] = $objet;
        }
        return $objets;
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