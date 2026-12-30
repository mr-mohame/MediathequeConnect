<?php
session_start();

if(!isset($_SESSION['username'])){
    header('Location: login.php');
    exit;
}

// connixuion avec database
require_once __DIR__ .'/../config/database.php';
$success = '';
$success_supprime = '';
// pour stock 
$error_ajout='';
$error=''; 

$adherent = null;
$adherents = [];

// recuperer les action d'id ajouter
$action = $_GET['action'] ?? 'afficher';
$id = $_GET['id'] ?? NULL;

// msg success
if (($_GET['success'] ?? '') === 'ajout') {
    $success = 'Adherent ajouté avec succès.';
}else if (($_GET['success'] ?? '') === 'modifier') {
    $success_supprime = 'Adherent modifier avec succes.';
}

if (($_GET['success_supprime'] ?? '') === 'confirmer') {
    $success_supprime = 'Adhérent supprimé avec succès.';
}

if (($_GET['erreur'] ?? '') === 'adherent_utilise') {
    $error = 'impossible de supprimer cet adherent';
} elseif (($_GET['erreur'] ?? '') === 'suppression') {
    $error = 'identifiant invalide.';
}

// ====================================================
// traitmenet Post (ajouter adherents)

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['ajouter'])){
  
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $date_inscription = trim($_POST['date_inscription'] ?? '');
    $statut = trim($_POST['statut'] ?? '');

    if($nom === '' || $prenom==='' || $email===''||
       $telephone === '' || $statut === ''){

        $error_ajout = 'remplire tous les champs';

    }else if(!filter_var($email, FILTER_VALIDATE_EMAIL)){

        $error_ajout = 'adresse email invalide.';

    }else{

        // ajouter un adherent dans le tableau d'adherents
        $sql = 'INSERT INTO adherents
        (nom, prenom, email, telephone, date_inscription, statut)
        VALUES
        (:nom, :prenom, :email, :telephone, :date_inscription, :statut)';

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'telephone' => $telephone,
            ':date_inscription' => $date_inscription !== '' ? $date_inscription : null,
            'statut' => $statut

        ]);

        header('Location: /adherents.php?success=ajout');
        exit;

    }
}
 // ================================================================
    // traitment de post modifier adherent

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifier'])){

    $id = $_POST['id'] ?? '';
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $date_inscription = trim($_POST['date_inscription'] ?? '');
    $statut = trim($_POST['statut'] ?? '');

    if($id === '' || $nom === '' || $prenom === '' ||
       $email === '' || $telephone === '' || $statut === ''){

        $error = "Remplir les champ";
           
        }else if(filter_var($id, FILTER_VALIDATE_INT) === false || 
                 filter_var($email, FILTER_VALIDATE_EMAIL) === false){

                    $error = "valeurs invalides:";
        }else{

            $sql = 'UPDATE adherents SET 
                   nom = :nom, prenom = :prenom, 
                   email = :email, telephone = :telephone, 
                   date_inscription = :date_inscription, 
                   statut = :statut WHERE id = :id';

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'telephone' => $telephone,
                'date_inscription' => $date_inscription !== '' ? $date_inscription : null,
                'statut' => $statut,
                'id'=> $id

            ]); 
            header('Location: /adherents.php?success=modifier');
            exit;    
        }

}

// ==============================================================
 // traitment de post supprime adherent

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmer'])) {

    $id = $_POST['id'] ?? '';

    if (filter_var($id, FILTER_VALIDATE_INT) === false) {

        header('Location: /adherents.php?erreur=suppression');
        exit;

    } else {

        // verifier si ladherent possede des prets
        $sql = 'SELECT COUNT(*) FROM prets WHERE id_adherents = :id';

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $nombre_prets = $stmt->fetchColumn();

        if ($nombre_prets > 0) {

            header('Location: /adherents.php?erreur=adherent_utilise');
            exit;

        } else {

            // spr ladhdrent
            $sql = 'DELETE FROM adherents WHERE id = :id';

            $stmt = $pdo->prepare($sql);
            $stmt->execute(['id' => $id]);

            header('Location: /adherents.php?success_supprime=confirmer');
            exit;
        }
    }
}

// ====================================================
// recuper les adherents a modifier et check cest lutilisateur click sur le btn modifier or no

