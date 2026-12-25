<?php
 session_start();

 if(!isset($_SESSION['username'])){
    header('Location: login.php');
    exit;
 }

 $prets =[];   
 //connixion avec la base de donees
 require_once __DIR__ . '/../config/database.php';
//  ==============================================================
// traitmenet de retour
if(isset($_POST['retourner']) || isset($_POST['valider_retour'])){
    $pret_id = $_POST['pret_id'];
    $sql = 'UPDATE prets SET date_reteur_realle = CURRENT_DATE WHERE id = :id AND date_reteur_realle IS NULL';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id'=>$pret_id

    ]);

     if ($stmt->rowCount() > 0) {
        $_SESSION['message'] = "retour effectue avec succes.";
    } else {
        $_SESSION['message'] = "ce pret est deje retourne ou n'existe pas.";
    }

    header('Location: prets.php');
    exit;
}
// traitement POST création et retour
if(isset($_POST['creer_pret'])){
    $id_adherents = $_POST['id_adherents'];
    $id_ouvrages = $_POST['id_ouvrages'];
    $date_reteur_prevue = $_POST['date_reteur_prevue'];

    $sql = 'INSERT INTO prets ( date_sortie, date_reteur_prevue, id_adherents, id_ouvrages)
           VALUES (CURRENT_DATE, :date_reteur_prevue, :id_adherents, :id_ouvrages)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':date_reteur_prevue'=> $date_reteur_prevue,
        ':id_adherents'=> $id_adherents,
        ':id_ouvrages'=> $id_ouvrages

    ]);
    header('Location: prets.php');
    exit;      
}

// ================================================================
// recuperer les adherents
$sqlAdherents = "SELECT id, nom, prenom
                 FROM adherents
                 ORDER BY nom";

$stmtAdherents = $pdo->query($sqlAdherents);

$adherents = $stmtAdherents->fetchAll(PDO::FETCH_ASSOC);
// =================================================================
// recuperer les liver 
$sqlOuvrages = "SELECT id, titre
                FROM ouvrages
                ORDER BY titre";

$stmtOuvrages = $pdo->query($sqlOuvrages);
$ouvrages = $stmtOuvrages->fetchAll(PDO::FETCH_ASSOC);
// =================================================================
// recuperer les ouvrages

//  ===============================================================
// recuperer les prets en cours
   $sql = 'SELECT p.id, a.nom, a.prenom, o.titre, p.date_sortie, p.date_reteur_prevue, p.date_reteur_realle
          FROM prets p 
          INNER JOIN adherents a ON p.id_adherents = a.id
          INNER JOIN ouvrages o ON p.id_ouvrages = o.id';
  $stmt = $pdo->query($sql);
$prets = $stmt->fetchAll(PDO::FETCH_ASSOC);
//   print_r($prets);




require_once __DIR__ . '/../includes/header.php';

?>

    
<main class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

<div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Gérer des prêts
        </h1>
    </div>

<!-- =========================================================== -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

    <!-- nouvelle emprunt -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <div class="bg-blue-100 px-5 py-3 flex items-center gap-3">
            <h2 class="text-lg font-bold text-gray-800">
                Nouvelle emprunt
            </h2>
        </div>

        <form method="POST" action="prets.php" class="p-4 space-y-3">

            <!-- adherent -->
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-1">
                    Adhérent <span class="text-red-500">*</span>
                </label>

                <select name="id_adherents" 
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <option value="">-- Sélectionner un adhérent --</option>

                    <?php foreach ($adherents as $adherent): ?>
                        <option value="<?= $adherent['id'] ?>">
                            <?= htmlspecialchars($adherent['nom'] . ' ' . $adherent['prenom']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <!-- liver -->
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-1">
                    Livre <span class="text-red-500">*</span>
                </label>

                <select name="id_ouvrages" 
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <option value="">-- Sélectionner un livre --</option>

                    <?php foreach ($ouvrages as $ouvrage): ?>
                        <option value="<?= $ouvrage['id'] ?>">
                            <?= htmlspecialchars($ouvrage['titre']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <!-- date retour -->
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-1">
                    Date de retour prévue <span class="text-red-500">*</span>
                </label>

                <input type="date"
                    name="date_reteur_prevue"
                    value="<?= date('Y-m-d', strtotime('+7 days')) ?>"
                    
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- btn -->
            <button type="submit" name="creer_pret"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm py-2.5 rounded-md transition flex items-center justify-center gap-2">
                Enregistrer l'emprunt

            </button>

        </form>
    </div>


    <!-- reteur d'un livre -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <div class="bg-green-100 px-5 py-3 flex items-center gap-3">
            <h2 class="text-lg font-bold text-gray-800">
                Retour d’un livre
            </h2>

        </div>

        <form method="POST" action="prets.php" class="p-4 space-y-3">

            <!-- code du pret -->
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-1">
                    Code du prêt <span class="text-red-500">*</span>
                </label>

                <input type="number"
                    name="pret_id"
                    placeholder="Saisir le numéro du prêt..."
                    min="1"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>

            <!-- btn -->
            <button type="submit" name="valider_retour"
                class="w-full bg-green-700 hover:bg-green-800 text-white font-semibold text-sm py-2.5 rounded-md transition flex items-center justify-center gap-2">
                Valider le retour

            </button>

            <?php if (isset($_SESSION['message'])): ?>

    <p class="bg-blue-100 text-blue-700 p-3 rounded-md text-sm">
        <?= htmlspecialchars($_SESSION['message']) ?>
    </p>

    <?php unset($_SESSION['message']); ?>

<?php endif; ?>

        </form>

    </div>

</div>


<!-- ================================================================ -->
    <div class="mb-6">
        <p class="text-blod font-semibold text-gray-500 mt-1">
            Liste des ouvrages actuellement empruntés
        </p>
    </div>

    <div class="w-full overflow-x-auto rounded-lg shadow bg-white">

        <table class="w-full min-w-[900px] text-sm text-left">

            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-4">ID</th>
                    <th class="px-4 py-4">Adhérent</th>
                    <th class="px-4 py-4">Ouvrage</th>
                    <th class="px-4 py-4">Date sortie</th>
                    <th class="px-4 py-4">Retour prévu</th>
                    <th class="px-4 py-4">Statut</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">

                <?php foreach ($prets as $pret): ?>

                    <tr class="hover:bg-gray-50">

                        <td class="px-4 py-4">
                            <?= htmlspecialchars($pret['id']) ?>
                        </td>

                        <td class="px-4 py-4">
                            <?= htmlspecialchars($pret['nom'] . ' ' . $pret['prenom']) ?>
                        </td>

                        <td class="px-4 py-4">
                            <?= htmlspecialchars($pret['titre']) ?>
                        </td>

                        <td class="px-4 py-4">
                            <?= htmlspecialchars($pret['date_sortie']) ?>
                        </td>

                        <td class="px-4 py-4">
                            <?= htmlspecialchars($pret['date_reteur_prevue']) ?>
                        </td>

                        <td class="px-4 py-4">
                            <?php if($pret['date_reteur_realle'] === null): ?>
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                En cours
                            </span>
                            <?php else: ?>
                                <span class="bg-red-500 text-white px-3 py-1 rounded-full text-xs">
                                Retourne
                            </span>
                            <?php endif; ?>
                        </td>

                        
                    </tr>
                <?php endforeach; ?>
            </tbody>

        </table>

    </div>

</main>






 <?php 
 require_once __DIR__ . '/../includes/footer.php';
 ?>