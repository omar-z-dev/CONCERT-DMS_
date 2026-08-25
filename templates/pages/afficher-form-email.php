<!--template affichage du formulaire d'envoi d'un email à un artiste -->

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/style.css">
        <title>Ecrire email</title>
    </head>
    <body>

    
        
    <!-- Formulaire de contact email -->

    <h2>Ecrivez votre email : </h2>

    <!--afficher message d erreur si champs sont vides  -->
    <?php if (!empty($_SESSION["email-vide"])): ?>

        <p style="color:red; font-weight:bold;">
            <?= $_SESSION["email-vide"] ?>
        </p>

        <?php unset($_SESSION["email-vide"]); ?>

    <?php endif; ?>

    <form id ="message-email" action="envoyer-email.php" method="POST">

        <input type="hidden" name="id_artiste" value="<?= $artiste->id() ?>">

        <input type="text" name="objet" placeholder="Objet du message">

        <textarea name="message" placeholder="Écrivez votre message ici"></textarea>

        <button type="submit">Envoyer</button>

    </form>

    <?php echo "<pre"; echo "session : ";
    print_r($_SESSION);
    echo "</pre>";?>
        
    </body>
</html>
