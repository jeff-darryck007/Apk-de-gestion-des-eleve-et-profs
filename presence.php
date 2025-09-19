<?php
    include './connect.php';
       //recuperation des eleves
    $nu = $conn->query('SELECT id_eleve, nom, prenom FROM eleves');
    $n = $nu->fetchAll();
    //recuperation des matiere
    $en = $conn->query('SELECT  id_cour, matiere FROM  cours');
    $all = $en->fetchAll();

    if(isset($_POST['Envoyer'])){
        $no = $_POST['eleve'];
        $ni = $_POST['date_pr'];
        $n = $_POST['status'];
        $nv = $_POST['matiere'];

        $sql = $conn->query("INSERT INTO  presences ( id_presence ,  eleve ,  date_pr ,  status ,  matiere) 
        VALUES (NULL,'$no','$ni','$n','$nv')");
        
        if($sql){ 
            echo "Insertion reussi";
            header("Location: presence.php");
    }else{
        echo "une erreur est survenue";
    }
}  

?>




<!DOCTYPE html>
<html lang="en">

<head>
    <title>Presence</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="vendor/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/fontawesome/css/all.min.css" rel="stylesheet">
    <script src="vendor/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/fontawesome/js/all.min.js"></script>
    <link rel="stylesheet" href="joker.css">
    <script src="vendor/jquery-3.6.0.js"></script>
    <script src="vendor/jquery-ui-1.13.2/jquery-ui.js"></script>
    <link href="style2.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="vendor/DataTables/datatables.min.css">
    <script src="vendor/DataTables/datatables.min.js"></script>
</head>

<body>
    <div class="background">
        <div class="overlay">
            <?php include 'navbar.php'; ?>
            <?php include 'sidebar.php'; ?>

            <div class="col-sm-9 my-3">
                <div class="container-fluid">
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
                                <h3 class="text-center">Enregistrer une présence</h3>
                                <hr>
                            </div>
                        </div><br>
                        <div class="cbody">
                            <div class="row">
                                <div class="col-sm-6">
                                    <form action="" method="POST">
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="nom" class="px-5 text-center"
                                                    style="font-size: small;"><b>Eleve</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                            <select id="id_eleve" name="eleve">
                                                <?php foreach($n as $y){ ?>
                                                <option value="<?= htmlspecialchars($y['nom']) ?>">
                                                    <?= htmlspecialchars($y['nom']) ?> <?= htmlspecialchars($y['prenom']) ?></option>
                                                <?php } ?>
                                            </select>
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="date" class="px-5"
                                                    style="font-size: small;"><b>Date</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input required type="date" name="date_pr"
                                                    class="form-control form-control-sm">
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="date_naissance" class="px-5"
                                                    style="font-size: small;"><b>Statut</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <select name="status" id="">
                                                    <option value="">-- Choisissez un statut --</option>
                                                    <option value="absent">Absent</option>
                                                    <option value="present">Present</option>
                                                </select>
                                            </div>
                                        </div><br>
                                </div>

                                <div class="col-sm-6">
                                    <div class="row text-dark">
                                        <div class="col-sm-4">
                                            <label for="nom" class="px-5"
                                                style="font-size: small;"><b>Matiere</b></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <select id="id_cour" name="matiere">
                                                <?php foreach($all as $yo){ ?>
                                                <option value="<?= htmlspecialchars($yo['matiere']) ?>">
                                                    <?= htmlspecialchars($yo['matiere']) ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div><br>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 text-center text-black">
                                    <button type="reset" class="btn btn-warning">Annuler</button>
                                    <button type="submit" name="Envoyer"
                                        class="btn btn-primary">Enregistrer</button><br><br>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</body>
</html>