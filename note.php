<?php
include './conn.php';

$pdo = Database2::connect(); 
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$listnote = array();

try {
    $sql = "SELECT * FROM notes";
    $q = $pdo->prepare($sql);
    
    if ($q->execute()) {
        $listnote = $q;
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
    <title>Liste des notes</title>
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
        
        $(function() {
            $("#multi-filter-select").DataTable();
        });

        $(document).ready(function() {
            $('#liste_personnel').DataTable();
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
                            <h3 class="text-center">Liste des notes</h3>
                            <hr>
                        </div>
                    </div>
                    <div class="card-body cbody">
                        <div class="table-responsive">
                            <table id="liste_personnel"> 
                                <thead>
                                    <tr>
                                        <th class="border">#</th>
                                        <th class="border">Élève</th>
                                        <th class="border">Classe</th>
                                        <th class="border">Matiere</th>
                                        <th class="border">Note</th>
                                        <th class="border">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($listnote as $liste): ?>
                                        <tr class="bg-light">
                                            <td class="border"><?php echo $liste['note_id']; ?></td>
                                            <td class="border"><?php echo $liste['eleve']; ?></td>
                                            <td class="border"><?php echo $liste['niveau']; ?></td>
                                            <td class="border"><?php echo $liste['matiere']; ?></td>
                                            <td class="border"><?php echo $liste['valeur']; ?></td>
                                            <td class="border text-center">
                                                <a onclick="return supprimer(this);" href="delete_note.php?delete_note_id=<?=$liste['note_id'];?>">
                                                    <i class="fa-solid fa-trash-can text-danger trash mx-1"></i>
                                                </a>
                                                <a href="modif_note.php?update_note_id=<?php echo $liste['note_id']; ?>">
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