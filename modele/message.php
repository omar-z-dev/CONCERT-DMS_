<?php
/*
Classe message : gestion des objets message du MCD

*/
require_once __DIR__ . "/../core/model.php";
class message extends _model {

    protected $table  = "messages";
    protected $fields = [ 
    "contenu", 
    "date_msg" , 
    "expediteur" , 
    "destinataire"
    ];
    protected $links  = [ 
    "expediteur"   => "utilisateur",
    "destinataire" => "utilisateur" 
    ];

    /*=====================================================
      1.         get conversations       
    =======================================================*/
    /*function getConversation($idUtilisateur) {

        //role : recupere les messages de l'utilisateur connecté
        //param : idUtilisateur : id de l'utilisateur connecté
        //retour : tableau des messages

        $sql = "SELECT * FROM `$this->table` WHERE 
        expediteur = :idUtilisateur 
        OR 
        destinataire = :idUtilisateur ORDER BY date DESC";

        $req = $this->execute($sql, [
            ":idUtilisateur" => $idUtilisateur
        ]);
      
        $lignes = $req->fetchAll(PDO::FETCH_ASSOC);
        $objets = [];
        
        // get_class($this) retourne nom de la classe de l'objet courant (ex : "Projet" ou "Utilisateur")
        $className = get_class($this);
        
        foreach ($lignes as $ligne) {
            // Créer un nouvel objet de la même classe que l'objet courant, le charger avec la ligne, et le stocker dans le tableau des objets
            $objet = new $className();
            $objet->loadFromtab($ligne);
            $objets[] = $objet;
        }
        return $objets;
    }*/
    /*=====================================================
      1.         get detail conversations       
    =======================================================*/

    function getDetailConversation($idMe, $idHim) {
        //role : recupere les messages entre deux utilisateurs
        //param : idMe : id de l'utilisateur connecté et idHim : id de l'utilisateur dont on veut les messages
        //retour : tableau des messages

        $sql = "SELECT * FROM `$this->table`
                WHERE 
                (expediteur = :idMe AND destinataire = :idHim) 
                OR 
                (expediteur = :idHim AND destinataire = :idMe)
                ORDER BY date_msg ASC";

        $req = $this->execute($sql, [
            ":idMe" => $idMe,
            ":idHim" => $idHim
        ]);
      
        $lignes = $req->fetchAll(PDO::FETCH_ASSOC);
        $objets = [];
        
        // get_class($this) retourne nom de la classe de l'objet courant (ex : "Projet" ou "Utilisateur")
        $className = get_class($this);
        
        foreach ($lignes as $ligne) {
            // Créer un nouvel objet de la même classe que l'objet courant, le charger avec la ligne, et le stocker dans le tableau des objets
            $objet = new $className();
            $objet->loadFromtab($ligne);
            $objets[] = $objet;
        }
        return $objets;
    }


  /*=====================================================
      2.         get dernier message       
    =======================================================*/

    function getDernierMessage($idMe, $idHim){
        //role : recupere le dernier message entre deux utilisateurs
        //param : idMe : id de l'utilisateur connecté et : idHim : id de l'utilisateur dont on veut le dernier message
        //retour : tableau des messages (1 seul message)
        $sql = "SELECT * FROM `$this->table`
                WHERE 
                (expediteur = :idMe AND destinataire = :idHim)
                OR
                (expediteur = :idHim AND destinataire = :idMe)
                ORDER BY date_msg DESC
                LIMIT 1";

        $req = $this->execute($sql, [
            ":idMe" => $idMe,
            ":idHim" => $idHim
        ]);

        $ligne = $req->fetch(PDO::FETCH_ASSOC);

        if (!$ligne) {
            return null; 
        }

        $className = get_class($this);

        $objet = new $className();
        $objet->loadFromtab($ligne);

        return $objet;
    }
 


}
