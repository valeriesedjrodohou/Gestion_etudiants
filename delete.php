<?php
require 'connexion.php';

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM etudiants WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

header('Location: index.php?msg=suppr');
exit;
