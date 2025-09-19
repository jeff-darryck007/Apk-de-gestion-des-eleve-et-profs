<!DOCTYPE html>
<html lang="en">

<head>
    <title>Login</title>
    <link rel="shortcut icon" type="image/x-icon" href="./logo.jpg">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-Slide=1">
    <link href="vendor/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/fontawesome/css/all.min.css" rel="stylesheet">
    <script src="vendor/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/fontawesome/js/all.min.js"></script>
    <script src="vendor/jquery-3.6.0.js"></script>
    <script src="vendor/jquery-ui-1.13.2/jquery-ui.js"></script>
    <link href="style.css" rel="stylesheet" type="text/css">

    <style>
    .login-container {
    position: absolute;
    top: 50%;
    border-style:hidden;
    left: 48%;
    transform: translate(-50%, -50%);
    z-index: 1;;
    background: #fff;
    padding: 20px;
    box-shadow: 0 0 10px rgba(2, 0, 5, 0.5);
    width: 350px;
    height: 560px;
}
.form-group {
    margin-bottom: 15px;
    border:none
}
#y{
    background-repeat: no-repeat;
    background-position: cover;
    background-size: cover;
}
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
</head>
<body background="./id.avif" id="y">
    <div id="loader"></div>
    <div class="login-container">
        <h5 class="text-center">Se connecter</h5>
        <div class="text-center mt-3">
            <img class="w-50" src="./user-icn.png" alt="">     
        </div><br>
        <form action="traitcon.php" method="POST" >
            <div class="form-group">
                <label for="nom">Nom:</label>
                <input type="text" class="form-control"   name="nom"   placeholder="entrer votre nom......." >
            </div><br>
            <div class="form-group">
                <label for="nom">Mot de passe:</label>
                <input type="password" class="form-control"   name="motdepasse"   placeholder="entrer votre mot de passe......."  >
            </div>
            <div class="form-group">
            <label for="role">Rôle:</label>
            <select id="role" name="rolle" required>
                <option value="">-- Choisissez un rôle --</option>
                <option value="admin">Administrateur</option>
                <option value="maitre">Maître</option>
                <option value="maitresse">Maîtresse</option>
            </select>
            </div><br>
            <div class="text-center">
                <button type="submit"  class="btn btn-outline-primary w-100" name="Connexion" >Connexion</button> 
            </div>
            <div class="text-center mt-2">
            <marquee behavior=""
                direction="right"
                scroll amount="10">
            <h6 style="font-size:small;color: black;">Ouvrez les portes de la connaissance📕</h6>
            </marquee>
        </div>
        </form>
    </div>
</body>
</html> 