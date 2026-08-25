<form method="post">

    <label>Rôle :</label>
    <select name="role" id="role">
        <option value="artiste">Artiste</option>
        <option value="organisateur">Organisateur</option>
    </select>

    <input type="email" name="email" placeholder="Email">

    <input type="password" name="mot_de_passe" placeholder="Mot de passe">

    <div id="profil-artiste">
        <input type="text" name="nom_scene" placeholder="Nom de scène">

        <textarea name="presentation">
        </textarea>
    </div>

    <div id="profil-organisateur" style="display:none;">
        <input type="text" name="nom" placeholder="Nom">

        <input type="text" name="ville" placeholder="Ville">

        <textarea name="description_lieu">
        </textarea>
    </div>

    <button type="submit">S'inscrire</button>

</form>




js :

const role = document.getElementById("role");

role.addEventListener("change", function () {

    if (this.value === "artiste") {

        document.getElementById("profil-artiste").style.display = "block";
        document.getElementById("profil-organisateur").style.display = "none";

    } else {

        document.getElementById("profil-artiste").style.display = "none";
        document.getElementById("profil-organisateur").style.display = "block";

    }

});