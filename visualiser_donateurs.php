<?php 
session_start();

// Vérifier si le responsable est authentifié
if (!isset($_SESSION['responsable_id'])) {
    header("Location: connexion_responsable.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "association_projet");

// Vérifier la connexion
if ($conn->connect_error) {
    die("Échec de la connexion: " . $conn->connect_error);
}

if (isset($_GET['projet_id'])) {
    $projet_id = $_GET['projet_id'];

    // Récupérer les informations du projet
    $sql_projet = "SELECT * FROM projets WHERE id = ?";
    $stmt_projet = $conn->prepare($sql_projet);
    $stmt_projet->bind_param("i", $projet_id);
    $stmt_projet->execute();
    $result_projet = $stmt_projet->get_result();
    $projet = $result_projet->fetch_assoc();

    // Récupérer les donateurs et montants
    $sql_dons = "SELECT donateurs.nom, donateurs.prenom, dons.montant
                 FROM dons
                 JOIN donateurs ON dons.donateur_id = donateurs.id
                 WHERE dons.projet_id = ?";
    $stmt_dons = $conn->prepare($sql_dons);
    $stmt_dons->bind_param("i", $projet_id);
    $stmt_dons->execute();
    $result_dons = $stmt_dons->get_result();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donateurs pour : <?php echo $projet['nom_projet']; ?></title>
    <link rel="stylesheet" href="visualiser_donateurs.css">
</head>
<body>
    <h1>Donateurs pour le projet "<?php echo $projet['nom_projet']; ?>"</h1>

    <!-- Affichage des donateurs -->
    <?php if ($result_dons->num_rows > 0): ?>
        <table>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Montant</th>
            </tr>
            <?php
            $total_collecte = 0;
            while ($don = $result_dons->fetch_assoc()):
                $total_collecte += $don['montant'];
            ?>
                <tr>
                    <td><?php echo $don['nom']; ?></td>
                    <td><?php echo $don['prenom']; ?></td>
                    <td><?php echo $don['montant']; ?> €</td>
                </tr>
            <?php endwhile; ?>
        </table>
        <p><strong>Montant total collecté : <?php echo $total_collecte; ?> €</strong></p>
    <?php else: ?>
        <p>Aucun donateur n'a participé à ce projet.</p>
    <?php endif; ?>

    <a href="ajouter_projet.php">Retour à mes projets</a>

</body>
</html>

<?php
$stmt_projet->close();
$stmt_dons->close();
$conn->close();
?>
