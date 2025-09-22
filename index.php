<?php
require_once 'bdd.php';

if (isset($_POST['form_insert'])) {
    $bdd = new database();
    $bdd->connexion();
    
    $lastname = $_POST['lastname'];
    $firstname = $_POST['firstname'];
    $email = $_POST['email'];
    $city = $_POST['city'];
    
    $query = $bdd->getBdd()->prepare($bdd->addMember());
    $array = array(
        'lastname' => $lastname,
        'firstname' => $firstname,
        'email' => $email,
        'city' => $city
    );
    
    if ($query->execute($array)) {
        echo "Membre ajouté avec succès!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Accueil</title>
</head>
<body>
    <h2>Ajouter un membre</h2>
    <form method="post" action="">
        <input type="text" name="lastname" placeholder="Nom" required><br>
        <input type="text" name="firstname" placeholder="Prénom" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="text" name="city" placeholder="Ville" required><br>
        <input type="submit" name="form_insert" value="Ajouter">
    </form>
    
    <br>
    <a href="list.php">Voir la liste des membres</a>
</body>
</html>