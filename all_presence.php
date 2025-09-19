<?php
include './conn.php';

$pdo = Database2::connect(); 
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$listpres = array();

try {
    $sql = "SELECT * FROM presences";
    $q = $pdo->prepare($sql);
    
    if ($q->execute()) {
        $listpres = $q->fetchAll(PDO::FETCH_ASSOC); // Utiliser fetchAll pour récupérer toutes les lignes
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
    <title>Liste de Présence</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="vendor/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/fontawesome/css/all.min.css" rel="stylesheet">
    <script src="vendor/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/fontawesome/js/all.min.js"></script>
    <link rel="stylesheet" href="joker.css">
    <script src="vendor/jquery-3.6.0.js"></script>
    <script src="vendor/jquery-ui-1.13.2/jquery-ui.js"></script>
    <link rel="stylesheet" href="vendor/DataTables/datatables.min.css">
    <link href="style2.css" rel="stylesheet" type="text/css">
    
    <script src="./sweetalert.js"></script> <!-- Incluez SweetAlert ici -->
    <script src="vendor/DataTables/datatables.min.js"></script>

    <script type="text/javascript">
        function supprimer(element) {
            const presenceId = $(element).attr('data-id'); // Récupérer l'ID de la présence à partir d'un attribut

            Swal.fire({
                title: 'Etes-vous sûr ?',
                text: "Cette action ne peut pas être annulée!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Oui, supprimer!',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'traitement_cour.php?delete_id_presence=' + presenceId; // Rediriger vers la page de suppression
                }
            });
            return false; // Empêche le lien de se suivre immédiatement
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
    <div class="background">
        <div class="overlay">
            <?php include 'navbar.php'; ?>
            <?php include 'sidebar.php'; ?>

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
                            <h3 class="text-center">Présences</h3>
                            <hr>
                        </div>
                    </div>
                    <div class="card-body cbody">
                        <div class="table-responsive">
                            <table id="liste_personnel" class="display table table-striped table-hover"> 
                                <thead>
                                    <tr>
                                        <th class="border text-center">#</th>
                                        <th class="border text-center">Élève</th>
                                        <th class="border text-center">Statut</th>
                                        <th class="border text-center">Date</th>
                                        <th class="border text-center">Matière</th>
                                        <th class="border text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($listpres as $liste): ?>
                                        <tr class="bg-light">
                                            <td class="border text-center"><?php echo $liste['id_presence']; ?></td>
                                            <td class="border text-center"><?php echo $liste['eleve']; ?></td>
                                            <td class="border text-center">
                                                <?php if ($liste['status'] === 'present'): ?>
                                                    <i class="fas fa-check" style="color: green;"></i> Présent
                                                <?php elseif ($liste['status'] === 'absent'): ?>
                                                    <i class="fas fa-times" style="color: red;"></i> Absent
                                                <?php else: ?>
                                                    Statut inconnu
                                                <?php endif; ?>
                                            </td>
                                            <td class="border text-center"><?php echo $liste['date_pr']; ?></td>
                                            <td class="border text-center"><?php echo $liste['matiere']; ?></td>
                                            <td class="border text-center">
                                                <a onclick="return supprimer(this);" data-id="<?=$liste['id_presence'];?>" href="#">
                                                    <i class="fa-solid fa-trash-can text-danger trash mx-1"></i>
                                                </a>
                                            </td>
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