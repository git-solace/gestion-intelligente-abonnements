<?php
require 'config.php';
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierJeton();
    $nom = trim($_POST['nom'] ?? ''); $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mot_de_passe'] ?? ''; $budget = (float) ($_POST['budget'] ?? 0);
    if ($nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $erreur = 'Indiquez un nom et un e-mail valide.';
    elseif (strlen($mdp) < 8) $erreur = 'Le mot de passe doit avoir au moins 8 caractères.';
    elseif ($budget < 0 || $budget > 999999) $erreur = 'Le budget doit être compris entre 0 et 999 999 DH.';
    elseif (requete('SELECT id FROM utilisateur WHERE email = ?', [$email])->fetch()) $erreur = 'Cet e-mail a déjà un compte.';
    else {
        requete('INSERT INTO utilisateur (nom, email, mot_de_passe, budget_mensuel) VALUES (?, ?, ?, ?)',
            [$nom, $email, password_hash($mdp, PASSWORD_DEFAULT), $budget]);
        session_regenerate_id(true);
        $_SESSION['id'] = $bdd->lastInsertId();
        aller('index.php');
    }
}
entete('Inscription', false) ?>
<form method="post" class="carte etroit">
  <?= champJeton() ?>
  <label>Nom<input name="nom" maxlength="100" value="<?= e($_POST['nom'] ?? '') ?>" required></label>
  <label>E-mail<input type="email" name="email" maxlength="150" value="<?= e($_POST['email'] ?? '') ?>" required></label>
  <label>Mot de passe (8 caractères au moins)<input type="password" name="mot_de_passe" minlength="8" required></label>
  <label>Budget mensuel (DH)<input type="number" name="budget" min="0" max="999999" step="0.01" value="<?= e($_POST['budget'] ?? '300') ?>" required></label>
  <?php if ($erreur): ?><p class="erreur" role="alert"><?= e($erreur) ?></p><?php endif ?>
  <button class="plein">Créer mon compte</button>
  <p>Déjà inscrit ? <a href="connexion.php">Se connecter</a></p>
</form>
<?php pied();