if($action === 'modifier' && $id !== null){

    $sql = 'SELECT * FROM adherents WHERE id = :id';

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id'=>$id
    ]);

    $adherent = $stmt->fetch(PDO::FETCH_ASSOC);
}

// ================================================================
//  recherche et recuperation des adherents
    
$search = trim($_GET['search'] ?? '');

if($search === ''){

    $sql = 'SELECT * FROM adherents ORDER BY id';

    $stmt = $pdo->query($sql);

}else{

    $sql = "SELECT * FROM adherents 
            WHERE nom ILIKE :search 
            OR prenom ILIKE :search 
            OR email ILIKE :search 
            OR telephone ILIKE :search 
            ORDER BY id ASC";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'search' => '%' . $search . "%"
    ]);
}
// recuper les adherent trouve

$adherents = $stmt->fetchAll(PDO::FETCH_ASSOC);

// verifier cest aucun adherent 
if(count($adherents) === 0 && $search !== ''){
    $error = "aucun adherent trouve";
}

require_once __DIR__ . '/../includes/header.php';

?>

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

<!--  -->
<?php if ($error !== ''): ?>
    <p id="error" class="text-center mb-4 p-3 bg-red-100 text-red-700 rounded-lg">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

    <!-- btn ajouter  -->
       <div class="flex justify-between itemrs-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800 ">
        Catalogue des Adhérents
    </h1>
    <button type="button"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg" id="btnAjouter"> 
            Ajouter
 </button>
 </div>
 <!-- =================================================================== -->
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
    <!-- ========================================================= -->
     <!-- tableau -->
      <!-- ====== -->

      <!-- ======= -->
       <div class="w-full overflow-x-auto rounded-lg shadow bg-white">
        <table class="w-full min-w-[700px] text-sm text-left">

            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-4">ID</th>
                    <th class="px-4 py-4">Nom</th>
                    <th class="px-4 py-4">Prénom</th>
                    <th class="px-4 py-4">Email</th>
                    <th class="px-4 py-4">Téléphone</th>
                    <th class="px-4 py-4">Date d'inscription</th>
                    <th class="p-3">Statut</th>
                    <th class="p-3">Action</th>
                    
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                <?php foreach($adherents as $unAdherent): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <?= $unAdherent['id'] ?? '' ?>
                        </td>

                        <td class="px-4 py-3">
                            <?= htmlspecialchars($unAdherent['nom'] ?? '') ?>
                        </td>


                        <td class="px-4 py-3">
                            <?= htmlspecialchars($unAdherent['prenom'] ?? '') ?>
                        </td>


                        <td class="px-4 py-3">
                            <?= htmlspecialchars($unAdherent['email'] ?? '') ?>
                        </td>


                        <td class="px-4 py-3">
                            <?= $unAdherent['telephone'] ?? '' ?>
                        </td>


                        <td class="px-4 py-3">
                            <?= $unAdherent['date_inscription'] ?? '' ?>
                        </td>

                         <td class="px-4 py-3">
                            <?= $unAdherent['statut'] ?? '' ?>
                        </td>
                        

                        
                        <!--  -->
                        <td>
                            <a href="adherents.php?action=modifier&id=<?= $unAdherent['id'] ?>"
                            class="text-blue-500 px-3 py-1" id="btnModifier"> Modifier
                            </a>

                            <a href="adherents.php?action=supprimer&id=<?=$unAdherent['id']?>"
                            class="text-red-500 px-3 py-1" id="btnSupprime"> Supprimer
                            </a>
                        </td>
                    </tr>  
                <?php endforeach; ?>      
                        
                        
            </tbody>
        </table>
    </div>
    <!-- =================================================================== -->
     <!-- popup ajouter -->
      <div id="popup-ajouter"
     class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">

    <div class="bg-white rounded-lg p-6 w-full max-w-md">

        <h2 class="text-xl font-bold mb-4">
            Ajouter un adhérent
        </h2>

        <form method="POST" action="/adherents.php">

            <div class="mb-3">
                <label class="block mb-1">Nom</label>
                <input type="text" name="nom"
                       class="w-full border rounded-lg p-2"
                       required>
            </div>

            <div class="mb-3">
                <label class="block mb-1">Prénom</label>
                <input type="text" name="prenom"
                       class="w-full border rounded-lg p-2">
            </div>

            <div class="mb-3">
                <label class="block mb-1">Email</label>
                <input type="email" name="email"
                       class="w-full border rounded-lg p-2">
            </div>

            <div class="mb-3">
                <label class="block mb-1">Téléphone</label>
                <input type="text" name="telephone"
                       class="w-full border rounded-lg p-2">
            </div>
            <div class="mb-3">
    <label class="block mb-1">Date d'inscription</label>
    <input type="date" name="date_inscription"
           class="w-full border rounded-lg p-2">
