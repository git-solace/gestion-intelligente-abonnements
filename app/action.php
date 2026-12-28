<?php
// Actions du tableau de bord : payer, résilier, supprimer, changer le budget
require 'config.php';
$u = utilisateurConnecte();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') aller('index.php');
verifierJeton();
$action = $_POST['action'] ?? '';

if ($action === 'budget') {
    $budget = $_POST['budget'] ?? '';
    if (is_numeric($budget) && $budget >= 0 && $budget <= 999999) requete('UPDATE utilisateur SET budget_mensuel = ? WHERE id = ?', [$budget, $u['id']]);
    aller('index.php');
}

// L'abonnement doit appartenir à l'utilisateur connecté
$a = requete("SELECT * FROM abonnement WHERE id = ? AND id_utilisateur = ? AND statut = 'actif'", [(int) ($_POST['id'] ?? 0), $u['id']])->fetch();
if (!$a) aller('index.php');

if ($action === 'payer') {
    // Deux écritures liées : soit les deux réussissent, soit aucune.
    $bdd->beginTransaction();
    try {
        // La condition sur l'échéance évite de payer deux fois après un double clic.
        $maj = requete('UPDATE abonnement SET prochaine_echeance = ? WHERE id = ? AND prochaine_echeance = ?',
            [echeanceSuivante($a), $a['id'], $_POST['echeance'] ?? '']);
        if ($maj->rowCount() === 1)
            requete('INSERT INTO transactions (id_abonnement, montant, date_transaction) VALUES (?, ?, ?)', [$a['id'], $a['prix'], date('Y-m-d')]);
        $bdd->commit();
    } catch (PDOException $e) {
        $bdd->rollBack();
        throw $e;
    }
} elseif ($action === 'resilier') {
    requete("UPDATE abonnement SET statut = 'resilie' WHERE id = ?", [$a['id']]);
} elseif ($action === 'supprimer') {
    requete('DELETE FROM abonnement WHERE id = ?', [$a['id']]);
}
aller('index.php');
