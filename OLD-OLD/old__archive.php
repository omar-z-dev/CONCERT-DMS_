<?php
/*
Classe archive : gestion des objets archive du MCD

*/
require_once __DIR__ . "/../core/model.php";
class archive extends _model {

    protected $table  = "archives";
    protected $fields = [  
    "expediteur" , 
    "destinataire",
    "date_archive"
    ];
    protected $links  = [ 
    "expediteur"   => "utilisateurs",
    "destinataire" => "utilisateurs" 
    ];


/*=====================================================
      1.        trouver message archivés  
  =======================================================*/
    function estArchivee($idMe, $idHim) {
        //role : verifie si la conversation entre deux utilisateurs est archivée
        //param : idMe : id de l'utilisateur connecté et idHim : id de l'utilisateur dont on veut savoir si la conversation est archivée
        //retour : vrai si la conversation est archivée, faux sinon
        $sql = "SELECT id
                FROM `$this->table`
                WHERE expediteur = :idMe
                AND destinataire = :idHim";

        $req = $this->execute($sql, [
            ":idMe" => $idMe,
            ":idHim" => $idHim
        ]);

        return $req->fetch() !== false;
    }

/*=====================================================
      2.        supprimer  
  =======================================================*/
    function deleteConversation($idMe, $idHim){
        //role : supprime la conversation ARCHIVÉE entre deux utilisateurs
        //param : idMe : id de l'utilisateur connecté et idHim : id de l'utilisateur dont on veut supprimer la conversation
        //retour : neant
        $sql = "DELETE FROM `$this->table`
                WHERE (expediteur = :me AND destinataire = :him)
                OR (expediteur = :him AND destinataire = :me)";

        return $this->execute($sql, [
            ":me" => $idMe,
            ":him" => $idHim
        ]);
    }
}