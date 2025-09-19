<link rel="shortcut icon" type="image/x-icon" href="./images9.png">
    <meta charset="utf-8">
    <script src="vendor/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/fontawesome/js/all.min.js"></script>
    <script src="vendor/jquery-ui-1.13.2/jquery-ui.js"></script>
    <link rel="stylesheet" href="joker.css">
    <link href="style2.css" rel="stylesheet" type="text/css">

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
            // Set effect from select menu value
            $("#button").click(function() {
                $(".test").toggle(500);
                $("#side_bar").toggleClass("col-sm-2 col-sm-1", 900);
                $("#top_user").toggle(500);
            });


            // $("#xmark").click(function() {
            //     $(".c").hide();
            // });
            // $("#liste_personnel").dataTable();
        });
        $(function() {
            // $("#chevron").on("click", function() {
            //     $(".cbody").toggle("blind");
            // });
        });
        $(function() {
            $("#xmark").on("click", function() {
                $(".card").hide();
            });
        });
    </script>


<div class="row">
    <div class="col-sm-2" id="side_bar" style="background-color: white">
        <div class="toggle" style="height:900px;">
            <div style="text-align: center;"><img src="./logo.jpg" alt="" class="responsive-image" class="img-circle profile_img" width="60%" class="responsive-image " style="margin-top: 10%; border-radius: 20%;">
            </div>
            <div id="accordion" style="color: black;">
                <h6> &nbsp; &nbsp;  
                    <i class="fa fa-users" style="color: blue;"></i> &nbsp; <span class="test">Elèves</span>
                    <i class="fa-solid fa-chevron-right float-end test" style="color: blue;" style="color: blue;"></i>
                </h6 style="font-size:small;">
                <div>

                    <ul type="none">
                        <h6 style="font-size:small;">
                            <li><a href="add_eleve.php" class=" text-white" style="text-decoration: none;">
                                    <div style="color: black;">
                                        <i class="fa-solid fa-plus" style="color: blue; "></i> &nbsp;
                                        Enregistrer
                                    </div>
                                </a>
                            </li>

                            <li> <a href="liste_eleve.php" class="text-white" style="text-decoration: none;">
                                    <div style="color: black;">
                                        <i class="fa-solid fa-plus" style="color: blue; "></i> &nbsp;
                                        liste des élèves
                                    </div>
                                </a>
                            </li>
                        </h6 style="font-size:small;">
                    </ul>
                </div><br><br> 
                <h6>
                    &nbsp; &nbsp;  
                    <i class="fa-solid fa-user" style="color: blue;"></i> &nbsp; <span class="test">Maîtres</span>
                    <i class="fa-solid fa-chevron-right float-end test" style="color: blue;"></i>
                </h6 style="font-size:small;">
                <div>
                    <ul type="none">
                    <h6 style="font-size:small;"> 
                            <li><a href="Add_teacher.php" class="text-white" style="text-decoration: none;">
                                    <div style="color: black;">
                                        <i class="fa-solid fa-plus" style="color: blue; "></i> &nbsp;
                                    Enregistrer
                                    </div>
                                </a>
                            </li>
                        </h6>
                        <h6 style="font-size:small;">
                            <li><a href="all_teachers.php" class="text-white" style="text-decoration: none;">
                                    <div style="color: black;">
                                        <i class="fa-solid fa-plus" style="color: blue; "></i> &nbsp;
                                        Liste des maîtres
                                    </div>
                                </a>
                            </li>
                            <li><a href="liste_presence.php" class="text-white" style="text-decoration: none;">
                                    <div style="color: black;">
                                        <i class="fa-solid fa-plus" style="color: blue; "></i> &nbsp;
                                        Presences des maîtres
                                    </div>
                                </a>
                            </li>
                        </h6>

                    </ul>
                </div><br><br> 
                <h6>
                    &nbsp; &nbsp;
                    <i class="fas fa-chalkboard-teacher" style="color: blue;"> </i> &nbsp;&nbsp;<span class="test">Cours</span>
                    <i class="fa-solid fa-chevron-right float-end test" style="color: blue;"></i>
                </h6 style="font-size:small;">
                <div>
                    <ul type="none">
                        <h6 style="font-size:small;">
                            <li><a href="add_cour.php" class="text-white" style="text-decoration: none;">
                                    <div style="color: black;"> <i class="fa-solid fa-plus" style="color: blue;"></i> &nbsp;
                                        Enregistrer</div>
                                </a>
                            </li>
                            <li><a href="all_cour.php" class="text-white" style="text-decoration: none;">
                                    <div style="color: black;"> <i class="fa-solid fa-plus" style="color: blue;"></i> &nbsp;
                                        Liste des cours</div>
                                </a>
                            </li>
                        </h6 style="font-size:small;">
                    </ul>
                </div><br><br> 
                <h6>
                     &nbsp; &nbsp;  
                    <i class="fa-solid fa-user" style="color: blue;"></i> &nbsp; </i><span class="test">Presences</span>
                    <i class="fa-solid fa-chevron-right float-end test" style="color: blue;"></i>
                    </h6>
                    <div>
                        <ul type="none">
                            <li style="font-size: small;"><a href="presence.php" class="text-white" style="text-decoration: none;">
                                    <div style="color: black;"> <i class="fa-solid fa-plus" style="color: blue;"></i> &nbsp;
                                        Enregistrer</div>
                                </a>
                            </li>
                            <li style="font-size: small;"><a href="all_presence.php" class="text-white" style="text-decoration: none;">
                                    <div style="color: black;"> <i class="fa-solid fa-plus" style="color: blue;"></i> &nbsp;
                                        Liste des presences</div>
                                </a>
                            </li>
                        </ul>
                    </div><br><br> 
                    <h6>
                        &nbsp; &nbsp;
                        <i class="fas fa-calculator" style="color: blue;"></i> &nbsp; <span class="test">Notes</span>
                        <i class="fa-solid fa-chevron-right float-end test" style="color: blue;"></i>
                    </h6 style="font-size:small;">
                    <div>
                        <ul type="none">
                            <li style="font-size: small;"><a href="./add_note.php" class="text-white" style="text-decoration: none;">
                                    <div style="color: black;"> <i class="fa-solid fa-plus" style="color: blue;"></i> &nbsp;
                                        Enregistrer</div>
                                </a>
                            </li>
                            <li style="font-size: small;"><a href="./all_note.php" class="text-white" style="text-decoration: none;">
                                    <div style="color: black;"> <i class="fa-solid fa-plus" style="color: blue;"></i> &nbsp;
                                        Liste des notes</div>
                                </a>
                            </li>
                        </ul>
                    </div> <br><br>
                    <h6>
                        &nbsp; &nbsp;
                        <i class="fas fa fa-file-alt" style="color: blue;"></i> &nbsp; <span class="test">Bulletins</span>
                        <i class="fa-solid fa-chevron-right float-end test" style="color: blue;"></i>
                    </h6 style="font-size:small;">
                    <div>
                        <ul type="none">
                            <li style="font-size: small;"><a href="./bulletin.php" class="text-white" style="text-decoration: none;">
                                    <div style="color: black;"> <i class="fa-solid fa-plus" style="color: blue;"></i> &nbsp;Generer un bulletin</div>
                                </a>
                            </li>
                        </ul>
                    </div><br><br>
                    <h6>
                        &nbsp; &nbsp;
                        <i class="fas fa fa-home-user" style="color: blue;"></i> &nbsp; <span class="test">Salles</span>
                        <i class="fa-solid fa-chevron-right float-end test" style="color: blue;"></i>
                    </h6 style="font-size:small;">
                    <div>
                        <ul type="none">
                            <li style="font-size: small;"><a href="./add_salle.php" class="text-white" style="text-decoration: none;">
                                    <div style="color: black;"> <i class="fa-solid fa-plus" style="color: blue;"></i> &nbsp;
                                        Enregristrer</div>
                                </a>
                            </li>
                            <li style="font-size: small;"><a href="./all_salle.php" class="text-white" style="text-decoration: none;">
                                    <div style="color: black;"> <i class="fa-solid fa-plus" style="color: blue;"></i> &nbsp;
                                        Liste des salles</div>
                                </a>
                            </li>
                        </ul>
                    </div><br><br>
                    <h6>
                        &nbsp; &nbsp;
                        <i class="fas fa-user" style="color: blue;"></i> &nbsp; <span class="test">Utilisateurs</span>
                        <i class="fa-solid fa-chevron-right float-end test" style="color: blue;"></i>
                    </h6 style="font-size:small;">
                    <div>
                        <ul type="none">
                            <li style="font-size: small;"><a href="./add_user.php" class="text-white" style="text-decoration: none;">
                                    <div style="color: black;"> <i class="fa-solid fa-plus" style="color: blue;"></i> &nbsp;
                                        Enregristrer</div>
                                </a>
                            </li>
                            <li style="font-size: small;"><a href="./all_user.php" class="text-white" style="text-decoration: none;">
                                    <div style="color: black;"> <i class="fa-solid fa-plus" style="color: blue;"></i> &nbsp;
                                        Liste des utilisateurs</div>
                                </a>
                            </li>
                        </ul>
                    </div>
            </div>
        </div>
    </div>

    <!-- fin sidebar -->