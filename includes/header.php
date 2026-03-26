<?php
if (!isset($page_title)) {
    $page_title = 'Gestion des stocks';
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div class="brand-block">
                <span class="brand-tag">Entreprise commerciale</span>
                <h1>Stock Pro</h1>
                <p>Gestion simple, propre et professionnelle des mouvements d'entree, sortie et commande.</p>
            </div>
            <nav class="menu">
                <a class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>" href="index.php">Tableau de bord</a>
                <a class="<?php echo $currentPage === 'produits.php' ? 'active' : ''; ?>" href="produits.php">Produits</a>
                <a class="<?php echo $currentPage === 'entrees.php' ? 'active' : ''; ?>" href="entrees.php">Bon d'entrees</a>
                <a class="<?php echo $currentPage === 'sorties.php' ? 'active' : ''; ?>" href="sorties.php">Bon de sortie</a>
                <a class="<?php echo $currentPage === 'commandes.php' ? 'active' : ''; ?>" href="commandes.php">Bon de commande</a>
                <a class="<?php echo $currentPage === 'etat_sorties.php' ? 'active' : ''; ?>" href="etat_sorties.php">Etats de sorties</a>
            </nav>
            <div class="sidebar-note">
                <strong>Navigation rapide</strong>
                <span>La logique metier reste intacte, seule la presentation visuelle evolue.</span>
            </div>
        </aside>
        <main class="content">
            <header class="topbar">
                <div>
                    <span class="eyebrow">Application de gestion</span>
                    <h2><?php echo htmlspecialchars($page_title); ?></h2>
                </div>
                <div class="topbar-card">
                    <span>Interface</span>
                    <strong>Nouvelle presentation</strong>
                </div>
            </header>
            <div class="page-shell">
