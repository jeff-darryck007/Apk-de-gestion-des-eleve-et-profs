<!DOCTYPE html>
<html lang="en">
<head>
    <title>Ajouter des salles</title>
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
                                <h3 class="text-center">Enregistrer une salle</h3>
                                <hr>
                            </div>
                        </div><br>
                        <div class="cbody">     
                            <div class="row">
                                <div class="col-sm-6">
                                    <form action="./traitement_salle.php" method="POST">
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="niveau" class="px-5 text-center" style="font-size: small;"><b>Niveau</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input required type="text" name="niveau" class="form-control form-control-sm">
                                            </div>
                                        </div><br>
                                        <div class="row">
                                            <div class="col-sm-12 text-center text-black">
                                                <button type="reset" class="btn btn-warning" id="y">Annuler</button>
                                                <button type="submit" name="Envoyer" class="btn btn-primary">Enregistrer</button><br><br>
                                            </div>
                                        </div>
                                    </form>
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