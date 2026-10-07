<h1>Créer un compte</h1>

<?php if ($erreur !== null): ?>
    <p role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form action="inscription" method="post">
    <input type="hidden" name="jeton_csrf"
           value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">

    <label for="nom">Nom</label>
    <input id="nom" name="nom" maxlength="50"
           value="<?= htmlspecialchars($nom ?? '', ENT_QUOTES, 'UTF-8') ?>"
           autocomplete="name" required>

    <label for="identifiant">Identifiant</label>
    <input id="identifiant" name="identifiant" maxlength="50"
           value="<?= htmlspecialchars($identifiant, ENT_QUOTES, 'UTF-8') ?>"
           autocomplete="username" required>

    <label for="mot_de_passe">Mot de passe</label>
    <input id="mot_de_passe" name="mot_de_passe" type="password" maxlength="255"
           autocomplete="new-password" required>

    <label for="confirmation_mot_de_passe">Confirmer le mot de passe</label>
    <input id="confirmation_mot_de_passe" name="confirmation_mot_de_passe"
           type="password" maxlength="255" autocomplete="new-password" required>

    <button type="submit">Créer mon compte</button>
</form>

<p>Vous avez déjà un compte ? <a href="connexion">Se connecter</a>.</p>
