<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// connixion avec la base de donne 
require_once __DIR__ . '/../config/database.php';
// recuperer les categories
$sql = 'SELECT id, libelle FROM categories ORDER BY libelle';
$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// prour stock error
$error_ajout = '';
$error = '';
$ouvr=[];
// recuper les action d'id ajouter
$action = $_GET['action'] ?? 'afficher';
$id = $_GET['id'] ?? NULL;

// traitment Post (ajouter)
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['ajouter'])){

$titre = trim($_POST['titre'] ?? '');
$auteur = trim($_POST['auteur'] ?? '');
$isbn = trim($_POST['isbn'] ?? '');
$annee_publication = trim($_POST['annee_publication'] ?? '');   
$nomber_exemplaires = trim($_POST['nomber_exemplaires'] ?? ''); 

// verificatio de type
if(!is_string($titre) || !is_string($auteur) ||
   !is_string($isbn) || !is_string($annee_publication) ||
   !is_string($nomber_exemplaires) || !is_array($categories_selectionnees))
{

    $error_ajout = 'donnes invalide';

}else if(filter_var($annee_publication, FILTER_VALIDATE_INT) !== false && 
   filter_var($nomber_exemplaires, FILTER_VALIDATE_INT) !== false && 
            (int)$annee_publication < 0 || (int)$nomber_exemplaires < 0)
{

    $error_ajout = "Année ou nombre d'exemplaires invalide.";
}else{
    // commencer une transaction pour executer plusieurs operations sql ensemble
    $pdo->beginTransaction();

    // ajouter le livre dans la table ouvrages
    $sql= 'INSERT INTO ouvrages (titre, auteur, isbn, annee_publication, nomber_exemplaires)
    VALUES (:titre, :auteur, :isbn, :annee_publication, :nomber_exemplaires) RETURNING id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'titre' => $titre,
        'auteur' => $auteur,
        'isbn' => $isbn,
        'annee_publication' => $annee_publication,
        'nomber_exemplaires' => $nomber_exemplaires
    ]);
    
    // recuperer l'id du livre ajouter
    $id_ouvrage = $stmt->fetchColumn();

    // ajouter les categorie
    $sql = 'INSERT INTO ouvrage_categorie (id_ouvrage, id_categorie) 
            VALUES (:id_ouvrage, :id_categorie)';
    $stmt = $pdo->prepare($sql);
    
    // associer chaque categorie au liver
    foreach($_POST['categories'] as $id_categorie){
        $stmt->execute([
            ':id_ouvrage' => $id_ouvrage,
            ':id_categorie' => $id_categorie
        ]);
    }
    
    // valider et enrigestrer les operation
    $pdo->commit();

    header('Location: ouvrages.php?success=ajout');
    exit;
}
}
// msg de succes
if(isset($_GET['success']) && $_GET['success'] === 'ajout'){
    $success = "ouvrage ajoute avec succes";
}else{
    $success = '';
}
// ================================================================================

// traitment de post
if($_SERVER['REQUEST_METHOD']=== 'POST' && isset($_POST['modifier'])){
    $id = $_POST['id'] ?? null;
    $titre = trim($_POST['titre'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $annee_publication = trim($_POST['annee_publication'] ?? '');
    $nomber_exemplaires = trim($_POST['nomber_exemplaires'] ?? '');

    if($titre === '' || $auteur === '' || 
       $isbn === '' || $annee_publication === '' || 
       $nomber_exemplaires === ''){

        $error = 'Remplir tous les champ';

       }else if(filter_var($id, FILTER_VALIDATE_INT) === false || 
                filter_var($annee_publication, FILTER_VALIDATE_INT) == false ||
                filter_var($nomber_exemplaires, FILTER_VALIDATE_INT) == false || 
                (int)$nomber_exemplaires < 0){
                    $error = "valeurs invalide:";
            

       }else{
        $sql = 'UPDATE ouvrages SET 
                    titre = :titre,
                    auteur = :auteur,
                    isbn = :isbn,
                    annee_publication = :annee_publication,
                    nomber_exemplaires = :nomber_exemplaires
                    WHERE id = :id';
                    
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        'titre' => $titre,
                        'auteur' => $auteur,
                        'isbn' => $isbn,
                        'annee_publication' => $annee_publication,
                        'nomber_exemplaires' => $nomber_exemplaires,
                        'id' => $id
                    ]);

                    header('Location: ouvrages.php?success_modifier=modifier');
                    exit;
       }


}
if (isset($_GET['success_modifier']) && $_GET['success_modifier'] === 'modifier') {
    $success_modifier = "ouvrage modifier avec succes.";
} else {
    $success_modifier = '';
}

// recuper l'ouvrage à modifier et check cest l'utilisateur click sur modifier or no 
$ouvrage = null;

