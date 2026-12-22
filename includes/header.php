<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Médiathèque — Portail interne</title>
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-900 antialiased">
<!-- header -->
<header class="border-b border-gray-200 bg-white">
    <nav class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-3 px-4 py-4 sm:justify-between">
        <a href="index.php" class="w-full text-center text-lg font-bold text-blue-700 sm:w-auto sm:text-left sm:text-xl">
            MediathequeConnect
        </a>
        <div class="flex w-full flex-wrap items-center justify-center gap-x-4 gap-y-2 text-sm sm:w-auto sm:justify-end sm:gap-x-5">

            <a href="index.php" class="text-gray-700 hover:text-blue-700">
                Accueil
            </a>

            <a href="ouvrages.php" class="text-gray-700 hover:text-blue-700">
                Ouvrages
            </a>

            <a href="adherents.php" class="text-gray-700 hover:text-blue-700">
                Adhérents
            </a>

            <a href="prets.php" class="text-gray-700 hover:text-blue-700">
                Prêts
            </a>

            <a href="login.php" class="rounded-lg bg-blue-700 px-3 py-2 text-white hover:bg-blue-800">
                Connexion
            </a>

        </div>

    </nav>
</header>
</body>
</html>