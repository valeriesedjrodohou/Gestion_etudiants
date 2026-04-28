<?php
require 'connexion.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: index.php'); exit; }

// Traitement du formulaire de modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom        = trim($_POST['nom']          ?? '');
    $prenom     = trim($_POST['prenom']       ?? '');
    $filiere_id = intval($_POST['filiere_id'] ?? 0);

    if ($nom !== '' && $prenom !== '' && $filiere_id > 0) {
        $stmt = $pdo->prepare("UPDATE etudiants SET nom=:nom, prenom=:prenom, filiere_id=:filiere_id WHERE id=:id");
        $stmt->execute([
            ':nom'        => $nom,
            ':prenom'     => $prenom,
            ':filiere_id' => $filiere_id,
            ':id'         => $id,
        ]);
        header('Location: index.php?msg=modif');
        exit;
    }
}

// Récupérer les données de l'étudiant
$stmt = $pdo->prepare("SELECT * FROM etudiants WHERE id = :id");
$stmt->execute([':id' => $id]);
$etudiant = $stmt->fetch();
if (!$etudiant) { header('Location: index.php'); exit; }

// Récupérer les filières
$filieres = $pdo->query("SELECT * FROM filieres ORDER BY nom")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Modifier un étudiant – Gestion Étudiants</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
  <a href="index.php" class="nav-brand">🎓 <span>GestionÉtu</span></a>
  <div class="nav-links">
    <a href="index.php">← Retour</a>
  </div>
</nav>

<div class="container" style="max-width:560px;">

  <div class="page-header">
    <h1>Modifier un étudiant</h1>
    <p>Modifiez les informations de <?= htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']) ?></p>
  </div>

  <div class="card">
    <form id="form-modif" action="update.php?id=<?= $id ?>" method="POST">

      <div class="form-group">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($etudiant['nom']) ?>">
        <span class="error-msg">Le nom est requis.</span>
      </div>

      <div class="form-group">
        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($etudiant['prenom']) ?>">
        <span class="error-msg">Le prénom est requis.</span>
      </div>

      <div class="form-group">
        <label for="filiere_id">Filière</label>
        <select id="filiere_id" name="filiere_id">
          <option value="">-- Choisir --</option>
          <?php foreach ($filieres as $f): ?>
            <option
              value="<?= $f['id'] ?>"
              <?= $f['id'] == $etudiant['filiere_id'] ? 'selected' : '' ?>
            ><?= htmlspecialchars($f['nom']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div style="display:flex;gap:0.8rem;margin-top:1.5rem;">
        <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
        <a href="index.php" class="btn btn-secondary">Annuler</a>
      </div>

    </form>
  </div>

</div>

<script src="assets/js/script.js"></script>
</body>
</html>
