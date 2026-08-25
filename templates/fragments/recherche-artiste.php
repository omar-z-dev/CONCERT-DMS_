
<!--liste des artistes selon le type et la région -->
<h2>Artistes disponibles</h2>
<table border="1" cellpadding="7">
    <thead>
        <tr>
            <th>Nom de scène</th>
            <th>Présentation</th>
            <th>Description musique</th>
            <th>Type musique</th>
            <th>Offre</th>
            <th>Région</th>
            <th>Prix</th>
            <th>Notif email</th>
            <th>Contacter</th>
            <th>Envoyer un email</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <?php foreach ($listeArtistes as $artiste): ?>
                <td><?= $artiste->html("nom_scene") ?></td>
                <td><?= $artiste->html("presentation") ?></td>

                <td><?=$artiste->html("description_musique")?></td>
                <td><?= $artiste->html("type_musique")?></td>
                <td><?= $artiste->html("offre") ?></td>
                <td><?= $artiste->html("region") ?></td>
                <td><?= $artiste->html("prix") ?></td>

                <td>
                    <?= $artiste->get("notifications_mail") == 1 ? "Oui" : "Non" ?>
                </td>
                
                <td><a href="#" onclick="ouvrirConversation(<?=     $artiste->id() ?>)">✍️ Lui écrire </a>
                </td>

                <td><?php 
                    // envoyer email si l'artiste a accepté les notifications mail
                
                    if ($artiste->get("notifications_mail") == 1): ?>
                        <a href="form-email.php?id=<?= $artiste->id() ?>">
                            ✉️ Envoyer un email
                        </a> 
                    <?php endif; ?>
                </td>

            </tr>  

        <?php endforeach; ?>
    </tbody>
</table>
