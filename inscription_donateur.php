<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pseudo = $_POST['pseudo'];
    $password = $_POST['password'];
    $cin = $_POST['cin'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    
    $conn = new mysqli("localhost", "root", "", "association_projet");
    if ($conn->connect_error) {
        die("Échec de la connexion: " . $conn->connect_error);
    }
    
    // Vérifier s'il existe déjà un utilisateur avec le même pseudo, cin ou email
    $stmt = $conn->prepare("SELECT pseudo, cin, email FROM donateurs WHERE pseudo = ? OR cin = ? OR email = ?");
    $stmt->bind_param("sss", $pseudo, $cin, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    $erreurs = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            if ($row['pseudo'] === $pseudo) {
                $erreurs[] = "Ce pseudo est déjà utilisé.";
            }
            if ($row['cin'] === $cin) {
                $erreurs[] = "Ce numéro de CIN est déjà utilisé.";
            }
            if ($row['email'] === $email) {
                $erreurs[] = "Cet email est déjà utilisé.";
            }
        }
    }

    $stmt->close();

    if (empty($erreurs)) {
        // Aucun doublon trouvé, on peut insérer
        $req = $conn->prepare("INSERT INTO donateurs (pseudo, password, cin, nom, prenom, email) VALUES (?, ?, ?, ?, ?, ?)");
        $req->bind_param("ssssss", $pseudo, $password, $cin, $nom, $prenom, $email);
        
        if ($req->execute()) {
            echo "Inscription réussie !";
        } else {
            echo "Erreur: " . $req->error;
        }
        $req->close();
    } else {
        // Afficher les erreurs
        foreach ($erreurs as $erreur) {
            echo "<p style='color: red;'>$erreur</p>";
        }
    }

    $conn->close();
}
?>

