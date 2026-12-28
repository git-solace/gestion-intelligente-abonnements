<?php
require 'config.php';
$u = utilisateurConnecte();
$abonnements = requete(
    "SELECT a.*, c.nom AS categorie FROM abonnement a
     JOIN categorie c ON c.id = a.id_categorie
     WHERE a.id_utilisateur = ? AND a.statut = 'actif'
     ORDER BY a.prochaine_echeance", [$u['id']])->fetchAll();
$total = array_sum(array_map('coutMensuel', $abonnements));
$paye = (float) requete(
    'SELECT COALESCE(SUM(t.montant), 0) FROM transactions t
     JOIN abonnement a ON a.id = t.id_abonnement
     WHERE a.id_utilisateur = ? AND t.date_transaction BETWEEN ? AND ?',
    [$u['id'], date('Y-m-01'), date('Y-m-t')])->fetchColumn();
$budget = (float) $u['budget_mensuel'];
$alertes = array_filter($abonnements, fn($a) => joursRestants($a['prochaine_echeance']) <= 7);
entete('Tableau de bord') ?>
<?php if ($alertes): ?><p class="alerte">À payer bientôt : <?= e(implode(' ; ', array_map(fn($a) => $a['nom_service'] . ', ' . dh($a['prix']) . ' ' . quand(joursRestants($a['prochaine_echeance'])), $alertes))) ?>.</p><?php endif ?>
<div class="totaux">
  <p>Coût par mois<strong><?= dh($total) ?></strong></p>
  <p>Coût par an<strong><?= dh($total * 12) ?></strong></p>
  <p>Payé ce mois-ci<strong><?= dh($paye) ?></strong></p>
  <form method="post" action="action.php">
    <?= champJeton() ?><input type="hidden" name="action" value="budget">
    <label>Mon budget par mois (DH)<input type="number" name="budget" min="0" max="999999" step="0.01" value="<?= e($budget) ?>" required></label>
    <button>Changer</button>
  </form>
</div>
<section class="carte">
  <div class="tete"><h2>Mes abonnements</h2><a class="bouton plein" href="abonnement.php">Ajouter</a></div>
  <?php if (!$abonnements): ?><p>Aucun abonnement. Cliquez sur Ajouter pour commencer.</p><?php else: ?>
  <div class="defile"><table>
    <tr><th>Service</th><th>Catégorie</th><th>Prix</th><th>Prochain paiement</th><th>Actions</th></tr>
    <?php foreach ($abonnements as $a): $j = joursRestants($a['prochaine_echeance']) ?>
    <tr>
      <td><?= e($a['nom_service']) ?></td>
      <td><?= e($a['categorie']) ?></td>
      <td><?= dh($a['prix']) ?> / <?= $a['frequence'] === 'annuel' ? 'an' : 'mois' ?></td>
      <td<?= $j <= 7 ? ' class="bientot"' : '' ?>><?= dateFr($a['prochaine_echeance']) ?>, <?= quand($j) ?></td>
      <td><form method="post" action="action.php" class="actions">
        <?= champJeton() ?><input type="hidden" name="id" value="<?= $a['id'] ?>"><input type="hidden" name="echeance" value="<?= e($a['prochaine_echeance']) ?>">
        <button name="action" value="payer" class="plein">Payé</button>
        <a class="bouton" href="abonnement.php?id=<?= $a['id'] ?>">Modifier</a>
        <button name="action" value="resilier" onclick="return confirm('Résilier cet abonnement ? Ses transactions sont conservées.')">Résilier</button>
        <button name="action" value="supprimer" class="danger" onclick="return confirm('Supprimer cet abonnement et toutes ses transactions ?')">Supprimer</button>
      </form></td>
    </tr>
    <?php endforeach ?>
  </table></div>
  <?php endif ?>
</section>
<section class="carte"><h2>Conseils</h2><ul>
  <?php foreach (conseils($abonnements, $budget) ?: ['Rien à signaler.'] as $c): ?><li><?= e($c) ?></li><?php endforeach ?>
</ul></section>
<?php pied();
