
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="css/style.css">
    </head>

    <body>
        <div class ="container-principal">    
            <div>
                <div class="bienvenue">
                    <h2>Bienvenue sur votre dashboard <?= $user->html("nom") ?> 👋</h2>
                    
                    <!-----------ecrire un message---------->

                    <h3> Envoyer un message ✍️: </h3>

                    <select id="nom">
                        <option value="">-- Sélectionnez --</option>
                        
                        <?php foreach($allUsers as $userSelected): ?>
                        <!-- ne pas afficher l'utilisateur connecté -->
                            <?php if($userSelected->id() == $_SESSION["id"]) continue; ?>

                            <option value="<?= $userSelected->html("nom") ?>">
                                <?= $userSelected->html("nom") ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <button onclick="ouvrirConversation()">Ecrire le message </button><br><br>
                
                </div>
                
                <!--zone de saisi du message : -->
                <div id="zone-message">
                </div>

                <!--lister les noms des personnes avec lesquelles l'utilisateur connecté a envoyé ou recu au moins un message : -->
                <div>
                    <h2>Liste des Conversations :</h2>
                    <ul id="liste-conversations">
                        
                    </ul>
                </div>
                
                <div>
                    <!--bouton de deconnexion : -->
                    <a href="logout.php">
                        <button id="disconnect" style ="font-weight:800;padding: 10px; border-radius: 5px; cursor: pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M288 0c0-17.7-14.3-32-32-32S224-17.7 224 0l0 256c0 17.7 14.3 32 32 32s32-14.3 32-32L288 0zM146.3 98.4c14.5-10.1 18-30.1 7.9-44.6s-30.1-18-44.6-7.9C43.4 92.1 0 169 0 256 0 397.4 114.6 512 256 512S512 397.4 512 256c0-87-43.4-163.9-109.7-210.1-14.5-10.1-34.4-6.6-44.6 7.9s-6.6 34.4 7.9 44.6c49.8 34.8 82.3 92.4 82.3 157.6 0 106-86 192-192 192S64 362 64 256c0-65.2 32.5-122.9 82.3-157.6z"/></svg>
                        </button>
                    </a>
                </div>
            </div>

            <!--detail conversation : -->
            <div id="detail-conversation">
            </div>
        </div> 
        <script src="js/fonctions.js"></script>
    </body>
</html>
