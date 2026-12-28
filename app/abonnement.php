<?php
// Ajouter (sans id) ou modifier (avec ?id=...) un abonnement
require 'config.php';
$u = utilisateurConnecte();
$id = (int) ($_GET['id'] ?? 0);
$a = ['nom_service' => '', 'id_categorie' => 1, 'prix' => '', 'frequence' => 'mensuel', 'prix_offre_annuelle' => '',
      'date_debut' => date('Y-m-d'), 'prochaine_echeance' => date('Y-m-d'), 'peu_utilise' => 0];
if ($id) {
    $a = requete('SELECT * FROM abonnement WHERE id = ? AND id_utilisateur = ? AND statut = \'actif\'', [$id, $u['id']])->fetch();
    if (!$a) aller('index.php');
}
$categories = requete('SELECT * FROM categorie ORDER BY nom')->fetchAll();
$erreur = '';
$dateValide = fn($d) => ($x = DateTime::createFromFormat('!Y-m-d', $d)) && $x->format('Y-m-d') === $d;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierJeton();
    foreach (['nom_service', 'id_categorie', 'prix', 'frequence', 'prix_offre_annuelle', 'date_debut', 'prochaine_echeance'] as $k)
        $a[$k] = trim((string) ($_POST[$k] ?? ''));
    $a['peu_utilise'] = isset($_POST['peu_utilise']) ? 1 : 0;
    $prixValide = fn($p) => is_numeric($p) && $p >= 0.01 && $p <= 999999;

    if ($a['nom_service'] === '' || strlen($a['nom_service']) > 120) $erreur = 'Indiquez le nom du service.';
    elseif (!in_array((int) $a['id_categorie'], array_map('intval', array_column($categories, 'id')), true)) $erreur = 'Choisissez une catégorie.';
    elseif (!$prixValide($a['prix'])) $erreur = 'Le prix doit être supérieur à 0.';
    elseif (!in_array($a['frequence'], ['mensuel', 'annuel'], true)) $erreur = 'Choisissez une fréquence.';
    elseif ($a['prix_offre_annuelle'] !== '' && !$prixValide($a['prix_offre_annuelle'])) $erreur = "L'offre annuelle doit être supérieure à 0.";
    elseif (!$dateValide($a['date_debut']) || !$dateValide($a['prochaine_echeance'])) $erreur = 'Indiquez les deux dates.';
    elseif ($a['prochaine_echeance'] < $a['date_debut']) $erreur = 'Le prochain paiement ne peut pas précéder la date de début.';
    else {
        $valeurs = [$a['nom_service'], $a['id_categorie'], $a['prix'], $a['frequence'],
            $a['prix_offre_annuelle'] === '' ? null : $a['prix_offre_annuelle'], $a['date_debut'], $a['prochaine_echeance'], $a['peu_utilise']];
        if ($id) requete('UPDATE abonnement SET nom_service = ?, id_categorie = ?, prix = ?, frequence = ?, prix_offre_annuelle = ?,
                date_debut = ?, prochaine_echeance = ?, peu_utilise = ? WHERE id = ? AND id_utilisateur = ?', [...$valeurs, $id, $u['id']]);
        else requete('INSERT INTO abonnement (nom_service, id_categorie, prix, frequence, prix_offre_annuelle,
                date_debut, prochaine_echeance, peu_utilise, id_utilisateur) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)', [...$valeurs, $u['id']]);
        aller('index.php');
    }
}
entete($id ? "Modifier l'abonnement" : 'Ajouter un abonnement') ?>
<form method="post" class="carte etroit">
  <?= champJeton() ?>
  <label>Nom du service<input name="nom_service" maxlength="60" placeholder="Netflix" value="<?= e($a['nom_service']) ?>" required></label>
  <label>Catégorie<select name="id_categorie"><?php foreach ($categories as $c): ?>
    <option value="<?= $c['id'] ?>"<?= $c['id'] == $a['id_categorie'] ? ' selected' : '' ?>><?= e($c['nom']) ?></option><?php endforeach ?></select></label>
  <label>Prix (DH)<input type="number" name="prix" min="0.01" max="999999" step="0.01" value="<?= e($a['prix']) ?>" required></label>
  <label>Fréquence<select name="frequence">
    <option value="mensuel">Mensuel</option><option value="annuel"<?= $a['frequence'] === 'annuel' ? ' selected' : '' ?>>Annuel</option></select></label>
  <label>Prix de l'offre annuelle (facultatif)<input type="number" name="prix_offre_annuelle" min="0.01" max="999999" step="0.01" value="<?= e($a['prix_offre_annuelle']) ?>"></label>
  <label>Date de début<input type="date" name="date_debut" value="<?= e($a['date_debut']) ?>" required></label>
  <label>Prochain paiement<input type="date" name="prochaine_echeance" value="<?= e($a['prochaine_echeance']) ?>" required></label>
  <label class="case"><input type="checkbox" name="peu_utilise"<?= $a['peu_utilise'] ? ' checked' : '' ?>> Je l'utilise peu</label>
  <?php if ($erreur): ?><p class="erreur" role="alert"><?= e($erreur) ?></p><?php endif ?>
  <div class="actions"><button class="plein">Enregistrer</button><a class="bouton" href="index.php">Annuler</a></div>
</form>
<?php pied();
