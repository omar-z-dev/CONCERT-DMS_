<?php
/*
Classe participant_conversation : gestion des objets participant_conversation du MCD

*/
require_once __DIR__ . "/../core/model.php";
class participant_conversation extends _model {

    protected $table  = "participants_conversations";
    protected $fields = [ 
        "utilisateur_id", // id de l'utilisateur connecté
        "conversation_id",
        "archive",
        "date_archive",
        "nom"
    ];
    protected $links  = [ 
    
    ];

   /*======================================================
      1.         get conversations       
   =======================================================*/
    function getConversation($destinataireId, $idUtilisateur) {

        //role : recupere les conversations entre deux utilisateurs
        //param : idUtilisateur : id de l'utilisateur connecté et destinataireId : id de l'utilisateur dont on veut les messages
        //retour : tableau des conversations

        $sql = "SELECT conversation_id
                FROM `$this->table`
                WHERE utilisateur_id IN (:u1, :u2)
                GROUP BY conversation_id
                HAVING COUNT(*) = 2";

        $req = $this->execute($sql, [
            ":u1" => $idUtilisateur,
            ":u2" => $destinataireId
        ]);

        $lignes = $req->fetchAll(PDO::FETCH_ASSOC);
        $objets = [];
        $className = get_class($this);

        foreach ($lignes as $ligne) {

            $objet = new $className();
            $objet->loadFromTab($ligne);

            $objets[] = $objet;
        }

        return $objets;
    }
 
   /*======================================================
      2.         add participants       
   =======================================================*/
   function addParticipants($conversationId, $users) {

        //role : ajoute les participants d'une conversation
        //param : conversationId : id de la conversation et users : tableau des utilisateurs
        //retour : neant
        foreach ($users as $userId) {
            $user = new utilisateur();
            $user->load($userId);

            if ($user->get("role") == "artiste") {

                $artiste = new artiste();
                $artiste->load($userId);
                $nom = $artiste->get("nom_scene");

            } else {

                $organisateur = new organisateur();
                $organisateur->load($userId);
                $nom = $organisateur->get("nom");
            }

            $this->set("conversation_id", $conversationId);
            $this->set("utilisateur_id", $userId);
            $this->set("nom", $nom);
            $this->set("archive", 0);
            $this->set("date_archive", null);

            $this->insert();
        }

        return true;
    }


    /*======================================================
      3.         get participants       
    =======================================================*/
    function getMesConversations($idUtilisateur){
        //role : recupere les conversations de l'utilisateur connecté
        //param : idUtilisateur : id de l'utilisateur connecté
        //retour : tableau des conversations


        $sql = "SELECT
                pc2.utilisateur_id,
                pc.conversation_id

                FROM participants_conversations pc

                JOIN participants_conversations pc2
                ON pc.conversation_id = pc2.conversation_id

                WHERE pc.utilisateur_id = :moi
                AND pc2.utilisateur_id <> :moi
                AND pc.archive = 0";
              

        $req = $this->execute($sql, [
            ":moi" => $idUtilisateur
        ]);

        $lignes = $req->fetchAll(PDO::FETCH_ASSOC);
        $objets = [];

        $className = get_class($this);
        foreach ($lignes as $ligne) {

            $objet = new $className();
            $objet->loadFromTab($ligne);
            $objets[] = $objet;
        }

        return $objets;

            /*[
                [
                    "utilisateur_id" => 17,
                    "conversation_id" => 1
                ],

                [
                    "utilisateur_id" => 10,
                    "conversation_id" => 1
                ]
            ];*/
    }

   /*======================================================
      4.         archiver une Conversation       
   =======================================================*/
    function archiveConversation($idConveration, $idMe) {
        //role : archiver une conversation
        //param : idMe : id de l'utilisateur connecté et idHim : id de l'utilisateur dont on veut archiver la conversation
        //retour : neant

        $sql = "UPDATE `$this->table`
        SET archive = 1,
            date_archive = NOW()
        WHERE conversation_id = :idConveration
        AND utilisateur_id = :idMe
        ";
        $this->execute($sql, [
            ":idConveration" => $idConveration,
            ":idMe"          => $idMe
        ]);

        return true;
    }

    /*======================================================
      5.         reactiver une Conversation       
    =======================================================*/

    function reactivateConversation($idConversation){
        //role : reactiver une conversation
        //param : idConversation : id de la conversation et idMe : id de l'utilisateur connecté et idHim : id de l'utilisateur dont on veut reactiver la conversation
        //retour : neant
        $sql = "UPDATE participants_conversations
            SET archive = 0,
                date_archive = NULL
            WHERE conversation_id = :idConversation
            /*AND utilisateur_id IN (:idMe)*/";

        $this->execute($sql, [
            ":idConversation" => $idConversation,
            /*":idMe"           => $idMe,*/
        ]);
    }

}