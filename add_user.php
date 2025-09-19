<?php
        include './connect.php';

        //traitement utilisateur
    if(isset($_POST['envoyer'])){
        $nom = $_POST['nom'];
        $motdepasse = $_POST['motdepasse'];
        $role = $_POST['rolle'];

        $sql = $conn->query("INSERT INTO  utilisateurs ( id_uti ,  nom ,  motdepasse ,  rolle ) 
        VALUES (NULL,'$nom','$motdepasse','$role')");

        if($sql){
            echo "Insertion reussi";
            header("Location: add_user.php");
        }else{
            echo "Echec insertion";
        }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Enregistrer un utilisateur</title>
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
                                <h3 class="text-center">Enregistrer un utilisateur</h3>
                                <hr>
                            </div>
                        </div><br>
                        <form action="" method="POST">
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
                                                <label for="motdepasse" class="px-5" style="font-size: small;"><b>Motdepasse</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input required type="password" name="motdepasse" class="form-control form-control-sm" placeholder="Mot de passe">
                                            </div>
                                        </div><br>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="role" class="px-5" style="font-size: small;"><b>Role</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                            <select id="role" name="rolle" required>
                                                    <option value="">-- Choisissez un rôle --</option>
                                                    <option value="admin">Administrateur</option>
                                                    <option value="maître">Maître</option>
                                                    <option value="maîtresse">Maîtresse</option>
                                            </select>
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