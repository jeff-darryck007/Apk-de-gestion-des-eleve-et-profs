<!DOCTYPE html>
<html lang="en">
<head>
    <title>Enregistrer un maître</title>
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
                                <h3 class="text-center">Enregistrer un maître</h3>
                                <hr>
                            </div>
                        </div><br>
                        <form action="./traitement_enseignant.php" method="POST">
                            <div class="cbody">     
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="nom" class="px-5 text-center" style="font-size: small;"><b>Nom</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input  required type="text" name="nom" class="form-control form-control-sm" placeholder="Nom">
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="prenom" class="px-5" style="font-size: small;"><b>Prénoms</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input required type="text" name="prenom" class="form-control form-control-sm" placeholder="Prénom">
                                            </div>
                                        </div><br>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="telephone" class="px-5" style="font-size: small;"><b>Téléphone</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input required type="number" class="form-control form-control-sm" name="telephone" placeholder="Numéro de téléphone">
                                            </div>
                                        </div><br>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 text-center">
                                        <button type="reset" class="btn btn-warning">Annuler</button>
                                        <button type="submit" class="btn btn-primary" name="envoyer">Enregistrer</button><br><br>
                                    </div>
                                </div>
                            </div>               
                        </form>
                    </div>             
                </div>            
            </div>   
        </div>
    </div>
</body>
</html>