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

// Récupérer les informations du responsable
$sql = "SELECT * FROM responsables WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['responsable_id']);
$stmt->execute();
$result = $stmt->get_result();
$responsable = $result->fetch_assoc();

// Si le formulaire est soumis, mettre à jour les informations du responsable
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $nom_association = $_POST['nom_association']; // Ajout du nom de l'association
    $password = $_POST['password']; // Le mot de passe
    $cin = $_POST['cin']; // Le CIN

    // Si un nouveau mot de passe est saisi
    if (!empty($password)) {
        $new_password = $password;
    } else {
        // Sinon on garde l'ancien mot de passe
        $new_password = $responsable['password']; 
    }

    // Mettre à jour les informations du responsable
    $update_sql = "UPDATE responsables SET nom = ?, prenom = ?, email = ?, association = ?, password = ?, cin = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssssssi", $nom, $prenom, $email, $nom_association, $new_password, $cin, $_SESSION['responsable_id']);
    
    if ($update_stmt->execute()) {
        echo "<script>alert('Profil mis à jour avec succès!');</script>";
    } else {
        echo "Erreur de mise à jour: " . $update_stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil</title>
    <link rel="stylesheet" href="ajouter_projet.css">
</head>
<body>
    <h1>Mon Profil</h1>
    
    <form action="profil_responsable.php" method="POST">
        <label for="nom">Nom :</label>
        <input type="text" name="nom" value="<?php echo $responsable['nom']; ?>" required><br>

        <label for="prenom">Prénom :</label>
        <input type="text" name="prenom" value="<?php echo $responsable['prenom']; ?>" required><br>

        <label for="email">Email :</label>
        <input type="email" name="email" value="<?php echo $responsable['email']; ?>" required><br>

        <label for="nom_association">Nom de l'association :</label>
        <input type="text" name="nom_association" value="<?php echo $responsable['association']; ?>"><br>

        <label for="password">Mot de passe :</label>
        <input type="password" name="password" placeholder="Nouveau mot de passe (laisser vide pour garder l'ancien)"><br>

        <label for="cin">CIN :</label>
        <input type="text" name="cin" value="<?php echo $responsable['cin']; ?>" required><br>

        <button type="submit">Mettre à jour le profil</button>
    </form>
    
    <hr>
    <a href="ajouter_projet.php">Retour à la gestion des projets</a>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
           
