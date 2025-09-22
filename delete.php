<?php
require_once 'bdd.php';

function deleteMember() {
    $bdd = new database();
    $bdd->connexion();
    $id = $_GET['id'];
    $query = $bdd->getBdd()->prepare($bdd->deleteMemberId());
    $array = array('id' => $id);
    $query->execute($array);
    $query->closeCursor();
    header('Location: list.php');
    exit;
}

if (isset($_GET['id'])) {
    deleteMember();
}
?>