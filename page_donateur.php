<?php
session_start();

// Vérifie que le donateur est connecté
if (!isset($_SESSION['donateur_id'])) {
    // Pas connecté => rediriger vers la page de connexion
    header("Location: connexion_donateur.php");
    exit;
}
// Si connecté, tu récupères son ID
$donateur_id = $_SESSION['donateur_id'];

// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "association_projet");

// Vérifier la connexion
if ($conn->connect_error) {
    die("Échec de la connexion: " . $conn->connect_error);
}

// Initialiser la requête de base
$sql = "SELECT * FROM projets WHERE date_limite >= CURDATE() AND montant_collecte < montant_total";

// Si un mot clé est soumis
if (isset($_POST['search']) && !empty(trim($_POST['search']))) {
    $search = '%' . trim($_POST['search']) . '%';
    $stmt = $conn->prepare("SELECT * FROM projets WHERE (nom_projet Like ? OR description LIKE ?) AND date_limite >= CURDATE() AND montant_total > 0");
    $stmt->bind_param("ss", $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Aucun mot clé => afficher tous les projets valides
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceuil pour donateurs</title>
    <link rel="stylesheet" href="page_donateur.css">
</head>
<body>
    
    <!-- Titre centré -->
    <h1>Projets disponibles pour les dons</h1>
    
    <!-- Conteneur principal pour les projets et le formulaire -->
    <div class="container">
        <!-- Formulaire pour rechercher des projets -->
        <div class="recherche">
            <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                <label for="search">Rechercher un projet : (Laisser vide pour afficher tous les projets)</label>
                <input type="text" id="search" name="search" placeholder="Entrez un mot-clé">
                <button type="submit">Rechercher</button>
            </form>
        </div>

        <!-- Affichage des projets -->
        <div class="projects">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="projet">
                        <h2><?php echo htmlspecialchars($row['nom_projet']); ?></h2>
                        <p><b>Description : </b><br><?php echo htmlspecialchars($row['description']); ?></p>
                        <p>Montant total à collecter: <b><?php echo number_format($row['montant_total'],2); ?> €</b></p>
                        <p>Montant restant à collecter : <b><?php echo number_format(($row['montant_total'] - $row['montant_collecte']),2);?> €</b></p>
                        <p>Date limite : <b><?php echo htmlspecialchars($row['date_limite']); ?></b></p>
                        <a href="faire_don.php?id=<?php echo $row['id']; ?>">Effectuer un don</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Aucun projet trouvé.</p>
            <?php endif; ?>
        </div>
        <!-- Bouton "Voir mes dons" -->
        <div class="voir-mes-dons">
            <a href="mes_dons.php" class="btn-don">Voir mes dons</a>
        </div>
        <div class="deconnexion">
            <a href="logout.php">Deconnexion</a>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; <?php echo date("Y"); ?> - Tous droits réservés - Projet de collecte de dons</p>
    </footer>

</body>
</html>

<?php
$conn->close();
?>