if ($action === 'modifier' && $id !== null) {

    $sql = 'SELECT * FROM ouvrages WHERE id = :id';

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id' => $id
    ]);

    $ouvrage = $stmt->fetch();
}
// =========================================================================
// 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmer'])) {
    $id = $_POST['id'] ?? null;
    if (
        filter_var($id, FILTER_VALIDATE_INT) === false ||
        (int)$id <= 0
    ) {
        $error = "identifiant invalide.";

    } else {
        $sql = 'SELECT COUNT(*) FROM prets WHERE id_ouvrages = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id' => (int)$id
        ]);

        $nombre_prets = (int)$stmt->fetchColumn();

        if ($nombre_prets > 0) {

            $error = "impossible de supprimer cet ouvrage";

        } else {
            $sql = 'DELETE FROM ouvrages WHERE id = :id';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'id' => (int)$id
            ]);
            header('Location: ouvrages.php?success_supprime=confirmer');
            exit;
        }
    }
}

// Message de succès
if (isset($_GET['success_supprime']) && $_GET['success_supprime'] === 'confirmer') {
    $success_supprime = "ouvrage supprimé avec succes.";
} else {
    $success_supprime = '';
}

// =========================================================================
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

// header
require_once __DIR__ . '/../includes/header.php';
?>
<!-- ================================================================= -->
<main class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
 

<!-- afficher le msg succes d'ajouter  -->
 <?php if($success !== ''): ?>
    <p id="success" class="text-center mb-4 p-3 bg-green-700 text-white rounded-lg">
        <?= htmlspecialchars($success) ?>
    </p>
<?php endif; ?> 
<!-- afficher le msg succes deu suppression  -->
 <?php if($success_supprime !== ''): ?>
    <p id="success_supprime" class="text-center mb-4 p-3 bg-green-700 text-white rounded-lg">
        <?= htmlspecialchars($success_supprime) ?>
    </p>
<?php endif; ?>   
<?php if ($error !== ''): ?>
        <p id="error" class="text-center text-red-600 text-sm mb-3">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>
    <!--  -->
    <?php if ($success_modifier !== ''): ?>
        <p id="success_modifier" class="text-center mb-4 p-3 bg-green-700 text-white rounded-lg">
            <?= htmlspecialchars($success_modifier) ?>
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
                            class="text-blue-500 px-3 py-1" id="btnModifier"> Modifier
                            </a>

                            <a href="ouvrages.php?action=supprimer&id=<?=$ouvrages['id']?>"
                            class="text-red-500 px-3 py-1" id="btnSupprime"> Supprimer
                            </a>
                        </td>
                    </tr>  
                <?php endforeach; ?>      
                        
                        
            </tbody>

        </table>

    </div>
<!-- ================================================================= -->
    <!-- popup ajouter -->

<div id="formul_ajouter"
    class="hidden fixed inset-0 z-50 bg-black/50
           flex items-center justify-center
           p-3 sm:p-5">

    <div class="bg-white w-full max-w-lg
                max-h-[90vh] overflow-y-auto
                p-4 sm:p-6 rounded-lg">

        <h2 class="text-xl font-bold mb-5">
            Ajouter un ouvrage
        </h2>

        <form method="POST" action="ouvrages.php">

            <?php if ($error !== ''): ?>
                <p class="text-red-600 text-sm mb-3">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php endif; ?>

            <div class="mb-3">
                <label class="block mb-1">Titre</label>
                <input type="text" name="titre"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-3">
                <label class="block mb-1">Auteur</label>
                <input type="text" name="auteur"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-3">
                <label class="block mb-2">Catégories</label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <?php foreach ($categories as $categorie): ?>
                        <label class="flex items-center gap-2">
                            <input
                                type="checkbox"
                                name="categories[]"
                                value="<?= $categorie['id'] ?>"
                            >
                            <span>
                                <?= htmlspecialchars($categorie['libelle']) ?>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="mb-3">
                <label class="block mb-1">ISBN</label>
                <input type="text" name="isbn"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-3">
                <label class="block mb-1">Année de publication</label>
                <input type="number" name="annee_publication"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-5">
                <label class="block mb-1">Nombre d'exemplaires</label>
                <input type="number" name="nomber_exemplaires"
                    class="w-full border rounded p-2">
            </div>

            <div class="flex flex-col-reverse sm:flex-row
                        justify-end gap-2">

                <button type="button" id="annuler"
                    class="bg-gray-300 px-4 py-2 rounded w-full sm:w-auto">
                    Annuler
                </button>

                <button type="submit" name="ajouter"
                    class="bg-blue-600 text-white px-4 py-2 rounded w-full sm:w-auto">
                    Ajouter
                </button>

            </div>

        </form>
    </div>
</div>

<!-- ================================================================= -->
 <!-- Popup modifier -->
