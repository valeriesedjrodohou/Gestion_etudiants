<?php
// ===== CONNEXION BASE DE DONNÉES =====
$host   = 'localhost';
$dbname = 'gestion_etudiants';
$user   = 'root';
$pass   = '';   // Modifier si nécessaire (WAMP/XAMPP : '' | Linux : '' ou 'root')

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('<div style="font-family:sans-serif;padding:2rem;background:#1a1d27;color:#ff4f6a;">
        <strong>Erreur de connexion :</strong> ' . htmlspecialchars($e->getMessage()) . '
        <br><small>Vérifiez vos paramètres dans connexion.php</small>
    </div>');
}
