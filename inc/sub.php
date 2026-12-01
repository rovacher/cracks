<?php
    if(!empty($_REQUEST['valid'])) {
        if(Auth::isPwdValid($_REQUEST['pwd'])) {
            Auth::getInstance()->subscribe($_REQUEST['login'], $_REQUEST['pwd']);
            echo '<p>Inscription réalisée avec succès !</p>';
        } else {
            echo '<p>Mot de passe invalide : 12 caractères minimum, avec au moins un chiffre et un caractère spécial.</p>';
        }
    }
?>
?><form method="post">
    <div>
        <h2>Inscription</h2>
        <p>
            <label>
                Login
                <input type="text"
                       required="required"
                       name="login" />
            </label>
        </p>
        <p>
            <label>
                Login
                <input type="password"
                       required="required"
                       name="pwd" />
            </label>
        </p>
        <input type="submit" name="valid" value="Valider l'inscription" />
    </div>
</form>