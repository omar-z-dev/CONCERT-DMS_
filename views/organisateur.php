<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Organisateur</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php "<pre"; echo "session : ";
    print_r($_SESSION);
    echo "</pre>";
    ?>

    <h1>Espace Organisateur</h1>

    <p>Bienvenue dans votre espace <span style="color: #16914b; font-weight: bold"><?= $profil->html("nom") ?></span>👋</p>

    
    <!--  RECHERCHE ARTISTES -->
    <h2> Rechercher des artistes</h2>

    <form id="searchForm">
        <label>Type de musique :</label>
        <input type="text" id="type" name="type" placeholder="Rock, Jazz, Electro...">
        <br><br>

        <label>Ville / Région :</label>
        <input type="text" id="region" name="region" placeholder="Lyon, Paris...">
        <br><br>

        <button id="searchButton" type="submit">Rechercher</button>
    </form>

    <!--  message succes ou echec envoi email-->

    <?php if (!empty($_SESSION["success"])): ?>

        <p id="msg-success-echec" style="color:green; font-weight: bold">
            <?= $_SESSION["success"] ?>
        </p>

        <?php unset($_SESSION["success"]); ?>

    <?php endif; ?>

    <!-- ARTISTE -->

    <div id="resultat-recherche-artiste">
    </div>

    <!-- Zone pour ecrire le message -->
     
    <div id="zone-message"></div>

    <hr>
    <!--  NOTIFICATIONS -->
    <h2>🔔 Notifications</h2>

    <p>
        Messages non lus :
        <!--  nombre de unread au chargement de la page -->
        <strong id="nb-unread-total">
            <?= $totalUnread ?>
        </strong>
    </p>

    <!--  MESSAGERIE -->
    <div class ="messagerie">
        
        <div class = "liste-conv">
            <h2>💬 Messagerie</h2>

            <!--lister les noms des personnes avec lesquelles l'utilisateur connecté a envoyé ou recu au moins un message : -->
            <div>
                    <h2>Liste des Conversations :</h2> 
                    <ul id="liste-conversations">
                        
                    </ul>
            </div>  
        </div>
        
        <!--detail conversation : -->
        <div id="detail-conversation">
        </div>

    </div>

    <hr>

    <!--------------- modification du profil  ------------------------>
    <h2> Mon profil</h2>

    <button id="modifier-profil" onclick="ModifierProfil()">
        Modifier mon profil
    </button> <br><br>

    <!--  message de modification succes ou echec -->

    <div id="msg-modif" style="color:green; font-weight:bold;"></div>


    <!-- zone de modification du profil -->
    <div id="zone-profil"></div>
    <hr>

    <div>
        <!--bouton de deconnexion : -->
        <a href="logout.php">
            <button id="disconnect" style ="font-weight:800;padding: 10px; border-radius: 5px; cursor: pointer">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                    <path d="M288 0c0-17.7-14.3-32-32-32S224-17.7 224 0l0 256c0 17.7 14.3 32 32 32s32-14.3 32-32L288 0zM146.3 98.4c14.5-10.1 18-30.1 7.9-44.6s-30.1-18-44.6-7.9C43.4 92.1 0 169 0 256 0 397.4 114.6 512 256 512S512 397.4 512 256c0-87-43.4-163.9-109.7-210.1-14.5-10.1-34.4-6.6-44.6 7.9s-6.6 34.4 7.9 44.6c49.8 34.8 82.3 92.4 82.3 157.6 0 106-86 192-192 192S64 362 64 256c0-65.2 32.5-122.9 82.3-157.6z"/>
                </svg>
            </button>
        </a>
    </div>
    <!--  js -->
    <script src="js/fonctions.js"></script>
    <script src="js/script.js"></script>
</body>
</html>