<?php
session_start();

// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "association_projet");

if ($conn->connect_error) {
    die("Échec de la connexion: " . $conn->connect_error);
}

// Vérifier si les données du formulaire sont soumises
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pseudo = $_POST['pseudo'];
    $password = $_POST['password'];

    // Vérifier l'existence du responsable avec ce pseudo et mot de passe
    $stmt = $conn->prepare("SELECT id, password FROM responsables WHERE pseudo = ?");
    $stmt->bind_param("s", $pseudo);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $stored_password);
        $stmt->fetch();

        // Vérifier le mot de passe
        if ($password==$stored_password) {
            // Authentification réussie
            $_SESSION['responsable_id'] = $id;
            header("Location: ajouter_projet.php"); // Rediriger vers la page d'ajout de projet
        } else {
            $_SESSION['error_message'] = "Mot de passe incorrect.";
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }
    } else {
        echo $_SESSION['error_message'] = "Utilisateur non trouvé.";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Responsable</title>
    <link rel="stylesheet" href="connexion.css">
</head>
<body>
    <h2>Connexion pour Responsable d'Association</h2>

    <?php
    if (isset($_SESSION['error_message'])) {
        echo '<div class="error">' . $_SESSION['error_message'] . '</div>';
        // Supprimer le message d'erreur après affichage
        unset($_SESSION['error_message']);
    }
    ?>

    <form action="connexion_responsable.php" method="POST">
        <label for="pseudo">Pseudo :</label>
        <input type="text" name="pseudo" required>
        <label for="password">Mot de passe :</label>
        <input type="password" name="password" required>
        <button type="submit">Se connecter</button>
    </form>

    <!-- Bouton pour retourner à la page d'accueil -->
    <a href="acceuil.php"><button>Retour à l'accueil</button></a>

</body>
</html>