<div id="popup-modifier" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-lg rounded-lg p-6">

        <h2 class="text-xl font-bold mb-4">Modifier un ouvrage</h2>

        <form method="POST">

            <input type="hidden" name="id" value="<?= htmlspecialchars($ouvrage['id']) ?>">

            <div class="mb-3">
                <label>Titre</label>
                <input type="text" name="titre"
                    value="<?= htmlspecialchars($ouvrage['titre']) ?>"
                    class="w-full border rounded p-2" >
            </div>

            <div class="mb-3">
                <label>Auteur</label>
                <input type="text" name="auteur"
                    value="<?= htmlspecialchars($ouvrage['auteur']) ?>"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-3">
                <label>ISBN</label>
                <input type="text" name="isbn"
                    value="<?= htmlspecialchars($ouvrage['isbn']) ?>"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-3">
                <label>Année de publication</label>
                <input type="number" name="annee_publication"
                    value="<?= htmlspecialchars($ouvrage['annee_publication']) ?>"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label>Nombre d'exemplaires</label>
                <input type="number" name="nomber_exemplaires"
                    value="<?= htmlspecialchars($ouvrage['nomber_exemplaires']) ?>"
                    class="w-full border rounded p-2" >
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" id="annuler-modifier"
                    class="bg-gray-200 px-4 py-2 rounded">
                    Annuler
                </button>

                <button type="submit" name="modifier"
                    class="bg-blue-600 text-white px-4 py-2 rounded">
                    Enregistrer
                </button>
            </div>

        </form>
    </div>
</div>

<!-- ================================================================= -->
 <!-- popup pour la confirmation du suppression -->
<div id="popup-supprimer"
     class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">

    <div class="w-full max-w-sm rounded-lg bg-white p-6">

        <h2 class="text-center mb-3 text-lg font-semibold text-gray-800">
            Confirmer la suppression
        </h2>

        <p class="text-center mb-6 text-sm text-gray-600">
            Voulez-vous vraiment supprimer cet ouvrage ?
            
        </p>
        <form method="POST" action="ouvrages.php">
            <input type="hidden" name="id" value="<?=htmlspecialchars($id) ?>">

        <div class="flex justify-center gap-30">

            <button type="button" id="annuler-suppression"
                    class="rounded-md border border-gray-300 px-4 py-2 text-sm">
                Annuler
            </button>

            <button type="submit" name="confirmer" id="confirmer-suppression"
                    class="rounded-md bg-red-600 px-4 py-2 text-sm text-white">
                Confirmer
            </button>

        </div>
        </form>
    </div>
</div>

</main>
<!-- ================================================================= -->
<!-- javascript -->
 <script>
    const btnajouter = document.getElementById('ajouter-ouvrage');
    const popup = document.getElementById('formul_ajouter');
    const btnannuler = document.getElementById('annuler');


    const success = document.getElementById('success');
    const success_supprime = document.getElementById('success_supprime');
    const error = document.getElementById('error');
    const success_modifier = document.getElementById('success_modifier');

    

    

    const btnmodifier = document.getElementById('btnModifier');
    const popup_modifier = document.getElementById('popup-modifier');
    const annuler_modifier = document.getElementById('annuler-modifier');

    const btnSupprime = document.getElementById('btnSupprime');
    const popup_supprimer = document.getElementById('popup-supprimer');
    const annuler_suppression = document.getElementById('annuler-suppression');
    const confirmer_suppression = document.getElementById('confirmer-suppression');


    // ===============================================
    <?php if ($error_ajout !== ''): ?>
    popup.classList.remove('hidden');
    <?php endif; ?>
    btnajouter.addEventListener('click', ()=> {
        popup.classList.remove('hidden');
    });
    btnannuler.addEventListener('click', ()=>{
        popup.classList.add('hidden');

    });
    // ====================================================
   
    if(window.location.search.includes('action=modifier')){
        popup_modifier.classList.remove('hidden')
    }
        
   
    annuler_modifier.addEventListener('click', ()=>{
        popup_modifier.classList.add('hidden');
        window.location.href = 'ouvrages.php';
    })

    if(success){
        setTimeout(() => {
            success.style.display = 'none';
            window.location.href = 'ouvrages.php';
        }, 1000);
    }

    if(success_supprime){
        setTimeout(() => {
            success_supprime.style.display = 'none';
            window.location.href = 'ouvrages.php'
        }, 1000);
    }
    
    if(error){
        setTimeout(() => {
            error.style.display = 'none';
            window.location.href = 'ouvrages.php'
        }, 1000);
    }

    if(success_modifier){
        setTimeout(() => {
            success_modifier.style.display = 'none';
            window.location.href = 'ouvrages.php'
        }, 1000);
    }

    


    // =====================================================
    if(window.location.search.includes('action=supprimer')){
        popup_supprimer.classList.remove('hidden');
    }

    annuler_suppression.addEventListener('click', ()=>{
        popup_supprimer.classList.add('hidden');
        window.location.href = 'ouvrages.php';

    });


    
 </script>





 <?php 
 require_once __DIR__ . '/../includes/footer.php';
 ?>