<?php
function listAllMember() {
    $bdd = new database();
    $bdd->connexion();
    $query = $bdd->getBdd()->query($bdd->selectAllMember());

    echo '<table border="1">';
    echo '<tr>';
    echo '<th>Id</th>';
    echo '<th>Nom</th>';
    echo '<th>Prenom</th>';
    echo '<th>Email</th>';
    echo '<th>Ville</th>';
    echo '<th>Actions</th>';
    echo '</tr>';

    while ($data = $query->fetch()) {
        echo '<tr>';
        echo '<td>'.$data['id'].'</td>';
        echo '<td>'.$data['lastname'].'</td>';
        echo '<td>'.$data['firstname'].'</td>';
        echo '<td>'.$data['email'].'</td>';
        echo '<td>'.$data['city'].'</td>';
        echo '<td><a href="edit.php?id='.$data['id'].'">Modifier</a></td>';
        echo '<td><a href="delete.php?id='.$data['id'].'">Supprimer</a></td>';
        echo '</tr>';
    }
    echo '</table>';
    $query->closeCursor();
}
?>