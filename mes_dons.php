<?php
session_start();

// Vérifie que l'utilisateur est connecté
if (!isset($_SESSION['donateur_id'])) {
    header("Location: connexion_donateur.php");
    exit();
}

$donateur_id = $_SESSION['donateur_id'];

// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "association_projet");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Récupérer les dons de l'utilisateur
$stmt = $conn->prepare("
    SELECT dons.montant, dons.date_don, projets.nom_projet, projets.description
    FROM dons
    JOIN projets ON dons.projet_id = projets.id
    WHERE dons.donateur_id = ?
    ORDER BY dons.date_don DESC
");
$stmt->bind_param("i", $donateur_id);
$stmt->execute();
$result = $stmt->get_result();

$dons = [];
if ($result->num_rows > 0) {
    $dons = $result->fetch_all(MYSQLI_ASSOC);
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Dons</title>
    <link rel="stylesheet" href="mes_dons.css">
</head>
<body>
    <h1>Mes Dons</h1>

    <?php if (count($dons) > 0): ?>
        <div class="dons-container">
            <?php foreach ($dons as $don): ?>
                <div class="don">
                    <h3><?php echo htmlspecialchars($don['nom_projet']); ?></h3>
                    <div class="details">
                        <p class="montant">Montant du don : <?php echo number_format($don['montant'], 2); ?> €</p>
                        <p class="date">Date du don : <?php echo htmlspecialchars($don['date_don']); ?></p>
                        <p class="description">Description du projet : <?php echo htmlspecialchars($don['description']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Vous n'avez effectué aucun don pour l'instant.</p>
    <?php endif; ?>

    <a href="page_donateur.php">Retour à l'accueil</a>
</body>
</html>
