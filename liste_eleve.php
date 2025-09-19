<?php
include './conn.php';

$pdo = Database2::connect(); 
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$listeleve = array();

try {
    $sql = "SELECT * FROM eleves";
    $q = $pdo->prepare($sql);
    if ($q->execute()) {
        $listeleve = $q->fetchAll(PDO::FETCH_ASSOC); // Récupérer toutes les lignes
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
    <title>Liste des élèves</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <script src="./vend/jquery/jquery-3.7.1.min.js"></script>
    <script src="./vend/jquery/jquery-ui.js"></script>
    <link rel="stylesheet" href="./vend/datatables/library/dataTables/dataTables.dataTables.min.css">
    <script src="./vend/datatables/library/dataTables/dataTables.min.js"></script>
    
    <script src="./sweetalert.js"></script> <!-- Incluez SweetAlert ici -->
    
    <script type="text/javascript">
        function supprimer(element) {
            const userId = $(element).attr('data-id'); // Récupérer l'ID de l'élève à partir d'un attribut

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
                    window.location.href = 'traitement_eleve.php?delete_id_eleve=' + userId; // Rediriger vers la page de suppression
                }
            });
            return false; // Empêche le lien de se suivre immédiatement
        }

        function modifier(element) {
            const userId = $(element).attr('data-id'); // Récupérer l'ID de l'élève à partir d'un attribut

            Swal.fire({
                title: 'Modifier l\'élève',
                text: "Vous allez être redirigé vers la page de modification.",
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Oui, continuer!',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'modifier_eleve.php?update_id_eleve=' + userId; // Rediriger vers la page d'édition
                }
            });
            return false; // Empêche le lien de se suivre immédiatement
        }

        $(document).ready(function() {
            $("#multi-filter-select").DataTable({
                paging: true,           // Activer la pagination
                searching: true,        // Activer la recherche
                ordering: true,         // Activer le tri
                scrollY: '400px',      // Hauteur fixe pour le défilement
                scrollCollapse: true,   // Réduire la taille si le contenu est moins
                autoWidth: false,       // Ajuster automatiquement la largeur des colonnes
                pageLength: 10          // Nombre de lignes par page
            });
        });
    </script>

    <link href="vendor/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/fontawesome/css/all.min.css" rel="stylesheet">
    <script src="vendor/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/fontawesome/js/all.min.js"></script>
    <link rel="stylesheet" href="joker.css">
    <link href="style2.css" rel="stylesheet" type="text/css">

    <style>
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
        <div id="loader"></div>
        <div class="overlay">
            <?php include 'navbar.php'; ?>
            <?php include 'sidebar.php'; ?>
                                    
            <div class="col-sm-10 my-3 text-black"> 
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
                            <h3 class="text-center">Liste des élèves</h3>
                            <hr>
                        </div>
                    </div>
                    <div class="card-body cbody">
                        <div class="table-responsive">
                            <table id="multi-filter-select" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th class="border text-center">#</th>
                                        <th class="border text-center">Image</th>
                                        <th class="border text-center">Nom</th>
                                        <th class="border text-center">Prénom</th>
                                        <th class="border text-center">Sexe</th>
                                        <th class="border text-center">Date de Naissance</th>
                                        <th class="border text-center">Classe</th>
                                        <th class="border text-center">Nom Parent</th>
                                        <th class="border text-center">Numéro Parent</th>
                                        <th class="border text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($listeleve as $liste): ?>
                                        <tr class="bg-light">
                                            <td class="border"><?php echo $liste['id_eleve']; ?></td>
                                            <td class="text-center">
                                                <img src="./Projet/3d-illustration-human-avatar-profile_23-2150671142.avif" alt="photo" class="image-fluid" width="50px" height="50px">
                                            </td>
                                            <td class="border text-center"><?php echo $liste['nom']; ?></td>
                                            <td class="border text-center"><?php echo $liste['prenom']; ?></td>
                                            <td class="border text-center"><?php echo $liste['sexe']; ?></td>
                                            <td class="border text-center"><?php echo $liste['date_naissance']; ?></td>
                                            <td class="border text-center"><?php echo $liste['niveau']; ?></td>
                                            <td class="border text-center"><?php echo $liste['nom_parent']; ?></td>
                                            <td class="border text-center"><?php echo $liste['telephone_parent']; ?></td>
                                            <td class="border text-center">
                                                <a onclick="return supprimer(this);" data-id="<?=$liste['id_eleve'];?>" href="#">
                                                    <i class="fa-solid fa-trash-can text-danger trash"></i>
                                                </a>
                                                <a onclick="return modifier(this);" data-id="<?=$liste['id_eleve'];?>" href="#">
                                                    <i class="fa-solid fa-edit text-primary edit"></i>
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
