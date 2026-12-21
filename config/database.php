<?php 

$host = "db";
$port = "5432";
$dbname = getenv("POSTGRES_DB");
$username = getenv("POSTGRES_USER");
$password = getenv("POSTGRES_PASSWORD");

$dsn = "pgsql:host=$host;port=$port;dbname=$dbname";

try{
    $pdo = new PDO($dsn, $username, $password);

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

}catch(PDOException $e){
    echo "Erreur de connexion : " . $e->getMessage();
}