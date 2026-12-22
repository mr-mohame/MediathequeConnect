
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

            <div class="text-center mb-8">
                <h1 class="w-full text-lg font-bold text-blue-700">
                    MediathequeConnect
                </h1>
<!-- 
                <p class="text-gray-500 mt-2">
                    Connectez-vous à votre espace
                </p> -->
            </div>

            <form action="" method="POST" class="space-y-5">

                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                        Nom d'utilisateur ou Email
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Entrez votre nom d'utilisateur ou Email ..."
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Mot de passe
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Entrez votre mot de passe"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition duration-200"
                >
                    Se connecter
                </button>

            </form>

            <p class="text-center text-sm text-gray-400 mt-6">
                Accès réservé au responsable.
            </p>

        </div>

    </main>

</body>
</html>
