<?php
require 'config.php';
$u = utilisateurConnecte();
$transactions = requete(
    'SELECT t.montant, t.date_transaction, a.nom_service, a.statut, c.nom AS categorie
     FROM transactions t
     JOIN abonnement a ON a.id = t.id_abonnement
     JOIN categorie c ON c.id = a.id_categorie
     WHERE a.id_utilisateur = ?
     ORDER BY t.date_transaction DESC, t.id DESC', [$u['id']])->fetchAll();
entete('Transactions') ?>
<section class="carte">
  <p>Total payé : <strong><?= dh(array_sum(array_column($transactions, 'montant'))) ?></strong></p>
  <?php if (!$transactions): ?><p>Aucune transaction. Cliquez sur « Payé » dans le tableau de bord pour en créer une.</p><?php else: ?>
  <div class="defile"><table>
    <tr><th>Date</th><th>Service</th><th>Catégorie</th><th>Montant</th></tr>
    <?php foreach ($transactions as $t): ?>
    <tr><td><?= dateFr($t['date_transaction']) ?></td><td><?= e($t['nom_service']) ?><?= $t['statut'] === 'resilie' ? ' (résilié)' : '' ?></td><td><?= e($t['categorie']) ?></td><td><?= dh($t['montant']) ?></td></tr>
    <?php endforeach ?>
  </table></div>
  <?php endif ?>
</section>
<?php pied();
