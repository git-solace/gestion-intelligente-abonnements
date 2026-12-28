<?php
// --- Base de données ---
// Requête préparée : les valeurs sont séparées du SQL, ce qui bloque les injections.
function requete(string $sql, array $valeurs = []): PDOStatement {
    global $bdd;
    $r = $bdd->prepare($sql);
    $r->execute($valeurs);
    return $r;
}

// --- Sécurité ---
function e($texte): string { return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8'); }

function utilisateurConnecte(): array {
    $u = isset($_SESSION['id']) ? requete('SELECT * FROM utilisateur WHERE id = ?', [$_SESSION['id']])->fetch() : false;
    if (!$u) aller('connexion.php');
    return $u;
}
function jeton(): string { return $_SESSION['jeton'] ??= bin2hex(random_bytes(16)); }
function champJeton(): string { return '<input type="hidden" name="jeton" value="' . jeton() . '">'; }
function verifierJeton(): void {
    if (!hash_equals(jeton(), (string) ($_POST['jeton'] ?? ''))) exit('Formulaire expiré. Revenez en arrière et rechargez la page.');
}
function aller(string $page): void { header("Location: $page"); exit; }

// --- Règles de gestion ---
function coutMensuel(array $a): float { // un prix annuel est divisé par 12
    return $a['frequence'] === 'annuel' ? $a['prix'] / 12 : (float) $a['prix'];
}
function joursRestants(string $date): int {
    return (int) (new DateTime('today'))->diff(new DateTime($date))->format('%r%a');
}
function echeanceSuivante(array $a): string { // + 1 mois ou + 1 an, sans dépasser la fin du mois
    $d = new DateTime($a['prochaine_echeance']);
    $jour = (int) $d->format('j');
    if ($jour === (int) $d->format('t')) $jour = max($jour, (int) (new DateTime($a['date_debut']))->format('j'));
    $d->modify('first day of ' . ($a['frequence'] === 'annuel' ? '+12' : '+1') . ' month');
    return $d->format('Y-m-') . sprintf('%02d', min($jour, (int) $d->format('t')));
}
function conseils(array $abonnements, float $budget): array {
    $conseils = []; $parCategorie = [];
    $total = array_sum(array_map('coutMensuel', $abonnements));
    if ($budget > 0 && $total > $budget) $conseils[] = 'Vos abonnements dépassent votre budget de ' . dh($total - $budget) . ' par mois.';
    foreach ($abonnements as $a) {
        $part = coutMensuel($a) / $total;
        $parCategorie[$a['categorie']][] = $a['nom_service'];
        if (count($abonnements) > 1 && $part > 0.3) $conseils[] = $a['nom_service'] . ' représente ' . round($part * 100) . ' % de vos abonnements.';
        if ($a['frequence'] === 'mensuel' && $a['prix_offre_annuelle'] && $a['prix_offre_annuelle'] < $a['prix'] * 12)
            $conseils[] = $a['nom_service'] . " : l'offre annuelle économiserait " . dh($a['prix'] * 12 - $a['prix_offre_annuelle']) . ' par an.';
        if ($a['peu_utilise']) $conseils[] = 'Vous utilisez peu ' . $a['nom_service'] . '. Le résilier économiserait ' . dh(coutMensuel($a) * 12) . ' par an.';
    }
    foreach ($parCategorie as $c => $noms)
        if (count($noms) > 1) $conseils[] = $c . ' : vous payez ' . implode(', ', $noms) . '. Avez-vous besoin de tout ?';
    return $conseils;
}

// --- Affichage ---
function dh($n): string { $n = round((float) $n, 2); return number_format($n, $n == floor($n) ? 0 : 2, ',', ' ') . ' DH'; }
function dateFr(string $d): string { return (new DateTime($d))->format('d/m/Y'); }
function quand(int $j): string {
    if ($j < 0) return 'en retard de ' . -$j . ' jour' . ($j < -1 ? 's' : '');
    return $j === 0 ? "aujourd'hui" : ($j === 1 ? 'demain' : "dans $j jours");
}
function entete(string $titre, bool $menu = true): void { ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titre) ?> - SmartSub</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header><div><strong>SmartSub</strong>
<?php if ($menu): ?><nav><a href="index.php">Tableau de bord</a><a href="transactions.php">Transactions</a><a href="deconnexion.php">Déconnexion</a></nav><?php endif ?>
</div></header>
<main>
<h1><?= e($titre) ?></h1>
<?php }
function pied(): void { echo "</main>\n</body>\n</html>"; }
