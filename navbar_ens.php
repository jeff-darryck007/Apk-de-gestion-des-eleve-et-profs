<?php
session_start(); // Assurez-vous que la session est démarrée

// Vérifiez si l'utilisateur est connecté
if (isset($_SESSION['login_user'])) {
    $username = htmlspecialchars($_SESSION['login_user']); // Sécuriser l'affichage
} else {
    $username = 'Invité'; // Valeur par défaut si non connecté
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Accueill enseignants</title>
    <link rel="shortcut icon" type="image/x-icon" href="./images9.png">
    <meta charset="utf-8">
    <script src="vendor/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/fontawesome/js/all.min.js"></script>
    <link rel="stylesheet" href="joker.css">
    <link href="style2.css" rel="stylesheet" type="text/css">

    <meta name="viewport" content="width=device-width, initial-Slide=1">
    <link href="vendor/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/fontawesome/css/all.min.css" rel="stylesheet">
    <script src="vendor/jquery-3.6.0.js"></script>
    <link rel="stylesheet" href="vendor/DataTables/datatables.min.css">
    <script src="vendor/DataTables/datatables.min.js"></script>
    <script src="./sweetalert.js"></script>



    <script>
        $(document).ready(function() {
            $('[data-toggle="popover"]').popover();
        });
        $(function() {
            $("#accordion").accordion({
                collapsible: true,
                active: true
            });
        });
        $(function() {
        //     // Set effect from select menu value
        //     $("#button").click(function() {
        //         $(".test").toggle(500);
        //         $("#side_bar").toggleClass("col-sm-2 col-sm-1", 900);
        //         $("#top_user").toggle(500);
        //     });


            // $("#xmark").click(function() {
            //     $(".c").hide();
            // });
            // $("#liste_personnel").dataTable();
        });
        $(function() {
            $("#chevron").on("click", function() {
                $(".cbody").toggle("blind");
            });
        });
        $(function() {
            $("#xmark").on("click", function() {
                $(".card").hide();
            });
        });
        $(function() {
            $(".fa-power-off").on("click", function(event) {
                event.preventDefault();
                Swal.fire({
                    title: 'Êtes-vous sûr ?',
                    text: "Vous allez être déconnecté.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Oui, déconnectez-moi !',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'logout.php';
                    }
                });
            });
        });
    </script>

</head>

<body>

<div class="container-fluid">
    <div class="row" style="background-color: blue; height: 50px; align-items: center;">
        <div class="col-sm-1 m-2" style="color: white;">
            <span id="top_user">
                <a href="accueil_enseignant.php"><i class="fa fa-home" style="height: 15px;color: #fff;"></i></a> Accueil
            </span>
        </div>

        <div class="col-sm-8 text-center" style="color: white; margin-left: 100px;">
            <span style="margin: 0;">Bienvenue, <?= $username; ?>!</span> <!-- Affichage du nom de l'utilisateur -->
        </div>

        <div class="col-sm-2 my-2" style="color: white; text-align: right;">
            <a href="logout.php" class="split">
                <i class="fa fa-power-off" data-toggle="popover" title="Log out" style="height: 18px; color: white;"></i>
            </a>
        </div>

        <div class="col-sm-1"></div>
    </div>
</div>

</body>

</html>