<?php
    require('./fpdf/fpdf.php');

    class PDF extends FPDF {
        function header() {
            $this->SetFont('Arial', 'B', 12);
            $this->Cell(0, 10, 'Bulletin Scolaire', 0, 1, 'C');
        }
    
        function chapter_title($title) {
            $this->SetFont('Arial', 'B', 12);
            $this->Cell(0, 10, $title, 0, 1);
        }
    
        function chapter_body($body) {
            $this->SetFont('Arial', '', 12);
            $this->MultiCell(0, 10, $body);
            $this->Ln();
        }
    
        function footer() {
            $this->SetY(-15);
            $this->SetFont('Arial', 'I', 8);
            $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
        }
    }

    // Récupération des données du formulaire
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$classe = $_POST['classe'];
$date_naissance = $_POST['date_naissance'];


// Récupération des notes
$matieres = [
    'Mathématiques' => $_POST['maths'],
    'Français' => $_POST['francais'],
    'Sciences' => $_POST['sciences'],
    'Histoire' => $_POST['histoire'],
    'Géographie' => $_POST['geo'],
    'Anglais' => $_POST['anglais'],
    'Arts Plastiques' => $_POST['art'],
    'Musique' => $_POST['musique'],
    'Éducation Physique' => $_POST['sport'],
    'Technologie' => $_POST['techno'],
];

// Calcul de la moyenne
$moyenne = array_sum($matieres) / count($matieres);

// Création du PDF
$pdf = new PDF();
$pdf->AddPage();

// Informations de l'élève
$pdf->chapter_title("Nom: $nom $prenom");
$pdf->chapter_body("Classe: $classe\nDate de Naissance: $date_naissance");

// Notes par matière
$pdf->chapter_title('Notes par Matière');
foreach ($matieres as $matiere => $note) {
    $pdf->chapter_body("$matiere: $note");
}

// Moyenne et observations
$pdf->chapter_body("Moyenne Générale: " . round($moyenne, 2) . "\nObservations: " . $_POST['observations']);

// Sauvegarde du bulletin
$pdf->Output('I', "$nom_$prenom_bulletin.pdf");
?>

?>