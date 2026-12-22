
 <?php

require_once __DIR__ . '/../includes/header.php';

?>

<?php
    require_once __DIR__ . '/../config/database.php';
    $resultat = $pdo->query("SELECT COUNT(*) FROM ouvrages"); 
    $nomberOuvrage = $resultat->fetchColumn();
 ?>

<main class="flex justify-center">
    
</main>


<!-- appeler footer avec php -->
 <?php 
 require_once __DIR__ . '/../includes/footer.php';
 ?>

