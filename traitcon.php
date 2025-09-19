<head>
    <!-- Autres balises head -->
    <script src="./sweetalert.js"></script>
</head>
<body>
    <?php
        // Démarre une nouvelle session ou reprend une session existante
        session_start();

        // Inclut le fichier de connexion à la base de données
        include './connect.php';

        // Vérifie si le formulaire de connexion a été soumis
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Récupère les valeurs du formulaire
            $username = $_POST['nom'];
            $password = $_POST['motdepasse'];
            $role = $_POST['rolle'];

            // Vérifie si le nom d'utilisateur existe
            $stmt = $conn->prepare("SELECT id_uti, nom, motdepasse, rolle FROM utilisateurs WHERE nom = :username");
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Vérifie si le mot de passe est correct
                if ($user['motdepasse'] == $password) {
                    // Vérifie si le rôle est correct
                    if ($user['rolle'] == $role) {
                        // Stocke les informations de l'utilisateur dans la session
                        $_SESSION["id_user"] = $user["id_uti"];
                        $_SESSION["login_user"] = $user["nom"];
                        $_SESSION["role_user"] = $user["rolle"];

                        // Affiche un message de succès et redirige
                        echo "<script>
                        Swal.fire({
                            title: 'Connexion réussie !',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = '";

                        // Redirige vers la page d'accueil en fonction du rôle de l'utilisateur
                        if ($user["rolle"] == "admin") {
                            echo "Accueil.php";
                        } elseif ($user["rolle"] == "maitre" || $user["rolle"] == "maitresse") {
                            echo "accueil_enseignant.php";
                        }

                        echo "';
                        });
                        </script>";
                        exit();
                    } else {
                        // Affiche un message d'erreur pour le rôle incorrect
                        echo "<script>
                        Swal.fire({
                            title: 'Rôle incorrect !',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = 'logout.php';
                        });
                        </script>";
                        exit();
                    }
                } else {
                    // Affiche un message d'erreur pour mot de passe incorrect
                    echo "<script>
                    Swal.fire({
                        title: 'Mot de passe incorrect !',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = 'logout.php';
                    });
                    </script>";
                    exit();
                }
            } else {
                // Affiche un message d'erreur pour nom d'utilisateur incorrect
                echo "<script>
                Swal.fire({
                    title: 'Nom d\'utilisateur incorrect !',
                    icon: 'error',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = 'logout.php';
                });
                </script>";
                exit();
            }
        }
    ?>
</body>