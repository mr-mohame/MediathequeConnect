<?php

session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// connixion avec la base de donne 
require_once __DIR__ . '/../config/database.php';

// header
require_once __DIR__ . '/../includes/header.php';

// recuper les action d'id
$action = $_GET['action'] ?? 'afficher';
$id = $_GET['id'] ?? NULL;

// prour stock error
$error = '';
$ouvr=[];
    $search = trim($_GET['search'] ?? '');



    // 
    if($search === ''){
        // $error = "veuillez remplir les champs";
        $sql = 'SELECT * FROM ouvrages ORDER BY id ASC';
        $stmt = $pdo->query($sql);
    }else{
        $sql = 'SELECT * FROM ouvrages WHERE titre LIKE :search OR auteur LIKE :search OR isbn LIKE :search ORDER BY id ASC';
        $stmt = $pdo->prepare($sql);
         $stmt->execute([
            'search' => '%' . $search . '%'
         ]);
    
    }
    // recuper les ouvrages trouve
    $ouvr = $stmt->fetchAll();

    if(count($ouvr) === 0 && $search !== ''){
        $error = "aucun ouvrage trouve avec ce nom.";
    }


?>
<!-- ================================================================= -->
<main class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
<!-- afficher le msg erreur cest ne trouve pas des ouvrage  -->
 <?php if($error !== ''): ?>
    <p class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>        
  <div class="flex justify-between itemrs-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800 ">
        Catalogue des ouvrages
    </h1>
    <button type="button"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg" id="ajouter-ouvrage"> 
            Ajouter
 </button>
 </div>
 <!-- ================================================================= -->
    <!-- Barre de recherche -->
    <form method="GET" class="w-full flex flex-col sm:flex-row gap-3 mb-6">

        <input
            type="search"
            name="search"
            value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
            placeholder="Rechercher un ouvrage..."
            class="w-full min-w-0 flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 ">

        <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-blue-600 text-white rounded-lg cursor-pointer">
            Rechercher
        </button>

    </form>
<!-- ================================================================= -->
    <!-- tableau -->
    <div class="w-full overflow-x-auto rounded-lg shadow bg-white">

        <table class="w-full min-w-[700px] text-sm text-left">

            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-4">ID</th>
                    <th class="px-4 py-4">Titre</th>
                    <th class="px-4 py-4">Auteur</th>
                    <th class="px-4 py-4">ISBN</th>
                    <th class="px-4 py-4">Année</th>
                    <th class="px-4 py-4">Exemplaires</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                <?php foreach($ouvr as $ouvrages): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <?= $ouvrages['id'] ?>
                        </td>

                        <td class="px-4 py-3">
                            <?= htmlspecialchars($ouvrages['titre']) ?>
                        </td>


                        <td class="px-4 py-3">
                            <?= htmlspecialchars($ouvrages['auteur'] ?? '') ?>
                        </td>


                        <td class="px-4 py-3">
                            <?= htmlspecialchars($ouvrages['isbn'] ?? '') ?>
                        </td>


                        <td class="px-4 py-3">
                            <?= $ouvrages['annee_publication'] ?>
                        </td>


                        <td class="px-4 py-3">
                            <?= $ouvrages['nomber_exemplaires'] ?>
                        </td>
                        <!--  -->
                        <td>
                            <a href="ouvrages.php?action=modifier&id=<?=$ouvrages['id']?>"
                            class="text-blue-500 px-3 py-1"> Modifier
                            </a>

                            <a href="ouvrages.php?action=supprimer&id=<?=$ouvrages['id']?>"
                            class="text-red-500 px-3 py-1"> Supprimer
                            </a>
                        </td>
                    </tr>  
                <?php endforeach; ?>      
                        
                        
            </tbody>

        </table>

    </div>
<!-- ================================================================= -->
    <!-- popup ajouter -->
<div id="formul_ajouter" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-lg p-6 rounded-lg">

        <h2 class="text-xl font-bold mb-5">
            Ajouter un ouvrage
        </h2>

        <form method="POST" action="ouvrages.php">

            <div class="mb-3">
                <label class="block mb-1">Titre</label>
                <input type="text" name="titre" required
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-3">
                <label class="block mb-1">Auteur</label>
                <input type="text" name="auteur" required
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-3">
                <label class="block mb-1">ISBN</label>
                <input type="text" name="isbn" required
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-3">
                <label class="block mb-1">Année de publication</label>
                <input type="number" name="annee_publication" required
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-5">
                <label class="block mb-1">Nombre d'exemplaires</label>
                <input type="number" name="nomber_exemplaires" required
                    class="w-full border rounded p-2">
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="fermerModal()"
                    class="bg-gray-300 px-4 py-2 rounded" id="annuler">
                    Annuler
                </button>

                <button type="submit" name="ajouter"
                    class="bg-blue-600 text-white px-4 py-2 rounded">
                    Ajouter
                </button>
            </div>

        </form>

    </div>
</div>
<!-- ================================================================= -->

</main>
<!-- ================================================================= -->
<!-- javascript -->
 <script>
    const ajouter = document.getElementById('ajouter-ouvrage');
    const popup = document.getElementById('formul_ajouter')
    const annuler = document.getElementById('annuler')
    ajouter.addEventListener('click', ()=> {
        popup.classList.remove('hidden');



    });
    annuler.addEventListener('click', ()=>{
        popup.classList.add('hidden');

    });

    
 </script>





 <?php 
 require_once __DIR__ . '/../includes/footer.php';
 ?>