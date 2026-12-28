<?php
require 'config.php';
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierJeton();
    $u = requete('SELECT * FROM utilisateur WHERE email = ?', [trim($_POST['email'] ?? '')])->fetch();
    if ($u && password_verify($_POST['mot_de_passe'] ?? '', $u['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['id'] = $u['id'];
        aller('index.php');
    }
    $erreur = 'E-mail ou mot de passe incorrect.';
}
entete('Connexion', false) ?>
<form method="post" class="carte etroit">
  <?= champJeton() ?>
  <label>E-mail<input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></label>
  <label>Mot de passe<input type="password" name="mot_de_passe" required></label>
  <?php if ($erreur): ?><p class="erreur" role="alert"><?= e($erreur) ?></p><?php endif ?>
  <button class="plein">Se connecter</button>
  <p>Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
</form>
<?php pied();