</div>

            <div class="mb-3">
                <label class="block mb-1">Statut</label>
                <select name="statut"
                        class="w-full border rounded-lg p-2">
                    <option value="Actif">Actif</option>
                    <option value="Inactif">Inactif</option>
                </select>
            </div>

            <div class="flex justify-end gap-2 mt-5">
                <button type="button" id="btnFermer"
                        class="bg-gray-300 px-4 py-2 rounded-lg">
                    Annuler
                </button>

                <button type="submit" name="ajouter" id="btnajouter"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                    Ajouter
                </button>
            </div>

        </form>
    </div>
</div>
       </div>
       <!-- =========================================================== -->
        <!-- Popup modifier -->
<div id="popup-modifier" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-lg rounded-lg p-6">

        <h2 class="text-xl font-bold mb-4">Modifier un adherent</h2>

        <form method="POST">

            <input type="hidden" name="id" 
            value="<?= htmlspecialchars($adherent['id'] ?? '') ?>">

            <div class="mb-3">
                <label>Nom</label>
                <input type="text" name="nom"
                    value="<?= htmlspecialchars($adherent['nom'] ?? '') ?>"
                    class="w-full border rounded p-2" >
            </div>

            <div class="mb-3">
                <label>Prenom</label>
                <input type="text" name="prenom"
                    value="<?= htmlspecialchars($adherent['prenom'] ?? '') ?>"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="text" name="email"
                    value="<?= htmlspecialchars($adherent['email'] ?? '') ?>"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-3">
                <label>Telephone</label>
                <input type="text" name="telephone"
                    value="<?= htmlspecialchars($adherent['telephone'] ?? '') ?>"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label>Date d'inscription</label>
                <input type="date" name="date_inscription"
                    value="<?= htmlspecialchars($adherent['date_inscription'] ?? '') ?>"
                    class="w-full border rounded p-2" >
            </div>


            <div class="mb-4">
    <label class="block mb-1">Statut</label>

    <select name="statut" class="w-full border rounded p-2">

        <option value="Actif"
            <?= ($adherent['statut'] ?? '') === 'Actif' ? 'selected' : '' ?>>
            Actif
        </option>

        <option value="Inactif"
            <?= ($adherent['statut'] ?? '') === 'Inactif' ? 'selected' : '' ?>>
            Inactif
        </option>

    </select>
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
            Voulez-vous vraiment supprimer cet adherent ?
            
        </p>
        <form method="POST" action="/adherents.php">
            <input type="hidden" name="id" value="<?= htmlspecialchars((string)($id ?? '')) ?>">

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
    const popup = document.getElementById('popup-ajouter');
    const btnOuvrir = document.getElementById('btnAjouter');
    const btnannuler = document.getElementById('btnFermer');


    const success = document.getElementById('success');
    const success_supprime = document.getElementById('success_supprime');
    const error = document.getElementById('error');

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
    btnOuvrir.addEventListener('click', ()=> {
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
        window.location.href = '/adherents.php';
    })

    if(success){
        setTimeout(() => {
            success.style.display = 'none';
            window.location.href = '/adherents.php';
        }, 1000);
    }

    if(success_supprime){
        setTimeout(() => {
            success_supprime.style.display = 'none';
            window.location.href = '/adherents.php'
        }, 1000);
    }

    if(error){
        setTimeout(() => {
            error.style.display = 'none';
            window.location.href = '/adherents.php'
        }, 1000);
    }


    // =====================================================
    if(window.location.search.includes('action=supprimer')){
        popup_supprimer.classList.remove('hidden');
    }

    annuler_suppression.addEventListener('click', ()=>{
        popup_supprimer.classList.add('hidden');
        window.location.href = '/adherents.php';

    });


    
 </script>


<!-- appeler footer avec php -->
 <?php 
 require_once __DIR__ . '/../includes/footer.php';
 ?>
    
 