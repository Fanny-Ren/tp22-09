<?php
class database {
    private $_host = 'mysql:host=localhost;dbname=bdd_tp;charset=utf8';
    private $_username = 'root';
    private $_password = '';
    private $_bdd;

    public function getHost() {
        return $this->_host;
    }

    public function getUsername() {
        return $this->_username;
    }

    public function getPassword() {
        return $this->_password;
    }

    public function getBdd() {
        return $this->_bdd;
    }

    public function setBdd($bdd) {
        $this->_bdd = $bdd;
    }

    public function connexion() {
        try {
            $this->setBdd(new PDO($this->getHost(), $this->getUsername(), $this->getPassword()));
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

    public function addMember() {
        return 'INSERT INTO member(lastname, firstname, email, city) VALUES(:lastname, :firstname, :email, :city)';
    }

    public function selectAllMember() {
        return 'SELECT * FROM member';
    }

    public function selectMemberId() {
        return 'SELECT * FROM member WHERE id = :id';
    }

    public function updateMemberId() {
        return 'UPDATE member SET lastname = :lastname, firstname = :firstname, email = :email, city = :city WHERE id = :id';
    }

    public function deleteMemberId() {
        return 'DELETE FROM member WHERE id = :id';
    }
}
?>