<?php ob_start(); ?>

<?php $premierChampErreur = array_key_first($erreurs ?? []); ?>

<h1>Ajouter un utilisateur</h1>

<?php if (!empty($erreurs)): ?>
    <div id="resume-erreurs" role="alert">
        <h2>Le formulaire contient des erreurs</h2>
        <ul>
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="index.php?action=utilisateur-ajouter" method="post">
    <input type="hidden" name="jeton_csrf"
           value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">

    <label for="nomUtilisateur">Nom d'utilisateur</label>
    <input id="nomUtilisateur" name="nomUtilisateur" required maxlength="50"
           <?= isset($erreurs['nomUtilisateur']) ? 'aria-invalid="true" aria-describedby="erreur-nomUtilisateur"' : '' ?>
           <?= $premierChampErreur === 'nomUtilisateur' ? 'autofocus' : '' ?>
           value="<?= htmlspecialchars($valeurs['nomUtilisateur'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <?php if (isset($erreurs['nomUtilisateur'])): ?>
        <p id="erreur-nomUtilisateur"><?= htmlspecialchars($erreurs['nomUtilisateur'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <label for="password">Mot de passe</label>
    <input id="password" name="password" type="password" required maxlength="255"
           <?= isset($erreurs['password']) ? 'aria-invalid="true" aria-describedby="erreur-password"' : '' ?>
           <?= $premierChampErreur === 'password' ? 'autofocus' : '' ?>>
    <?php if (isset($erreurs['password'])): ?>
        <p id="erreur-password"><?= htmlspecialchars($erreurs['password'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <label for="prenom">Prénom</label>
    <input id="prenom" name="prenom" maxlength="50"
           value="<?= htmlspecialchars($valeurs['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <label for="nom">Nom</label>
    <input id="nom" name="nom" maxlength="50"
           value="<?= htmlspecialchars($valeurs['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <label for="email">Email</label>
    <input id="email" name="email" type="email" maxlength="100"
           value="<?= htmlspecialchars($valeurs['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <label for="telephone">Téléphone</label>
    <input id="telephone" name="telephone" maxlength="20"
           value="<?= htmlspecialchars($valeurs['telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <label for="role">Rôle</label>
    <select id="role" name="role" required>
        <?php
        $roles = ['client' => 'Client', 'employe' => 'Employé', 'administrateur' => 'Administrateur'];
        $roleSelectionne = $valeurs['role'] ?? 'client';
        foreach ($roles as $val => $label): ?>
            <option value="<?= htmlspecialchars($val, ENT_QUOTES, 'UTF-8') ?>"
                <?= $roleSelectionne === $val ? 'selected' : '' ?>>
                <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Ajouter</button>
    <a href="index.php?action=utilisateurs">Annuler</a>
</form>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../gabarit.php';
