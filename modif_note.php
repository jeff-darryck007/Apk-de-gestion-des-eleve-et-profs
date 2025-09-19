<?php
            include './conn.php';
            $pdo = Database2::connect(); 
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
            $listnote = array();
        
            if (isset($_GET['update_note_id'])) {
                $note_id = $_GET['update_note_id'];
        
                $sql = "SELECT * FROM notes WHERE note_id = $note_id";
                $q = $pdo->prepare($sql);
                if ( $q->execute()) {
                    $listnote = $q->fetch(PDO::FETCH_ASSOC); // Récupère un tableau associatif
                }else{
                    echo "Une erreur est survenue lors de la selection";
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
<!-- <div class="background"> -->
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
                                <h3 class="text-center">Modifier une note</h3>
                                <hr>
                            </div>
                        </div><br>
                        <div class="cbody">
                            <div class="row">
                                <div class="col-sm-6">
                                <?php
                                    if (!empty($listnote)) {  
                                ?>
                                    <form action="./add_note.php" method="POST">
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="nom" class="px-5 text-center"
                                                    style="font-size: small;"><b>Valeur</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input required type="number" name="valeur" value="<?php echo $listnote['valeur']; ?>" class="form-control form-control-sm">
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="prenom" class="px-5"
                                                    style="font-size: small;"><b>Eleve</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                            <input required type="text" name="eleve"  value="<?php echo $listnote['eleve']; ?>" class="form-control form-control-sm">
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="prenom" class="px-5"
                                                    style="font-size: small;"><b>Classe</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                            <input required type="text" name="niveau" value="<?php echo $listnote['niveau']; ?>" class="form-control form-control-sm">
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
                                        <input required type="text" name="matiere"  value="<?php echo $listnote['matiere']; ?>" class="form-control form-control-sm">
                                        </div>
                                    </div><br>
                                    <input type="text" name="note_id" hidden value="<?php echo $listnote['note_id']; ?>">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 text-center text-black">
                                    <button type="submit" name="modifier"
                                        class="btn btn-primary">Modifier</button><br><br>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                    } else {
                            echo "Aucune notes trouvée.";
                    }
                ?>
            </div>
        </div>
    </div>
    </div>
</body>
</html>