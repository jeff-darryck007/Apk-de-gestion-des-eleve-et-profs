<?php
include './conn.php';

$pdo = Database2::connect(); 
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$listcours = array();

try {
    $sql = "SELECT * FROM cours";
    $q = $pdo->prepare($sql);
    
    if ($q->execute()) {
        $listcours = $q->fetchAll(PDO::FETCH_ASSOC); // Récupérer toutes les lignes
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
    <title>Liste des Cours</title>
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
    
    <script src="vendor/DataTables/datatables.min.js"></script>

    <script type="text/javascript">
        function supprimer() {
            return confirm("Etes-vous sûr de vouloir supprimer ?");
        }

        $(document).ready(function() {
            $('#liste_personnel').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                scrollY: '400px',
                scrollCollapse: true,
                autoWidth: false,
                pageLength: 10
            });
        });
    </script>
</head>
<body>
    <div class="lelouch"> 
        <div class="overlay">
            <?php include 'navbar_ens.php'; ?>
            <?php include 'sidebar_ens.php'; ?>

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
                            <h3 class="text-center">Liste des Cours</h3>
                            <hr>
                        </div>
                    </div>
                    <div class="card-body cbody">
                        <div class="table-responsive">
                            <table id="liste_personnel" class="display"> 
                                <thead>
                                    <tr>
                                        <th class="border text-center">#</th>
                                        <th class="border text-center">Matière</th>
                                        <th class="border text-center">Heure de début</th>
                                        <th class="border text-center">Heure de fin</th>
                                        <th class="border text-center">Niveau</th>
                                        <th class="border text-center">Maître & Maîtresse</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($listcours as $liste): ?>
                                        <tr class="bg-light">
                                            <td class="border text-center"><?php echo $liste['id_cour']; ?></td>
                                            <td class="border text-center"><?php echo $liste['matiere']; ?></td>
                                            <td class="border text-center"><?php echo $liste['heure_debut']; ?></td>
                                            <td class="border text-center"><?php echo $liste['heure_fin']; ?></td>
                                            <td class="border text-center"><?php echo $liste['niveau']; ?></td>
                                            <td class="border text-center"><?php echo $liste['enseignant']; ?></td>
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