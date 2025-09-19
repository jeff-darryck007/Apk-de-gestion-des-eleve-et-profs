<?php
            include './conn.php';
            $pdo = Database2::connect(); 
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
            $listuser = array();
        
            if (isset($_GET['edit_id'])) {
                $id_uti = $_GET['edit_id'];
        
                $sql = "SELECT * FROM utilisateurs WHERE id_uti = $id_uti";
                $q = $pdo->prepare($sql);
                if ( $q->execute()) {
                    $listuser = $q->fetch(PDO::FETCH_ASSOC); // Récupère un tableau associatif
                }else{
                    echo "Une erreur est survenue lors de la selection";
                }
            }

        ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Modification</title>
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
                                <h3 class="text-center">Modifier une information</h3>
                                <hr>
                            </div>
                        </div><br>
                            <?php
                                    if (!empty($listuser)) {  
                                ?>
                        <form action="./delete_user.php" method="POST">
                            <div class="cbody">     
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="nom" class="px-5 text-center" style="font-size: small;"><b>Nom</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                            <input type="text" name="nom" class="form-control form-control-sm" value="<?php echo $listuser['nom']; ?>">
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="motdepasse" class="px-5" style="font-size: small;"><b>Motdepasse</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input required type="password" name="motdepasse" class="form-control form-control-sm" value="<?php echo $listuser['motdepasse']?>">
                                            </div>
                                        </div><br>
                                        <input type="text" name="id_uti" hidden value="<?php echo $listuser['id_uti']; ?>" required  >
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="role" class="px-5" style="font-size: small;"><b>Role</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                            <input type="text" name="rolle" class="form-control form-control-sm" value="<?php echo $listuser['rolle']; ?>">
                                            </div>
                                        </div><br>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 text-center">
                                        <button type="submit" class="btn btn-primary" name="modifier">Modifier</button><br><br>
                                    </div>
                                </div>
                            </div>               
                        </form>
                        <?php
                            } else {
                                    echo "Aucun eleve trouvée.";
                                }
                            ?>
                    </div>             
                </div>            
            </div>   
        </div>
    </div>
</body>
</html>