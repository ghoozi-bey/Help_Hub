<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pseudo = $_POST['pseudo'];
    $password = $_POST['password'];
    $cin = $_POST['cin'];
    $idFiscal = $_POST['id_fiscal'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $association = $_POST['association'];

    $conn = new mysqli("localhost", "root", "", "association_projet");

    if ($conn->connect_error) {
        die("Échec de la connexion: " . $conn->connect_error);
    }

    // Vérifier s'il existe déjà un utilisateur avec le même pseudo, cin, id fiscal ou email
    $stmt = $conn->prepare("SELECT pseudo, cin, id_fiscal, email FROM responsables WHERE pseudo = ? OR cin = ? OR id_fiscal = ? OR email = ?");
    $stmt->bind_param("ssss", $pseudo, $cin, $idFiscal, $email);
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
            if ($row['id_fiscal'] === $idFiscal) {
                $erreurs[] = "Cet identifiant fiscal est déjà utilisé.";
            }
            if ($row['email'] === $email) {
                $erreurs[] = "Cet email est déjà utilisé.";
            }
        }
    }

    $stmt->close();

    if (empty($erreurs)) {
        // Aucun doublon trouvé, on peut insérer
        $req = $conn->prepare("INSERT INTO responsables (pseudo, password, cin, id_fiscal, nom, prenom, email, association) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $req->bind_param("ssssssss", $pseudo, $password, $cin, $idFiscal, $nom, $prenom, $email, $association);

        if ($req->execute()) {
            echo "Inscription réussie !";
        } else {
            echo "Erreur lors de l'inscription : " . $req->error;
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
