<?php
include './conn.php';

$pdo = Database2::connect(); 
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$listens = array();

try {
    $sql = "SELECT * FROM enseignants";
    $q = $pdo->prepare($sql);
    
    if ($q->execute()) {
        $listens = $q->fetchAll(PDO::FETCH_ASSOC); // Utilisez fetchAll pour récupérer toutes les lignes
    } else {
        echo "Une erreur est survenue";
    }
} catch (\Throwable $th) {
    die($th);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Maîtres</title>
    <link href="vendor/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/fontawesome/css/all.min.css" rel="stylesheet">
    <script src="vendor/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/fontawesome/js/all.min.js"></script>
    <link rel="stylesheet" href="joker.css">
    <script src="vendor/jquery-3.6.0.js"></script>
    <script src="vendor/jquery-ui-1.13.2/jquery-ui.js"></script>
    <link rel="stylesheet" href="vendor/DataTables/datatables.min.css">
    <link href="style2.css" rel="stylesheet" type="text/css">

    <!-- Incluez le script DataTable -->
    <script src="vendor/DataTables/datatables.min.js"></script>

    <script type="text/javascript">
        function supprimer() {
            return confirm("Etes vous sur de vouloir supprimer?");  
        }
        
        $(document).ready(function() {
            $('#liste_personnel').DataTable({
                paging: true,           // Activer la pagination
                searching: true,        // Activer la recherche
                ordering: true,         // Activer le tri
                scrollY: '400px',      // Hauteur fixée pour le défilement
                scrollCollapse: true,   // Réduire la taille si le contenu est moins
                autoWidth: false,       // Ajuster automatiquement la largeur des colonnes
                pageLength: 10          // Nombre de lignes par page
            });
        });
    </script>

    <style>
        /* Styles pour rendre la table responsive */
        .table-responsive {
            overflow-x: auto; /* Permet le défilement horizontal si nécessaire */
        }
        table.dataTable {
            width: 100%; /* Assurez-vous que le tableau s'étend sur toute la largeur */
        }
    </style>
</head>
<body>
<div class="lelouch">
    <div class="overlay">
        <?php include 'navbar_ens.php'; ?>
        <?php include './sidebar_ens.php'; ?>

        <div class="col-sm-9 my-3 text-black"> 
            <div class="card">
                <div class="card-header">
                    <div class="d-flex flex-row-reverse">
                        <span>
                            <button id="xmark" type="button" class="btn">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </span>
                        <button id="chevron" type="button" class="btn">
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                    </div>
                    <div class="row" style="color: blue;">
                        <h3 class="text-center">Liste des Maîtres</h3>
                        <hr>
                    </div>
                </div>
                <div class="card-body cbody">
                    <div class="table-responsive">
                        <table id="liste_personnel" class="display table table-striped table-hover"> 
                            <thead>
                                <tr>
                                    <th class="border text-center">#</th>
                                    <th class="border text-center">Nom</th>
                                    <th class="border text-center">Prénom</th>
                                    <th class="border text-center">Téléphone</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($listens as $liste): ?>
                                    <tr class="bg-light">
                                        <td class="border text-center"><?php echo $liste['id_ens']; ?></td>
                                        <td class="border text-center"><?php echo $liste['nom']; ?></td>
                                        <td class="border text-center"><?php echo $liste['prenom']; ?></td>
                                        <td class="border text-center"><?php echo $liste['telephone']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>