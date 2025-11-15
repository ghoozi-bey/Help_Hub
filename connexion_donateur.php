<?php
session_start();

// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "association_projet");

if ($conn->connect_error) {
    die("Échec de la connexion: " . $conn->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pseudo = $_POST['pseudo'];
    $password = $_POST['password'];

    // Vérifier l'existence du donateur avec ce pseudo et mot de passe
    $stmt = $conn->prepare("SELECT id, password FROM donateurs WHERE pseudo = ?");
    $stmt->bind_param("s", $pseudo);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $stored_password);
        $stmt->fetch();

        // Vérifier le mot de passe
        if ($password==$stored_password) {
            // Authentification réussie
            $_SESSION['donateur_id'] = $id;
            header("Location: page_donateur.php"); // Rediriger vers la page d'accueil du donateur
            exit;
        } else {
            $_SESSION['error_message'] = "Mot de passe incorrect.";
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }
    } else {
        $_SESSION['error_message'] = "Utilisateur non trouvé.";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Donateur</title>
    <link rel="stylesheet" href="connexion.css">
</head>
<body>

    <h1>Connexion Donateur</h1>

    <!-- Afficher le message d'erreur s'il existe -->
    <?php
    if (isset($_SESSION['error_message'])) {
        echo '<div class="error">' . $_SESSION['error_message'] . '</div>';
        // Supprimer le message d'erreur après affichage
        unset($_SESSION['error_message']);
    }
    ?>

    <!-- Formulaire de connexion -->
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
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