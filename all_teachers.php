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
    <title>Liste des maîtres</title>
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
    <script src="./sweetalert.js"></script>
    <script src="vendor/DataTables/datatables.min.js"></script>

    <script type="text/javascript">
        function supprimer(element) {
            const userId = $(element).attr('data-id'); // Récupérer l'ID de l'utilisateur à partir d'un attribut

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
                    window.location.href = 'traitement_enseignant.php?delete_id_ens=' + userId; // Rediriger vers la page de suppression
                }
            });
            return false; // Empêche le lien de se suivre immédiatement
        }

        function modifier(element) {
            const userId = $(element).attr('data-id'); // Récupérer l'ID de l'utilisateur à partir d'un attribut

            Swal.fire({
                title: 'Modifier maitre',
                text: "Vous allez être redirigé vers la page de modification.",
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Oui, continuer!',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'modif_ens.php?update_id_ens=' + userId; // Rediriger vers la page d'édition
                }
            });
            return false; // Empêche le lien de se suivre immédiatement
        }

        $(document).ready(function() {
            $('#liste_personnel').DataTable(); // Initialiser DataTables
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
                            <h3 class="text-center">Liste des maîtres</h3>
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
                                        <th class="border text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($listens as $liste): ?>
                                        <tr class="bg-light">
                                            <td class="border text-center"><?php echo $liste['id_ens']; ?></td>
                                            <td class="border text-center"><?php echo $liste['nom']; ?></td>
                                            <td class="border text-center"><?php echo $liste['prenom']; ?></td>
                                            <td class="border text-center"><?php echo $liste['telephone']; ?></td>
                                            <td class="border text-center">
                                                <a onclick="return supprimer(this);" data-id="<?=$liste['id_ens'];?>" href="#">
                                                    <i class="fa-solid fa-trash-can text-danger trash mx-1"></i>
                                                </a>
                                                <a onclick="return modifier(this);" data-id="<?=$liste['id_ens'];?>" href="#">
                                                    <i class="fa-solid fa-edit text-primary edit mx-1"></i>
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