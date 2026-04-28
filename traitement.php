<?php
require 'connexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom        = trim($_POST['nom']        ?? '');
    $prenom     = trim($_POST['prenom']     ?? '');
    $filiere_id = intval($_POST['filiere_id'] ?? 0);

    if ($nom !== '' && $prenom !== '' && $filiere_id > 0) {
        $stmt = $pdo->prepare("INSERT INTO etudiants (nom, prenom, filiere_id) VALUES (:nom, :prenom, :filiere_id)");
        $stmt->execute([
            ':nom'        => $nom,
            ':prenom'     => $prenom,
            ':filiere_id' => $filiere_id,
        ]);
    }
}

header('Location: index.php?msg=ajout');
exit;
