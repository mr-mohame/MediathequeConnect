<?php
// toujour demarrer la session avant le moindre html
session_start();
// on a vue cest l'utilisateur est deja connecte on le redirige directement vers index.php
if(isset($_SESSION['username'])){
    header('Location: index.php');
    exit;
}
// charger le fichier database.php dans le fichier php actuel
require_once __DIR__ . '/../config/database.php';
// var pour stocker un msg erreur a afficher dans le html 
$error = '';
// verifie le formulaire a ete soumis la methode post
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // recupere les champs du formilaire (supp les espace)
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? ''; 

    // verifie que les deux valeur est des chaine
    if(!is_string($username) || !is_string($password)){
        $error = "donnees invalides";
    }else{

     $username = trim($username);
    // verification les trois champs doivent eter remplir (username OR email + password)
    if($username === '' || $password === ''){
        $error = "Veuillez remplir les champs.";
    }elseif (strlen($username) > 255 || strlen($password) > 72) {
    $error = "Identifiants incorrects.";
    }else{
        // 5. Préparer la requête SQL pour rechercher l'utilisateur en toute sécurité.
        // On utilise des paramètres pour envoyer les valeurs séparément de la requête.
        $sql = "SELECT id, username, Email, password FROM utilisateurs 
                WHERE username = :username OR Email = :Email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['username' => $username, 'Email' => $username]);

        // recuper l'utilisateru trouve
        $user = $stmt->fetch();

        //maintanent on a verifier cest l'utilisateur exicte &ET& que le password corresponde au hash 
        // password_verify() compare le mot de passe tapé EX:("123456") avec le hash bcrypt stocké en base

        if($user && password_verify($password, $user['password'])){
            // Bonne pratique : on régénère l'identifiant de session après une connexion réussie
            session_regenerate_id(true);

            // on onregistre les info dde l'utilisateur dans $_SESSION
            // cest donnees resteront accessible sur toutes les page de site 
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            // redirection vers la page d'accueil protegee
            header('Location: index.php');
            exit;
        }else{
            // pour la securite on reste vague : on ne precise pa si le password ou nom d'utilisateur ou email 
            $error = "Identifiants incorrects.";
        }
    }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Connexion - MediathequeConnect</title>
</head>

<body class="m-0 min-h-screen w-full bg-gray-100">

    <main class="min-h-screen w-full flex items-center justify-center p-4">

        <div class="w-full max-w-md bg-white p-6 sm:p-8 rounded-xl shadow-lg">

       <!-- Affichage du message d'erreur uniquement s'il y en a un -->
        <?php if ($error !== ''): ?>
            <!-- htmlspecialchars() protège contre les failles XSS -->
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
            <div class="text-center mb-8">
                <h1 class="w-full text-lg font-bold text-blue-700">
                    MediathequeConnect
                </h1>
            </div>

            <form action="" method="POST" class="space-y-5" novalidate>

                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                        Nom d'utilisateur ou Email
                    </label>

                    <input type="text" id="username" name="username" placeholder="Entrez votre nom d'utilisateur ou Email ..." required class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Mot de passe
                    </label>

                    <input type="password" id="password" name="password" placeholder="Entrez votre mot de passe" required class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition duration-200">
                    Se connecter
                </button>

            </form>
        </div>

    </main>

</body>
</html>
