<?php
// Si la session existe, on affiche le nom de l'utilisateur.
//     Sinon, on le renvoie vers login.php

//  on a demarre la session existante 
 session_start();

//  on ajouter la protection pour la page 
// si la cle 'username' m'existe pas dans $_SESSION l'utilisateur nest pas connecte
if(!isset($_SESSION['username'])){
    header('Location: login.php');
    exit;
}

// recupere le nom d'utilisateur stocker dans la session;
$username = $_SESSION['username'];
?> 

 <?php

require_once __DIR__ . '/../includes/header.php';

?>

<?php
    require_once __DIR__ . '/../config/database.php';
    $resultat = $pdo->query("SELECT COUNT(*) FROM ouvrages"); 
    $nomberOuvrage = $resultat->fetchColumn();
 ?>

<main class="flex justify-center">
    <h1 class="text-2xl font-bold text-green-600 mb-3">
            Bienvenue, <?= htmlspecialchars($username) ?> !
        </h1>
</main>


<!-- appeler footer avec php -->
 <?php 
 require_once __DIR__ . '/../includes/footer.php';
 ?>

