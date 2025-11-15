<?php

session_start();


// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "association_projet");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $projet_id = (int)$_GET['id'];

    // Récupérer les infos du projet
    $stmt = $conn->prepare("SELECT * FROM projets WHERE id = ?");
    $stmt->bind_param("i", $projet_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $projet = $result->fetch_assoc();
    } else {
        echo "Projet non trouvé.";
        exit;
    }

    $stmt->close();
} else {
    echo "ID de projet invalide.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['montant']) && is_numeric($_POST['montant']) && $_POST['montant'] > 0) {
        $montant_don = (float)$_POST['montant'];

        // Ici tu peux enregistrer le don dans la base, par exemple :
        $update = $conn->prepare("UPDATE projets SET montant_collecte = montant_collecte + ? WHERE id = ?");
        $update->bind_param("di", $montant_don, $projet_id);
        if ($update->execute()) {
            // Ici on ajoute l'insertion dans la table don
            $donateur_id = $_SESSION['donateur_id']; // Assurez-vous que l'utilisateur est connecté et que son ID est stocké dans la session
            $insert_don = $conn->prepare("INSERT INTO dons (donateur_id, projet_id, montant) VALUES (?, ?, ?)");
            $insert_don->bind_param("iid", $donateur_id, $projet_id, $montant_don);
            $insert_don->execute();
            $insert_don->close();

            header("Location: faire_don.php?id=" . $projet_id . "&success=1");
            exit();
        } else {
            echo "<p>Erreur lors de l'enregistrement du don.</p>";
        }
        $update->close();
    } else {
        echo "<p>Montant invalide.</p>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Faire un don</title>
        <link rel="stylesheet" href="faire_don.css">
    </head>
    <body>
    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
        <p style="color:green;">Merci pour votre don !</p>
    <?php endif; ?>
        <div class="project">
            <h1>Faire un don pour : <?php echo $projet['nom_projet']; ?></h1>
            <p><b>Description :</b><br> <?php echo $projet['description']; ?></p>
            <p><b>Montant collecté : </b><?php echo $projet['montant_collecte']; ?> €</p>
            <p><b>Montant restant à collecter : </b><?php echo number_format(($projet['montant_total'] - $projet['montant_collecte']),2); ?> €</p>
            <p><b>Date limite : </b><?php echo $projet['date_limite']; ?></p>
        </div>
        <form id="form-don" method="POST" action="faire_don.php?id=<?php echo $projet_id; ?>">
            <label for="montant">Montant du don (€) :</label>
            <input type="number" id="montant" name="montant" step="0.01" required>
            <button type="submit">Faire un don</button>
        </form>

        <a href="page_donateur.php">Retour à l'accueil</a>

    </body>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.querySelector('form');
            const montantInput = document.getElementById('montant');

            form.addEventListener('submit', function(e) {
                const montant = parseFloat(montantInput.value);

                // Vérifie si le montant est vide, pas un nombre, ou négatif
                if (isNaN(montant) || Number(montant) <= 0) {
                    alert("Veuillez entrer un montant valide supérieur à zéro.");
                    e.preventDefault(); // Empêche l'envoi du formulaire
                }
            });
        });
</script>

</html>
