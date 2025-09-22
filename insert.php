<?php

require_once 'bdd.php';
function insertMember() {
    $bdd = new database();
    $bdd->connexion();
    $lastname = $_POST['lastname'];
    $firstname = $_POST['firstname'];
    $email = $_POST['email'];
    $city = $_POST['city'];
    $query = $bdd->getBdd()->prepare($bdd->addMember());
    $array = array('lastname' => $lastname, 'firstname' => $firstname, 'email' => $email, 'city' => $city);
    $query->execute($array);
}

if (isset($_POST['form_insert'])) {
    insertMember();
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="insert">
        <h2>Ajouter un membre</h2>
        <input type="text" name="lastname" placeholder="Nom" required><br>
        <input type="text" name="fistname" placeholder="Prenom" required><br>
        <input type="text" name="email" placeholder="Email" required><br>
        <input type="text" name="city" placeholder="Ville" required><br>
        <input type="submit" name="form_insert" placeholder="Inserer" required><br>
    </div>
</body>
</html>