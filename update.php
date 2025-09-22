<?php
require_once 'bdd.php';

if (isset($_POST['form_update'])) {
    $bdd = new database();
    $bdd->connexion();
    
    $lastname = $_POST['lastname_update'];
    $firstname = $_POST['firstname_update'];
    $email = $_POST['email_update'];
    $city = $_POST['city_update'];
    $id = $_GET['id'];

    $query = $bdd->getBdd()->prepare($bdd->updateMemberId());
    $array = array(
        'lastname' => $lastname,
        'firstname' => $firstname,
        'email' => $email,
        'city' => $city,
        'id' => $id
    );
    
    if ($query->execute($array)) {
        header('Location: list.php');
        exit;
    }
}
?>