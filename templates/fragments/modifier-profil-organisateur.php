<!--fragment formulaire de modification du profil -->

<div id="bloc-profil">
    
    <span id="fermer-profil" onclick="fermerProfil()">
        ✖
    </span>

    <form id="form-modif-profil">

        <table border="1" cellpadding="7">
            <tr>
                <th>Nom</th>
                <th>Ville</th>
                <th>Description du lieu</th>
                <th>Notif email</th>
            </tr>

            <tr>
                <td>
                    <input
                        type="text"
                        name="nom"
                        id="nom"
                        value="<?= $organisateur->html("nom") ?>">
                </td>

                <td>
                    <input
                        type="text"
                        name="ville"
                        id="ville"
                        value="<?= $organisateur->html("ville") ?>">
                </td>

                <td>
                    <textarea
                        name="description_lieu"
                        id="description_lieu"><?= $organisateur->html("description_lieu") ?></textarea>
                </td>

                <td>
                    <input
                        type="checkbox"
                        name="notifications_mail"
                        id="notifications_mail"
                        <?= $organisateur->html("notifications_mail") == 1 ? 'checked' : '' ?>>
                </td>
            </tr>
        </table>

        <br>

        <button type="button" onclick="validerModificationOrganisateur()">
            Valider
        </button>

    </form>
</div>