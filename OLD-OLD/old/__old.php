<?php

/*
Classe générique "modèle" permettan de gérer un objet quelconque du MCD

*/


class _model {

    // dérire le modèle conceptuel
    protected $table = "";
    protected $fields = [];     // tableau des noms des champs du modèle conceptuel
    protected $links = [];      // tableau avec nomdDuChamp => nom de l'objet pointé 

        
    //exemple :
    class tache extends _model{
        protected $table = "tache";

        protected $fields = [
            "id",
            "titre",
            "user_id"
        ];
        /*
    💡 Traduction humaine
        quand tu vois user_id,
        charge un objet utilisateur */

        /*💡 Phrase clé :

        👉 $links est une “carte” écrite par le développeur pour expliquer les relations entre les tables et les classes PHP.
        👉 décrit les relations.
        */

        protected $links = [
            "user_id" => "utilisateur"
        ];
    }


    // valeurs et infos internes
    protected $id = null;       // valeur de la clé primaire
    protected $values = [];    // valeurs des autres colonnes [ nomChamp => valeur, ....]
    protected $linkedObjects = [];      // Les objets liés : [ nomChamp => objet ]

 /* 1. load(1)
    ↓
    2. SQL → données tache
    ↓
    3. values remplis
    ↓
    4. lecture $links
    ↓
    5. load utilisateur (id=5)
    ↓
    6. linkedObjects rempli
    
    4. Création objet
        $user = new utilisateur();
        $user->load(5);
    5. Stockage objet complet car $user est un objet utilisateur 
        (new utilisateur())
        puis $user->load(5); 👉 remplit cet objet avec les données SQL.
        et on aura :
            objet utilisateur complet
                ├── id = 5
                ├── nom = Dupont
                └── email = ...

        🚀 Ensuite :
        $this->linkedObjects["user_id"] = $user;
        👉 PHP stocke EXACTEMENT ce qu’il y a dans $user.




        $this->values["user_id"] = 5
        $this->linkedObjects["user_id"] = $user;
    
    */

    function is() {
        // Rôle : l'objet existe-il (est-il dans la BDD)
        // Paramètre : néant
        // Retour : true si il existe, false sinon

        return !empty($this->id);
    }

    // getters et des setters
    function get($nom) {
        // Rôle : récupérer l'atribut $nom (valeur dans le modèle conceptuel : pour un champ correspondant à un lien, on récupère l'objet pointé)
        // Paramètres : 
        //      $nom : nom de l'atrribut
        // Retour : l'attribut (valeur directe ou objet) ou ull si inexistant

        // Si le champ n'existe pas : erreur
        if ( ! in_array($nom, $this->fields)) return null;

        // Le champ existe : si c'est un lien, on va retourner l'objet lié
        if (isset($this->links[$nom])) return $this->getLink($nom);

        // Le champ existe et n'est pas un lien : on le retourne tel quel (null si il n'a pas de valeur
        if (isset($this->values[$nom])) return $this->values[$nom];
        else return null;
    }

    function getLink($nom) {
        // Rôle : récupérer l'objet pointé par le champ $nom
        // Paramètres : 
        //      $nom : nom de l'atrribut
        // Retour : l'objet pointé, si ce n'est pas un lien, on retourn un objet de la classe _model
        
        // Si le champ n'est pas un lien :
        if ( ! isset($this->links[$nom])) return new _model();

        // est-til déjà stocké ?
        if (isset($this->linkedObjects[$nom])) return $this->linkedObjects[$nom];

        $nomObjetPointe = $this->links[$nom];
        $objet = new $nomObjetPointe();
        if (isset($this->values[$nom])) $objet->load($this->values[$nom]);

        // Mémoriser l'objet chargé
        $this->linkedObjects[$nom] = $objet;
        return $objet;


    }


    function id() {
        // Rôle : récupérer la valeur de l'id
        // Paramètres : néant
        // Retour : la valeur de l'id

        return $this->id;
    }



    function set($nom, $valeur) {
        // Rôle : donner une valeur à l'attribut $nom
        // Paramètres : 
        //      $nom : nom de l'attribut
        //      $valeur : valeur à lui donner
        // Retour : true si réussi, false sinon

        // On s'assure que l'on a un champ (que $nom est bien un champ)
        if ( ! in_array($nom, $this->fields)) return false;

        $this->values[$nom] = $valeur;  
    }

    function value($nom) {
        // Rôle : récupérer la valeur physqiue (donc l'id pour les objets liés) de l'attribut $nom
        //      $nom : nom de l'atrribut
        // Retour : l'attribut (valeur directe
       
    }

    function html($nom) {
        // Rôle : récupérer la valeur html l'attribut $nom (qui n'est pas un lien)
        //      $nom : nom de l'atrribut
        // Retour : l'attribut encodé en HTML

        // Si c'est un attribut "simple : on se contente d'encoder en html la valeur
        // Si c'est un objet : il faudrait aler cherche son nom (donc poir l'instant on ne fera rien)
       
    }

