<?php 
    include './connect.php';
    //recuperation des eleves
    $nu = $conn->query('SELECT id_eleve, nom, prenom FROM eleves');
    $n = $nu->fetchAll();

   //recuperation des matiere
    $en = $conn->query('SELECT  id_cour, matiere FROM  cours');
    $all = $en->fetchAll();

    // Récupération des classes
$classe = $conn->query('SELECT id_salle, niveau FROM salle');
$niveau = $classe->fetchAll();

// Debugging
// var_dump($niveau); // Vérifie si les données sont récupérées

    if(isset($_POST['Envoyer'])){
        $no = $_POST['eleve'];
        $nv = $_POST['matiere'];
        $val = $_POST['valeur'];
        $niv = $_POST['niveau']; // Cela contient maintenant le nom de la salle



        $sql = $conn->query("INSERT INTO  notes ( note_id ,  eleve ,  matiere ,  valeur, niveau) 
    VALUES (NULL,'$no','$nv','$val','$niv')");

    if($sql){
            echo "Insertion reussi";
            header("Location: add_note.php");
        }else{
            echo "Echec Insertion";
        }
    }

   // pour l'edition
if (isset($_POST['modifier'])) {
    $eleve = $_POST['eleve'];
    $matiere = $_POST['matiere'];
    $valeur = $_POST['valeur'];
    $classe = $_POST['niveau'];
    $note_id = $_POST['note_id'];
    
    $sqli = $conn->query("UPDATE  notes  SET  eleve ='$eleve', matiere ='$matiere', valeur ='$valeur', niveau = '$classe'  WHERE note_id= $note_id");

    if ($sqli) {
        echo "Modification reussir";
        header("Location: all_note.php");
    }else{
        echo "Une erreur est survenue";


    }

}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>gestion notes</title>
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
                                <h3 class="text-center">Enregistrer les Notes</h3>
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
                                                    style="font-size: small;"><b>Valeur</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input required type="number" name="valeur" class="form-control form-control-sm"
                                                    placeholder="Entrer une note...................." min="0" max="20" step="0.1">
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="prenom" class="px-5"
                                                    style="font-size: small;"><b>Eleve</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                            <select id="id_eleve" name="eleve">
                                            <option value="">-- Choisissez l'eleve --</option>
                                                <?php foreach($n as $y){ ?>
                                                <option value="<?= htmlspecialchars($y['nom']) ?>">
                                                    <?= htmlspecialchars($y['nom']) ?> <?= htmlspecialchars($y['prenom']) ?></option>
                                                <?php } ?>
                                            </select>
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="prenom" class="px-5"
                                                    style="font-size: small;"><b>Classe</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                            <select id="id_salle" name="niveau">
                                            <option value="">-- Choisissez la classe --</option>
                                            <?php foreach($niveau as $o){ ?>
                                                <option value="<?= htmlspecialchars($o['niveau']) ?>"> <!-- Utiliser le nom de la salle ici -->
                                                    <?= htmlspecialchars($o['niveau']) ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                            </div>
                                        </div><br>
                                </div>
                                <div class="col-sm-6">
                                    <div class="row text-dark">
                                        <div class="col-sm-4">
                                            <label for="id_salle" class="px-5"
                                                style="font-size: small;"><b>Matiere</b></label>
                                        </div>
                                        <div class="col-sm-8">
                                        <select id="id_cour" name="matiere">
                                        <option value="">-- Choisissez la matiere --</option>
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
