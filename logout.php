<?php
session_start(); // Toujours commencer par ça !

// Supprimer toutes les variables de session
session_unset();

// Détruire la session
session_destroy();

// Rediriger l'utilisateur vers la page de connexion (ou d'accueil)
header("Location: acceuil.php"); // ou index.php
exit();
?>
