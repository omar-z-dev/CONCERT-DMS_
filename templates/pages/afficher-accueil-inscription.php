<!--template affichage de la page d'accueil avec formulaire de connexion et d'inscription-->

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Concert dans mon salon</title>
        <link rel="stylesheet" href="css/style.css">
        <!-- inclure font awesome-->
        <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    </head>

    <body>
        <div class ="container-p">
            <div>
                <!-------- message de deconexion  ------->
                <?php if (!empty($messageTimeout)): ?>
                    <p style="color:red; font-weight:bold;">
                        <?= $messageTimeout ?>
                    </p>
                <?php endif; ?>


                <h1> 🎉Concert dans mon salon🎉</h1>

                <?php //!Connexion / Inscription ?>

                <h2>Connexion / Inscription</h2>

                <!-- message d'erreur email ou mdp incorrect  -->
                <?php if (!empty($_SESSION["error_login"])): ?>
                    <p style="color:red; font-weight:bold;"><?= $_SESSION["error_login"] ?></p>
                    <?php unset($_SESSION["error_login"]); ?>
                <?php endif; ?>

                <h3 style = "color: yellowgreen;">mot de passe test et email test</h3>

                <h4>EMAIL  : orga ------> omar 16: r@gmail.com    MDP : 1234</h4>
                <h4>EMAIL  : orga ------> super orga : re@gmail.com    MDP : 1</h4>

                <h4>EMAIL  : artiste ----> TopHit : gr@gmail.com   MDP : 123</h4>

                <h4>EMAIL  : artiste ----> Kaliminjaro 18: rtyb@gmail.com  MDP : 1</h4>

                <!-- login : connexion -->
                <form method="POST" action="login-register.php?action=login">
                    <h3>Connexion :</h3>

                    <input type="email" name ="email" placeholder="Email" ><br><br>

                    <input  id="password" type="password" name ="password" placeholder="Mot de passe">
                    <!--icone oeil-->
                    <i class="fa-regular fa-eye-slash" id="togglePassword"></i><br><br>
                    

                    <button type="submit">Se connecter</button>
                </form><br><br>

                <?php //!register : creation de compte------------?>

                <form method="POST" action="login-register.php?action=register">

                    <h2>Création de compte :</h2>
                    
                    <!-- message d'erreur creation de compte  -->

                    <?php if (!empty($_SESSION["error_register"])): ?>
                        <p style="color:red; font-weight:bold;"><?= $_SESSION["error_register"] ?></p>
                        <?php unset($_SESSION["error_register"]); ?>
                    <?php endif; ?>

                    <!-- message succes de creation de compte  -->
                    
                    <?php if (!empty($_SESSION["success_register"])): ?>
                        <p style="color:green; font-weight:bold;"><?= $_SESSION["success_register"] ?></p>
                        <?php unset($_SESSION["success_register"]); ?>
                    <?php endif; ?>


                    <label>Email :</label><br>
                    <input type="email" name="email" placeholder="Email">
                    <br><br>
                    <label>Mot de passe :</label><br>
                    <input type="password" name="password" placeholder="Mot de passe" >
                    <br><br>

                    <label>Je suis :</label><br>
                    <input type="radio" name="role" value="artiste" checked>
                    Artiste
                    <input type="radio" name="role" value="organisateur">
                    Organisateur
                    <hr>

                    <!--- Profil artiste  --->

                    <div id="profil-artiste">
                        <h2>Profil artiste</h2>
                        <label>Nom de scène :</label><br>
                        <input type="text" name="nom_scene">
                        <br><br>
                        <label>Présentation du groupe et des membres :</label><br>
                        <textarea name="presentation"></textarea>
                        <br><br>
                        <label>Description de la musique :</label><br>
                        <textarea name="description_musique"></textarea>
                        <br><br>
                        <label>Type de musique :</label><br>
                        <textarea name="type_musique"></textarea>
                        <br><br>
                        <label>Description de l'offre :</label><br>
                        <textarea name="offre"></textarea>
                        <br><br>
                        <label>Région :</label><br>
                        <textarea name="region"></textarea>
                        <br><br>
                        <label>Prix demandé :</label><br>
                        <input type="text" name="prix">
                        <br><br>
                        <label>
                            <input
                            type="checkbox" name="notifications_mail" value="1">
                            Recevoir les messages par email
                        </label><br><br>
                        <button type="submit">Créer mon compte</button>
                    </div>

                    <!--- Profil organisateurs  --->

                    <div id="profil-organisateur" style="display:none;">
                        <h2>Profil organisateur</h2>
                        <label>Nom :</label><br>
                        <input type="text" name="nom">
                        <br><br>
                        <label>Ville :</label><br>
                        <input type="text" name="ville">
                        <br><br>
                        <label>Description du lieu :</label><br>
                        <textarea name="description_lieu"></textarea>
                        <br><br>
                        <label>
                            <input
                            type="checkbox" name="notifications_mail" value="1">
                            Recevoir les messages par email
                        </label><br><br>
                        <button type="submit">Créer mon compte</button>
                    </div>
                </form>
            </div>

            <!--- Liste des artistes et organisateurs  --->
            <div class="liste-org-artiste">

                <h2>Liste des organisateurs</h2>
                <table border="1" cellpadding="7">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Ville</th>
                            <th>Description du lieu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php foreach ($listeOrganisateurs as $organisateur): ?>
                                <td><?= htmlspecialchars($organisateur->get("nom")) ?></td>
                                <td><?= htmlspecialchars($organisateur->get("ville")) ?></td>
                                <td><?= htmlspecialchars($organisateur->get("description_lieu")) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <h2>Liste des artistes</h2>
                <table border="1" cellpadding="7">
                    <thead>
                        <tr>
                            <th >Nom de scène</th>
                            <th>Présentation</th>
                            <th>Description musique</th>
                            <th>Type musique</th>
                            <th>Offre</th>
                            <th>Région</th>
                            <th>Prix</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php foreach ($listeArtistes as $artiste): ?>
                                <td><?= htmlspecialchars($artiste->get("nom_scene")) ?></td>
                                <td><?= htmlspecialchars($artiste->get("presentation")) ?></td>
                                <td><?= htmlspecialchars($artiste->get("description_musique")) ?></td>
                                <td><?= htmlspecialchars($artiste->get("type_musique")) ?></td>
                                <td><?= htmlspecialchars($artiste->get("offre")) ?></td>
                                <td><?= htmlspecialchars($artiste->get("region")) ?></td>
                                <td><?= htmlspecialchars($artiste->get("prix")) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            </div>
        </div>

        <!-- js scripts-->
        <script src="js/script.js"></script>
        <script src="js/fonctions.js"></script>
    </body>
</html>
