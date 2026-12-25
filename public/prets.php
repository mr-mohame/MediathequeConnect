<?php
 session_start();

 if(!isset($_SESSION['username'])){
    header('Location: login.php');
    exit;
 }

 $prets =[];   
 //connixion avec la base de donees
 require_once __DIR__ . '/../config/database.php';

   $sql = 'SELECT p.id, a.nom, a.prenom, o.titre, p.date_sortie, p.date_reteur_prevue
          FROM prets p 
          INNER JOIN adherents a ON p.id_adherents = a.id
          INNER JOIN ouvrages o ON p.id_ouvrages = o.id
          WHERE p.date_reteur_realle IS NULL';
  $stmt = $pdo->query($sql);
$prets = $stmt->fetchAll(PDO::FETCH_ASSOC);
//   print_r($prets);




require_once __DIR__ . '/../includes/header.php';

?>

<main >
    
<main class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Prêts en cours
        </h1>
        <p class="text-sm text-gray-500 mt-1">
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
                    <th class="p-3">Actions</th>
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
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                En cours
                            </span>
                        </td>

                        <td class="px-4 py-4">

                            <form method="POST" action="prets.php"
                                  onsubmit="return confirm('Confirmer le retour de cet ouvrage ?')">

                                <input type="hidden" name="pret_id"
                                       value="<?= htmlspecialchars($pret['id']) ?>">

                                <button type="submit" name="retourner"
                                        class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-md text-xs">
                                    Retourner
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($prets)): ?>
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                            Aucun prêt en cours.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>


</main>






 <?php 
 require_once __DIR__ . '/../includes/footer.php';
 ?>