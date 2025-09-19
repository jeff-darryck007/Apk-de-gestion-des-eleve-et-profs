<?php
// Connexion à la base de données
$host = 'localhost';
$dbname = 'school';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}

// Récupérer les données de l'élève si un ID est fourni via AJAX
if (isset($_GET['id_eleve'])) {
    $id = $_GET['id_eleve'];
    $sql = "SELECT * FROM eleves WHERE id_eleve = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode($student);
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulletin Scolaire</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        h3 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            margin: auto;
        }
        .info, .matieres, .observations {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        input[type="text"], input[type="date"], textarea, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
            margin-bottom: 10px;
        }
        textarea {
            height: 100px;
            resize: vertical;
        }
        select {
            appearance: none;
            background-color: #fff;
        }
        button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            display: block;
            margin: 20px auto;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #218838;
        }
        .back-button {
            background-color: #007bff; /* Couleur bleue pour le bouton de retour */
            margin-top: 10px;
        }
        .back-button:hover {
            background-color: #0056b3; /* Couleur plus foncée au survol */
        }
    </style>
</head>
<body>
<button class="back-button" onclick="window.location.href='accueil_enseignant.php'" style="margin-left: 10%;">Retour</button>
    <h3>Générer un Bulletin</h3>
    <form action="" method="post">
        <div class="info">
            <label for="eleve">Sélectionner un élève:</label>
            <select id="eleve" name="eleve" onchange="loadStudentData(this.value)">
                <option value="">-- Choisir un élève --</option>
                <?php
                $sql = "SELECT id_eleve, nom, prenom FROM eleves";
                $stmt = $pdo->query($sql);
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<option value='" . htmlspecialchars($row['id_eleve']) . "'>" . htmlspecialchars($row['nom']) . " " . htmlspecialchars($row['prenom']) . "</option>";
                }
                ?>
            </select><br><br>

            <label for="nom">Nom:</label>
            <input type="text" id="nom" name="nom" value="<?php echo isset($student['nom']) ? htmlspecialchars($student['nom']) : ''; ?>">
            <label for="prenom">Prénom:</label>
            <input type="text" id="prenom" name="prenom" value="<?php echo isset($student['prenom']) ? htmlspecialchars($student['prenom']) : ''; ?>">
            <label for="classe">Classe:</label>
            <input type="text" id="classe" name="classe" value="<?php echo isset($student['niveau']) ? htmlspecialchars($student['niveau']) : ''; ?>">
            <label for="dateNaissance">Date de Naissance:</label>
            <input type="date" id="dateNaissance" name="dateNaissance" value="<?php echo isset($student['date_naissance']) ? htmlspecialchars($student['date_naissance']) : ''; ?>">
            <label for="sexe">Sexe:</label>
            <input type="text" id="sexe" name="sexe" value="<?php echo isset($student['sexe']) ? htmlspecialchars($student['sexe']) : ''; ?>">
        </div>
        <div class="matieres">
            <h2>Notes par Matière:</h2>
            <ul>
                <li>Mathématiques: <input type="text" name="mathematiques" id="mathematiques" value="<?php echo isset($student['mathematiques']) ? htmlspecialchars($student['mathematiques']) : ''; ?>"></li>
                <li>Français: <input type="text" name="francais" id="francais" value="<?php echo isset($student['francais']) ? htmlspecialchars($student['francais']) : ''; ?>"></li>
                <li>Sciences: <input type="text" name="sciences" id="sciences" value="<?php echo isset($student['sciences']) ? htmlspecialchars($student['sciences']) : ''; ?>"></li>
                <li>Histoire: <input type="text" name="histoire" id="histoire" value="<?php echo isset($student['histoire']) ? htmlspecialchars($student['histoire']) : ''; ?>"></li>
                <li>Géographie: <input type="text" name="geographie" id="geographie" value="<?php echo isset($student['geographie']) ? htmlspecialchars($student['geographie']) : ''; ?>"></li>
                <li>Anglais: <input type="text" name="anglais" id="anglais" value="<?php echo isset($student['anglais']) ? htmlspecialchars($student['anglais']) : ''; ?>"></li>
                <li>Arts Plastiques: <input type="text" name="artsPlastiques" id="artsPlastiques" value="<?php echo isset($student['arts_plastiques']) ? htmlspecialchars($student['arts_plastiques']) : ''; ?>"></li>
                <li>Musique: <input type="text" name="musique" id="musique" value="<?php echo isset($student['musique']) ? htmlspecialchars($student['musique']) : ''; ?>"></li>
                <li>Éducation Physique: <input type="text" name="educationPhysique" id="educationPhysique" value="<?php echo isset($student['education_physique']) ? htmlspecialchars($student['education_physique']) : ''; ?>"></li>
                <li>TIC: <input type="text" name="tic" id="tic" value="<?php echo isset($student['TIC']) ? htmlspecialchars($student['TIC']) : ''; ?>"></li>
            </ul>
        </div>
        <div class="observations">
            <h2>Observations:</h2>
            <textarea name="observations" id="observations"></textarea>
            <button type="submit">
                <i class="fas fa-print icon"></i> Imprimer
            </button>
        </div>
    </form>

    <script>
    function loadStudentData(studentId) {
        if (studentId) {
            fetch('bulletin.php?id_eleve=' + studentId)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('nom').value = data.nom || '';
                    document.getElementById('prenom').value = data.prenom || '';
                    document.getElementById('classe').value = data.niveau || '';
                    document.getElementById('dateNaissance').value = data.date_naissance || '';
                    document.getElementById('sexe').value = data.sexe || '';
                    document.getElementById('mathematiques').value = data.mathematiques || '';
                    document.getElementById('francais').value = data.francais || '';
                    document.getElementById('sciences').value = data.sciences || '';
                    document.getElementById('histoire').value = data.histoire || '';
                    document.getElementById('geographie').value = data.geographie || '';
                    document.getElementById('anglais').value = data.anglais || '';
                    document.getElementById('artsPlastiques').value = data.arts_plastiques || '';
                    document.getElementById('musique').value = data.musique || '';
                    document.getElementById('educationPhysique').value = data.education_physique || '';
                })
                .catch(error => console.error('Error:', error));
        } else {
            document.getElementById('nom').value = '';
            document.getElementById('prenom').value = '';
            document.getElementById('classe').value = '';
            document.getElementById('dateNaissance').value = '';
            document.getElementById('mathematiques').value = '';
            document.getElementById('francais').value = '';
            document.getElementById('sciences').value = '';
            document.getElementById('histoire').value = '';
            document.getElementById('geographie').value = '';
            document.getElementById('anglais').value = '';
            document.getElementById('artsPlastiques').value = '';
            document.getElementById('musique').value = '';
            document.getElementById('educationPhysique').value = '';
            document.getElementById('tic').value = '';
            document.getElementById('observations').value = '';
        }
    }
    </script>
</body>
</html>