
<!--fragment formulaire de modification du profil -->
 
<div id="bloc-profil">

    <span id="fermer-profil" onclick="fermerProfil()">
        ✖
    </span>

    <form id="form-modif-profil">
        <table border="1" cellpadding="7">
            <tr>
                <th>Nom de scène</th>
                <th>Présentation</th>
                <th>Description musique</th>
                <th>Type musique</th>
                <th>Offre</th>
                <th>Région</th>
                <th>Prix</th>
                <th>Notif email</th>
            </tr>

            <tr>
                <td>
                    <input type="text"
                            name="nom_scene"
                        id="nom_scene"
                        value="<?= htmlspecialchars($artiste->get('nom_scene')) ?>">
                </td>

                <td>
                    <textarea name="presentation" id="presentation"><?= htmlspecialchars($artiste->get('presentation')) ?></textarea>
                </td>

                <td>
                    <textarea name ="description_musique" id="description_musique"><?= htmlspecialchars($artiste->get('description_musique')) ?></textarea>
                </td>

                <td>
                    <input type="text"
                        name="type_musique"
                        id="type_musique"
                        value="<?= htmlspecialchars($artiste->get('type_musique')) ?>">
                </td>

                <td>
                    <textarea name="offre" id="offre"><?= htmlspecialchars($artiste->get('offre')) ?></textarea>
                </td>

                <td>
                    <input type="text"
                        name="region"
                        id="region"
                        value="<?= htmlspecialchars($artiste->get('region')) ?>">
                </td>

                <td>
                    <input type="text"
                        name="prix"
                        id="prix"
                        value="<?= htmlspecialchars($artiste->get('prix')) ?>">
                </td>

                <td>
                    <input
                        type="checkbox"
                        name="notifications_mail"
                        id="notifications_mail"
                        <?= $artiste->get("notifications_mail") == 1 ? "checked" : "" ?>>
                </td>

            </tr>
        </table> <br>

        <!-- Bouton valider la modification -->
        <button type="button" onclick="validerModification()">
        Valider
        </button>

    </form>

</div>