    // Méthodes pour "sychroniser" avec la BDD
    function load($id) {
        // Rôle : chargement de l'objet courant depuis la BDD, ave le ligne de clé primaire $id
        // Paramètres :
        //      $id : valeur de l'id cherché
        // retour : true si réussi, false sinon

        // Remise à zéro l'objet
        $this->id = 0;
        $this->values = [];
        $this->linkedObjects = [];

        // Passer une requête sur la BDD pour récupérer la ligne
        // Requête sql
        $sql = "SELECT " . $this->listFieldsForSql() . " FROM `$this->table` WHERE `id` = :id";
        $req = $this->execute($sql, [ ":id" => $id]);

        // A-t-on récupéré un ligne .
        $lignes = $req->fetchAll(PDO::FETCH_ASSOC);
        if (empty($lignes)) return false;

        // Transférer le résultat (tableau) dans les attribut $this->values et $this->id
        $this->loadFromtab($lignes[0]);

        return $this->is();
    }

    // insert
    // delete
    // update
    // listAll (liste complète)


    // Méthodes utiles

    function loadFromtab($tableau) {
        // Rôle : charger l'objet courant (ses attributs) depuis un tableau indexé
        // Paramètres :
        //      $tableau : tabelau contenant les noms des attributs en index et les valeurs en valeur
        // Retour : true si  réussi, false sinon

        // Pour chaque attribut de l'objet (or id)
        foreach($this->fields as $nomChamp) {
            // Si il existe dans le tableau
            if (isset($tableau[$nomChamp])) {
                // On met à jour la valeur
                $this->set($nomChamp, $tableau[$nomChamp]);
            }
        }

        // ON accepte l'id que si il n'est pas déjà existant
        if (empty($this->id) and isset($tableau["id"])) {
            $this->id = $tableau["id"];
        }

        return true;

    }


    function execute($sql, $param = []) {
        // Rôle : exécuter une requête et retourner l'objet requete exécutée
        // Paramètres : 
        //      $sql : texte de la requête SQL, ave des paramètres :xxx
        //      $param : tabelau donnant la valeur des paramètres :xxx
        // Retour : objet requête exécutée, ou false en cas d'erreur

        global $bdd;

        // Préparer une requête
        $req = $bdd->prepare($sql);
        if ($req == false) {
            return false;
        }
        if ( ! $req->execute($param)) {
            return false;
        }

        return $req;


    }

    function listFieldsForSql() {
        // Rôle : retourner la chaine SQL avec la liste des champs de cet objet
        // PAamètres : néant
        // Rerour : texte (champs séparés par ,)

        $sql = "`id`";
        // POur chaque champ, l'ajouter au texte (avec les ` et la , devant)
        foreach ($this->fields as $nomChamp) $sql .= ",`$nomChamp`";

        return $sql;
    }

    function setFieldsForSql() {
        // Rôle : construit la chaine SQL : SET nomChamp1 = :nomChamp1, nomChamp2 = :nomChamp2 ...
        // Paramètres : néant (on prend tous les champs de l'objet)
        // Retour : la chaine

        $tab = [];
        foreach($this->fields as $nom) $tab[] = "`$nom` = :$nom";

        return "SET " . implode(",", $tab);

    }

    function paramForSql() {
        // Rôle : construit le tableau des paramètres [ ":nomChamp1" => valeur1, .... ]
        // Paramètres : néant (on prend tous les champs de l'objet)
        // Retour : le tableau

        $tab = [];
        foreach($this->fields as $nom) {
            if (isset($this->values[$nom])) $tab[":$nom"] = $this->values[$nom];
            else $tab[":$nom"] = null;
        }
        return $tab;

    }




}




$message = new message();

$conversations = $message->getConversations($_SESSION["id"]);


foreach($messages as $message): ?>

    <div class="message">

        <?= htmlspecialchars($message->value("contenu")) ?>

    </div>

<?php endforeach; ?>


$conversations = [];

foreach($messages as $message) {

    // si je suis l'expéditeur
    if ($message["expediteur_id"] == 1) {

        $autreUser = $message["destinataire_id"];

    } else {

        $autreUser = $message["expediteur_id"];
    }

    // éviter doublons
    if (!in_array($autreUser, $conversations)) {

        $conversations[] = $autreUser;
    }
}



<form action="envoyer-message.php" method="POST">

    <input type="text"
<<<<<<< HEAD
           name="nom"
           placeholder="nom utilisateur">
=======
           name="pseudo"
           placeholder="Pseudo utilisateur">
>>>>>>> de04e2e76b1514bca42747f62c3aca4abbe9f311

    <textarea name="contenu"
              placeholder="Votre message"></textarea>

    <button type="submit">
        Envoyer
    </button>

</form>

SELECT m.contenu, m.date, u1.nom AS expediteur, u2.nom AS destinataire FROM message m JOIN utilisateur u1 ON m.expediteur_id = u1.id JOIN utilisateur u2 ON m.destinataire_id = u2.id