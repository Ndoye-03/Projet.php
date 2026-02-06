<?php

// 1. LE FICHIER DE DONNÉES (DOIT ÊTRE DIFFÉRENT DU NOM DU SCRIPT)
$nom_base_donnees = 'taches.json'; 
$nom_du_script = 'mini-projet.php';

// Initialisation du fichier JSON [cite: 2, 18]
if (!file_exists($nom_base_donnees)) {
    file_put_contents($nom_base_donnees, json_encode(array()));
}

$donnees = file_get_contents($nom_base_donnees);
$taches = json_decode($donnees, true);
if (!is_array($taches)) { $taches = array();
 }

// --- ACTIONS ---

// Ajout d'une tâche 
if (isset($_POST['ajouter'])) {
    $nouvelle = array(
        'id' => uniqid(), 
        'titre' => $_POST['titre'], 
        'description' => $_POST['description'], 
        'priorité' => $_POST['priorite'], 
        'statut' => 'à faire', 
        'date_creation' => date('Y-m-d H:i'), 
        'date_limite' => $_POST['date_limite'] 
    );
    $taches[] = $nouvelle;
    file_put_contents($nom_base_donnees, json_encode($taches, JSON_PRETTY_PRINT));
    header("Location: Projet.php");
    exit();
}

// Changement de statut [cite: 26, 27]
if (isset($_GET['nouveau_statut']) && isset($_GET['id'])) {
    foreach ($taches as $cle => $t) {
        if ($t['id'] == $_GET['id']) {
            $taches[$cle]['statut'] = $_GET['nouveau_statut']; 
        }
    }
    file_put_contents($nom_base_donnees, json_encode(array_values($taches)));
    header("Location: Projet.php");
    exit();
}

// Suppression [cite: 33, 34]
if (isset($_GET['supprimer'])) {
    foreach ($taches as $cle => $t) {
        if ($t['id'] == $_GET['supprimer']) {
            unset($taches[$cle]);
        }
    }
    file_put_contents($nom_base_donnees, json_encode(array_values($taches))); // [cite: 35]
    header("Location: Projet.php" );
    exit();
}

// --- STATISTIQUES 
$nb_total = count($taches); 
$nb_finies = 0;
$nb_retard = 0;
$auj = strtotime(date('Y-m-d'));

foreach ($taches as $t) {
    
        $nb_retard++; 
    }
$pourcent = ($nb_total > 0) ? round(($nb_finies / $nb_total) * 100) : 0; 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestionnaire de Tâches</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .container { background: white; padding: 20px; max-width: 800px; margin: auto; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .stats { background: #333; color: white; padding: 15px; display: flex; justify-content: space-around; margin-bottom: 20px; border-radius: 4px; }
        .tache { border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; border-radius: 5px; }
        .haute { border-left: 8px solid #d9534f; } 
        .moyenne { border-left: 8px solid #f0ad4e; } 
        .basse { border-left: 8px solid #5cb85c; } 
        .alerte { color: white; background: red; padding: 10px; margin: 10px 0; font-weight: bold; border-radius: 4px; } /* [cite: 46] */
        .btn { text-decoration: none; padding: 5px 10px; background: #eee; color: #333; border: 1px solid #ccc; border-radius: 3px; font-size: 0.9em; }
    </style>
</head>
<body>

<div class="container">
    [cite_start]<h1>Gestionnaire de Tâches [cite: 1]</h1>

    <div class="stats">
        <span>Total : <?= $nb_total ?></span>
        <span>Terminées : <?= $nb_finies ?> (<?= $pourcent ?>%)</span>
        <span style="color: #ff9999;">En retard : <?= $nb_retard ?></span>
    </div>

    <form method="POST" style="background: #f9f9f9; padding: 15px; border: 1px solid #ddd; margin-bottom: 20px;">
        [cite_start]<h3>Ajouter une tâche [cite: 12]</h3>
        <input type="text" name="titre" placeholder="Titre" required style="width: 100%; margin-bottom: 10px;">
        <textarea name="description" placeholder="Description" required style="width: 100%; margin-bottom: 10px;"></textarea>
        Priorité : 
        <select name="priorite">
            <option value="basse">Basse</option>
            <option value="moyenne">Moyenne</option>
            <option value="haute">Haute</option>
        </select>
        Limite : <input type="date" name="date_limite" required>
        <button type="submit" name="ajouter">Ajouter la tâche</button>
    </form>

    [cite_start]<h2>Liste des tâches [cite: 21, 23]</h2>
    <?php foreach ($taches as $t): 
        $t_limit = strtotime($t['date_limite']);
        $est_en_retard = ($t['statut'] != 'terminée' && $t_limit < $auj);
    ?>
        <div class="tache <?= $t['priorité'] ?>">
            [cite_start]<strong><?= htmlspecialchars($t['titre']) ?></strong> (Priorité : <?= $t['priorité'] ?>) [cite: 24]
            <p><?= htmlspecialchars($t['description']) ?></p>
            <p>Statut : <strong><?= $t['statut'] ?></strong> | [cite_start]Limite : <?= $t['date_limite'] ?> [cite: 24]</p>

            <?php if ($est_en_retard): ?>
                [cite_start]<div class="alerte">🚨 ALERTE : Tâche en retard ! [cite: 46]</div>
            <?php endif; ?>

            <div style="margin-top: 10px;">
                [cite_start]<a class="btn" href="mini-projet.php?nouveau_statut=à faire&id=<?= $t['id'] ?>">À faire</a> [cite: 29]
                [cite_start]<a class="btn" href="mini-projet.php?nouveau_statut=en cours&id=<?= $t['id'] ?>">En cours</a> [cite: 29]
                [cite_start]<a class="btn" href="mini-projet.php?nouveau_statut=terminée&id=<?= $t['id'] ?>">Terminée</a> [cite: 29]
                <a href="mini-projet.php?supprimer=<?= $t['id'] ?>" style="color: red; float: right;" onclick="return confirm('Supprimer ?')">Supprimer</a>
            </div>
        </div>
    <?php endforeach; ?>

    <p style="text-align: center; margin-top: 20px; font-size: 0.8em; color: #888;">
        [cite_start]<?= "Aicha J. Diagne - 777667327" ?> [cite: 54]
    </p>
</div>

</body>
</html>