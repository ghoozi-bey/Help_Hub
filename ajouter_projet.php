<?php 
session_start();

// Vérifier si le responsable est authentifié
if (!isset($_SESSION['responsable_id'])) {
    header("Location: connexion_responsable.php");
    exit();
}

// Vérifie si la session contient un message flash à afficher
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    echo "<script>alert('" . $flash['msg'] . "');</script>";
    
    // Effacer le message après l'affichage
    unset($_SESSION['flash']);
}

$conn = new mysqli("localhost", "root", "", "association_projet");

// Vérifier la connexion
if ($conn->connect_error) {
    die("Échec de la connexion: " . $conn->connect_error);
}

// Récupérer les projets du responsable
$sql = "SELECT * FROM projets WHERE responsable_id = ? AND date_limite >= CURDATE() AND montant_collecte < montant_total";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['responsable_id']);
$stmt->execute();
$result = $stmt->get_result();

// Récupérer les informations du responsable pour l'affichage de son profil
$responsable_sql = "SELECT * FROM responsables WHERE id = ?";
$responsable_stmt = $conn->prepare($responsable_sql);
$responsable_stmt->bind_param("i", $_SESSION['responsable_id']);
$responsable_stmt->execute();
$responsable_result = $responsable_stmt->get_result();
$responsable_data = $responsable_result->fetch_assoc();

// Ajout d'un nouveau projet
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'ajouter') {
    $nom  = trim($_POST['nom_projet']);
    $desc = trim($_POST['description']);
    $montant = floatval($_POST['montant_total']);
    $dateIn = $_POST['date_limite'];
    $date_limite = DateTime::createFromFormat('Y-m-d', $dateIn);
    $date_limite = $date_limite->format('Y-m-d');

    $insert = $conn->prepare("INSERT INTO projets (responsable_id, nom_projet, description, montant_total, date_limite)
                            VALUES (?, ?, ?, ?, ?)");
    $insert->bind_param('issds', $_SESSION['responsable_id'], $nom, $desc, $montant, $date_limite);
    if ($insert->execute()) {
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Le projet a été ajouté avec succès.'];
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Erreur lors de l\'ajout du projet.'];
    }
    $insert->close();
    header('Location: ajouter_projet.php');
}

// Vérifier la suppression d'un projet
if (isset($_GET['delete_projet_id'])) {
    $projet_id = $_GET['delete_projet_id'];

    // Vérifier si le projet a des dons
    $don_sql = "SELECT COUNT(*) FROM dons WHERE projet_id = ?";
    $don_stmt = $conn->prepare($don_sql);
    $don_stmt->bind_param("i", $projet_id);
    $don_stmt->execute();
    $don_result = $don_stmt->get_result();
    $don_count = $don_result->fetch_row()[0];

    if ($don_count == 0) {
        // Si aucun don n'a été effectué, supprimer le projet
        $delete_sql = "DELETE FROM projets WHERE id = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("i", $projet_id);
        
        if ($delete_stmt->execute()) {
            echo "<script>alert('Le projet a été supprimé avec succès.'); window.location.href = 'ajouter_projet.php';</script>";
        } else {
            echo "Erreur lors de la suppression du projet.";
        }
        $delete_stmt->close();
    } else {
        echo "<script>alert('Impossible de supprimer ce projet car des dons ont été effectués.');</script>";
    }

    $don_stmt->close();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Projets</title>
    <link rel="stylesheet" href="ajouter_projet.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="profil_responsable.php">Mon Profil</a></li>
        </ul>
    </nav>

    <h1>Mes Projets</h1>

    <!-- Affichage des projets -->
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="projet">
            <h2><?php echo $row['nom_projet']; ?></h2>
            <p><?php echo $row['description']; ?></p>
            <p>Montant total à collecter : <?php echo $row['montant_total']; ?> €</p>

            <!-- Bouton pour afficher les donateurs -->
            <form action="visualiser_donateurs.php" method="GET">
                <input type="hidden" name="projet_id" value="<?php echo $row['id']; ?>">
                <button type="submit">Voir les donateurs</button>
            </form>

            <!-- Bouton de suppression du projet -->
            <form action="ajouter_projet.php" method="GET" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce projet ?');">
                <input type="hidden" name="delete_projet_id" value="<?php echo $row['id']; ?>">
                <button type="submit" style="background-color: red; color: white;">Supprimer ce projet</button>
            </form>
        </div>
    <?php endwhile; ?>

    <hr>
    <!-- Formulaire pour ajouter un projet -->
    <h2>Ajouter un Nouveau Projet</h2>
    <form action="ajouter_projet.php" method="POST"id="projet-form">
        <input type="hidden" name="action" value="ajouter">
        
        <label for="nom_projet">Nom du projet :</label><br>
        <input type="text" name="nom_projet" required><br>

        <label for="description">Description :</label><br>
        <textarea name="description" required></textarea><br>

        <label for="montant_total">Montant total à collecter :</label><br>
        <input type="number" name="montant_total" required><br>

        <label for="date_limite">Date limite de collecte des dons :</label><br>
        <input type="date" id="date_limite" name="date_limite" required
        value="<?php echo date('Y-m-d', strtotime('+1 week')); ?>"><br>

        <button type="submit">Ajouter le projet</button>

    </form>
    
    <p id="erreurs" style="font-weight: bold; margin-left: 5%;"></p><br>
    <div class="deconnexion">
        <a href="logout.php">Deconnexion</a>
    </div>
    <!-- script pour controller les données introduites -->
    <script>
        (function(){
            let form = document.getElementById('projet-form');
            let errDiv = document.getElementById('erreurs');
            let montantIn = form.querySelector('[name="montant_total"]');
            let dateIn = form.querySelector('[name="date_limite"]');
            form.addEventListener('submit', function(e){  
                let montant = parseFloat(montantIn.value);
                let date  = new Date(dateIn.value);
                let dateMin   = new Date();
                dateMin.setDate(dateMin.getDate() + 6); // Date minimum : une semaine après aujourd'hui
                let errors = [];

                // Vérifier le montant
                if (isNaN(montant) || montant < 0) {
                    errors.push('Le montant doit être positif!');
                }

                // Vérifier la date limite
                if (date < dateMin) {
                    errors.push('La date limite doit être au moins une semaine après aujourd\'hui!');
                }

                // Afficher les erreurs
                if (errors.length > 0) {
                    e.preventDefault(); // Empêcher l'envoi du formulaire
                    
                    errDiv.innerHTML = '';
                    for(let i = 0; i < errors.length; i++){
                        errDiv.innerHTML+=errors[i]+'<br>';
                    }
                } else {
                    errDiv.innerHTML = ''; // Effacer les erreurs
                }
            });
        })();
    </script>
</body>
</html>

<?php
$stmt->close();
$responsable_stmt->close();
$conn->close();
?>
