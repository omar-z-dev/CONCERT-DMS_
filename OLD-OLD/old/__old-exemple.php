<?php
//Utilisation complète dans la méthode save()
class _model {
    protected $pdo;  // connexion PDO
    
    public function save() {
        // CAS 1 : INSERT (nouvel enregistrement, pas encore d'id)
        if ($this->id === null) {
            // Construction de la requête INSERT
            $champs = implode(',', array_map(function($champ) {
                return "`$champ`";
            }, $this->fields));
            
            $parametres = implode(',', array_map(function($champ) {
                return ":$champ";
            }, $this->fields));
            
            $sql = "INSERT INTO {$this->table} ($champs) VALUES ($parametres)";
            
            // 👉 UTILISATION DE paramForSql()
            $params = $this->paramForSql();
            
            $stmt = $this->pdo->prepare($sql);
            if ($stmt->execute($params)) {
                $this->id = $this->pdo->lastInsertId();
                return true;
            }
            return false;
        }
        
        // CAS 2 : UPDATE (enregistrement existant)
        else {
            // 👉 UTILISATION DE setFieldsForSql()
            $sql = "UPDATE {$this->table} " . $this->setFieldsForSql() . " WHERE id = :id";
            
            // 👉 UTILISATION DE paramForSql()
            $params = $this->paramForSql();
            $params[':id'] = $this->id;  // ajout de l'id pour le WHERE
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($params);
        }
    }
}

////////////////////////////////////***/

// Configuration d'un modèle
class Projet extends _model {
    protected $table = "projets";
    protected $fields = ['titre', 'description', 'montant_recherche', 'date_fin', 'user_id'];
}

// --- EXEMPLE 1 : INSERT (nouveau projet) ---
$projet = new Projet();
$projet->set('titre', 'Jardin partagé');
$projet->set('description', 'Création d\'un jardin communautaire');
$projet->set('montant_recherche', 3000);
$projet->set('date_fin', '2025-06-30');
$projet->set('user_id', 5);

$projet->save();

// Ce qui se passe à l'intérieur :
// 1. $this->id === null → on fait un INSERT
// 2. paramForSql() retourne :
//    [
//        ':titre' => 'Jardin partagé',
//        ':description' => 'Création d\'un jardin communautaire',
//        ':montant_recherche' => 3000,
//        ':date_fin' => '2025-06-30',
//        ':user_id' => 5
//    ]
// 3. SQL généré :
//    INSERT INTO projets (`titre`,`description`,`montant_recherche`,`date_fin`,`user_id`)
//    VALUES (:titre,:description,:montant_recherche,:date_fin,:user_id)
// 4. Exécution avec les paramètres


// --- EXEMPLE 2 : UPDATE (modification d'un projet existant) ---
$projet = new Projet();
$projet->load(3);  // charge le projet ID 3 depuis la BDD
$projet->set('montant_recherche', 3500);  // modification
$projet->set('date_fin', '2025-07-15');   // modification

$projet->save();

// Ce qui se passe à l'intérieur :
// 1. $this->id = 3 (existe) → on fait un UPDATE
// 2. setFieldsForSql() retourne :
//    "SET `titre` = :titre, `description` = :description, 
//       `montant_recherche` = :montant_recherche, `date_fin` = :date_fin, 
//       `user_id` = :user_id"
// 3. paramForSql() retourne (les valeurs actuelles, y compris celles non modifiées) :
//    [
//        ':titre' => 'Jardin partagé',
//        ':description' => 'Création d\'un jardin communautaire',
//        ':montant_recherche' => 3500,      // ← modifié
//        ':date_fin' => '2025-07-15',       // ← modifié
//        ':user_id' => 5
//    ]
// 4. SQL généré :
//    UPDATE projets SET `titre` = :titre, `description` = :description,
//    `montant_recherche` = :montant_recherche, `date_fin` = :date_fin,
//    `user_id` = :user_id WHERE id = :id
// 5. On ajoute ':id' => 3 aux paramètres
// 6. Exécution

////////////////

class _model {
    protected $pdo;
    protected $table = "";
    protected $fields = [];
    protected $values = [];
    protected $id = null;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function save() {
        if ($this->id === null) {
            // INSERT
            $champs = '`' . implode('`,`', $this->fields) . '`';
            $params = ':' . implode(',:', $this->fields);
            $sql = "INSERT INTO {$this->table} ($champs) VALUES ($params)";
            
            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute($this->paramForSql());
            
            if ($result) {
                $this->id = $this->pdo->lastInsertId();
            }
            return $result;
        } else {
            // UPDATE
            $sql = "UPDATE {$this->table} " . $this->setFieldsForSql() . " WHERE id = :id";
            $params = $this->paramForSql();
            $params[':id'] = $this->id;
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($params);
        }
    }
    
    function setFieldsForSql() {
        $tab = [];
        foreach($this->fields as $nom) {
            $tab[] = "`$nom` = :$nom";
        }
        return "SET " . implode(",", $tab);
    }
    
    function paramForSql() {
        $tab = [];
        foreach($this->fields as $nom) {
            $tab[":$nom"] = $this->values[$nom] ?? null;
        }
        return $tab;
    }
}