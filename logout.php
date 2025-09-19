<?php
    // Démarre une nouvelle session ou reprend une session existante
    session_start();
    session_destroy();
    header("Location: index.php");
?>