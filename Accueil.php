<?php
    include './connect.php';

    $result = $conn->query("SELECT COUNT(*) AS total FROM eleves");
    $row = $result->fetch(PDO::FETCH_ASSOC);
    $nombreEleves = $row['total'];

     // Récupérer le nombre d'enseignants
    $stmtEnseignants = $conn->query("SELECT COUNT(*) AS total FROM enseignants");
    $rowEnseignants = $stmtEnseignants->fetch(PDO::FETCH_ASSOC);
    $nombreEnseignants = $rowEnseignants['total'];

     // Récupérer le nombre de salles
    $stmtSalles = $conn->query("SELECT COUNT(*) AS total FROM salle");
    $rowSalles = $stmtSalles->fetch(PDO::FETCH_ASSOC);
    $nombreSalles = $rowSalles['total'];

     // Récupérer le nombre d'utilisateurs
    $stmtuser = $conn->query("SELECT COUNT(*) AS total FROM utilisateurs");
    $rowuser = $stmtuser->fetch(PDO::FETCH_ASSOC);
    $nombreuser = $rowuser['total'];


    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <style> 
#loader{
    display: none; /* Cache le préloader par défaut */
    background: #ffffff url('./loader.gif') no-repeat scroll center center;
    height: 100%;
    left: 0;
    overflow: visible;
    position: fixed;
    top: 0;
    color: blue;
    width: 100%;
    z-index: 2;

}
    </style>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
    // Affiche le préloader
    document.getElementById('loader').style.display = 'block';

    // Simule une opération asynchrone (comme un chargement de données)
    setTimeout(function() {
        // Cache le préloader après le chargement
        document.getElementById('loader').style.display = 'none';
    }, 1000); // Remplacez par votre logique de chargement
});
</script>
    <title>Accueil</title>
</head>
 <div class="background"> 
<div id="loader"></div>
    <div class="overlay">

        <body>


            <?php include("navbar.php"); ?>

            <?php include("sidebar.php"); ?>
                <!-- *contenue sidebar* -->
                <div class="col-sm-9">
                    <div class="row my-3">
                        <div class="col-sm-3">
                        <div class="card" style="height: 70%; width: 100%;">
                                <a href="./liste_eleve.php" class="text-whitet style=" text-decoration: none;>
                                    <div class="card-bady">
                                        <div class="text-conterpy-3 text-center">
                                            <i class="fas fa-users fa-4x"></i>
                                        </div>
                                    </div><br>
                                        <li class="d-flex justify-content-between align-item-center" style="border: none;">
                                            <b style="margin-left: 40%;">Elèves</b>
                                            <span class="badge rounded-pill " style="background-color:  rgb(73, 67, 67);margin-left:0;"><?php echo $nombreEleves; ?></span>
                                        </li><br>
                                </a>
                                </p>
                            </div><br><br>

                        </div>

                        <div class="col-sm-3">
                            <div class="card" style="height: 70%; width: 100%;">
                                <a href="./all_user.php" class="text-whitet style=" text-decoration: none;>
                                    <div class="card-bady">
                                        <div class="text-conterpy-3 text-center">
                                            <i class="fa fa-user fa-4x"></i>
                                        </div>
                                    </div><br>
                                        <li class="d-flex justify-content-between align-item-center" style="border: none;">
                                            <b style="margin-left: 33%;">Personnels</b>
                                            <span class="badge rounded-pill" style="background-color:  rgb(73, 67, 67);"><?php echo $nombreuser; ?></span>
                                        </li><br>
                                </a>
                                </p>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="card" style="height: 70%; width: 100%;">
                                <a href="./all_salle.php" class="text-whitet style=" text-decoration: none;>
                                    <div class="card-bady">
                                        <div class="text-conterpy-3 text-center">
                                        <i class="fa fa-home fa-4x"></i>
                                        </div>
                                    </div><br>
                                        <li class="d-flex justify-content-between align-item-center" style="border: none;">
                                        <b style="margin-left: 40%;">Salles</b>
                                            <span class="badge rounded-pill " style="background-color: rgb(73, 67, 67);"><?php echo $nombreSalles; ?></span>
                                        </li><br>
                                </a>
                                </p>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="card" style="height: 70%; width: 100%;">
                                <a href="./all_teachers.php" class="text-whitet style=" text-decoration: none;>
                                    <div class="card-bady  card"  >
                                        <div class="text-conterpy-3 text-center">
                                            <i class="fas fa-user fa-4x"></i>
                                        </div>
                                </div><br>
                                        <li class="d-flex justify-content-between a" >
                                            <b style="margin-left: 40%;">Maîtres</b>
                                            <span class="badge rounded-pill " style="background-color: rgb(73, 67, 67);margin-left 0;"><?php echo $nombreEnseignants; ?></span>

                                        </li><br>
                                </a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
</div>
</div>
</body>

</html>
