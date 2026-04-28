<?php
require 'connexion.php';

// Récupérer les étudiants avec jointure
$stmt = $pdo->query("
    SELECT e.id, e.nom, e.prenom, f.nom AS filiere
    FROM etudiants e
    JOIN filieres f ON e.filiere_id = f.id
    ORDER BY e.nom, e.prenom
");
$etudiants = $stmt->fetchAll();

// Récupérer les filières pour le formulaire
$filieres = $pdo->query("SELECT * FROM filieres ORDER BY nom")->fetchAll();

// Compteurs
$total_etudiants = count($etudiants);
$total_filieres  = count($filieres);

// Message flash
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestion Étudiants</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
  <a href="index.php" class="nav-brand">🎓 <span>GestionÉtu</span></a>
  <div class="nav-links">
    <a href="index.php">Accueil</a>
  </div>
</nav>

<div class="container">

  <div class="page-header">
    <h1>Gestion des Étudiants</h1>
    <p>Ajoutez, consultez, modifiez et supprimez des étudiants</p>
  </div>

  <!-- ALERTES -->
  <?php if ($msg === 'ajout'): ?>
    <div class="alert alert-success">✅ Étudiant ajouté avec succès.</div>
  <?php elseif ($msg === 'modif'): ?>
    <div class="alert alert-success">✅ Étudiant modifié avec succès.</div>
  <?php elseif ($msg === 'suppr'): ?>
    <div class="alert alert-success">🗑️ Étudiant supprimé.</div>
  <?php endif; ?>

  <!-- STATS -->
  <div class="stats-row">
    <div class="stat-card">
      <div class="stat-label">Total étudiants</div>
      <div class="stat-value"><?= $total_etudiants ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Filières</div>
      <div class="stat-value"><?= $total_filieres ?></div>
    </div>
  </div>

  <!-- FORMULAIRE AJOUT -->
  <div class="card" style="margin-bottom:2rem;">
    <h2 style="font-family:'Syne',sans-serif;font-size:1.1rem;margin-bottom:1.5rem;color:var(--accent);">
      ➕ Ajouter un étudiant
    </h2>

    <form id="form-ajout" action="traitement.php" method="POST">
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:1rem;align-items:end;">

        <div class="form-group" style="margin-bottom:0;">
          <label for="nom">Nom</label>
          <input type="text" id="nom" name="nom" placeholder="Ex : Dupont">
          <span class="error-msg">Le nom est requis.</span>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label for="prenom">Prénom</label>
          <input type="text" id="prenom" name="prenom" placeholder="Ex : Marie">
          <span class="error-msg">Le prénom est requis.</span>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label for="filiere_id">Filière</label>
          <select id="filiere_id" name="filiere_id">
            <option value="">-- Choisir --</option>
            <?php foreach ($filieres as $f): ?>
              <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['nom']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <button type="submit" class="btn btn-primary" style="margin-bottom:0;">
          Ajouter
        </button>

      </div>
    </form>
  </div>

  <!-- TABLEAU ÉTUDIANTS -->
  <div class="flex-between" style="margin-bottom:1rem;">
    <h2 style="font-family:'Syne',sans-serif;font-size:1.2rem;">Liste des étudiants</h2>
  </div>

  <?php if (empty($etudiants)): ?>
    <div class="empty-state">
      <div class="icon">🎓</div>
      <p>Aucun étudiant enregistré pour le moment.</p>
    </div>
  <?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Filière</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($etudiants as $i => $e): ?>
        <tr>
          <td style="color:var(--muted);font-size:0.8rem;"><?= $i + 1 ?></td>
          <td><?= htmlspecialchars($e['nom']) ?></td>
          <td><?= htmlspecialchars($e['prenom']) ?></td>
          <td><span class="badge"><?= htmlspecialchars($e['filiere']) ?></span></td>
          <td>
            <div class="actions">
              <a href="update.php?id=<?= $e['id'] ?>" class="btn btn-edit">✏️ Modifier</a>
              <button
                class="btn btn-danger"
                onclick="confirmDelete('delete.php?id=<?= $e['id'] ?>', '<?= addslashes($e['nom']) ?>', '<?= addslashes($e['prenom']) ?>')"
              >🗑️ Supprimer</button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>

</div>

<script src="assets/js/script.js"></script>
</body>
</html>
