<?php
require_once 'bdd.php';
require_once 'select.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Liste des membres</title>
</head>
<body>
    <h2>Liste des membres</h2>
    <a href="index.php">Ajouter un membre</a>
    
    <?php
    listAllMember();
    ?>
</body>
</html>