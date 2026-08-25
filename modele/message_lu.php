<?php
/*
Classe message : gestion des objets message du MCD

*/
require_once __DIR__ . "/../core/model.php";
class message_lu extends _model {

    protected $table  = "messages_lus";
    protected $fields = [ 
    "message_id", 
    "utilisateur_id", 
    "date_lecture", 
    ];

    protected $links  = [ 
   
    ];

    /*=====================================================
      1.         update message to read       
    =======================================================*/
    function markAsRead($idMe, $idHim){
        //role : marquer le message comme lu
        //param : idMe : id de l'utilisateur connecté et idHim : id de l'utilisateur dont on veut marquer le message comme lu   
        //retour : aucun
        $sql = "INSERT INTO messages_lus (message_id, utilisateur_id, date_lecture)

        SELECT m.id, :idMe, NOW()
        FROM messages m

        WHERE m.expediteur = :idHim
        AND m.destinataire = :idMe

        AND NOT EXISTS (
        SELECT 1
        FROM messages_lus ml
        WHERE ml.message_id = m.id
        AND ml.utilisateur_id = :idMe
        )";

        $this->execute($sql, [
            ":idMe" => $idMe,
            ":idHim" => $idHim
        ]);
    }

    /*=====================================================
      2.         number of unread messages     
    =======================================================*/
    function countUnread($idMe, $idHim){
        //role : compter le nombre de messages non lus entre deux utilisateurs
        //param : idMe : id de l'utilisateur connecté et idHim : id de l'utilisateur dont on veut compter le nombre de messages non lus
        /*retour : le nombre de messages non lus
        reçus par moi
        pas encore présents dans messages_lus*/

         $sql = "SELECT COUNT(*) AS nb_unread

            FROM messages m

            LEFT JOIN messages_lus ml
                ON ml.message_id = m.id
                AND ml.utilisateur_id = :idMe

            WHERE m.destinataire = :idMe
            AND m.expediteur = :idHim
            AND ml.message_id IS NULL
        ";

        $req = $this->execute($sql, [
            ":idMe" => $idMe,
            ":idHim" => $idHim
        ]);

        $result = $req->fetch(PDO::FETCH_ASSOC);

        return $result["nb_unread"] ?? 0;
    }
 
    /*=====================================================
      3.         nombre total de messages non lus     
    =======================================================*/
    function countAllUnread($idMe){
        //role : compter le nombre de messages non lus pour l'utilisateur connecté
        //param : idMe : id de l'utilisateur connecté
        //retour : le nombre de messages non lus

        $sql = "SELECT COUNT(*) AS nb_unread
                FROM messages m

                LEFT JOIN messages_lus ml
                    ON ml.message_id = m.id
                    AND ml.utilisateur_id = :idMe

                WHERE m.destinataire = :idMe
                AND ml.message_id IS NULL";

        $req = $this->execute($sql, [
            ":idMe" => $idMe
        ]);

        $result = $req->fetch(PDO::FETCH_ASSOC);
        return $result["nb_unread"] ?? 0;
    }

}